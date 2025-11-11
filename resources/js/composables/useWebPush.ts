 

export type PushKeys = {
    p256dh: string
    auth: string
}

export type PushSubscriptionJSON = {
    endpoint: string
    expirationTime: number | null
    keys: PushKeys
}

function base64UrlToUint8Array(base64UrlString: string): Uint8Array
{
    const padding = '='.repeat((4 - (base64UrlString.length % 4)) % 4)
    const base64 = (base64UrlString + padding).replace(/-/g, '+').replace(/_/g, '/')
    const rawData = atob(base64)
    const outputArray = new Uint8Array(rawData.length)

    for (let i = 0; i < rawData.length; i++)
    {
        outputArray[i] = rawData.charCodeAt(i)
    }

    return outputArray
}

let csrfTokenCache: string | null = null

function readMetaCsrf(): string | null
{
    const meta = document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null
    return meta?.content ?? null
}

function getCsrfToken(): string | null
{
    if (csrfTokenCache) return csrfTokenCache
    csrfTokenCache = readMetaCsrf()
    return csrfTokenCache
}

function hasSessionCookie(): boolean
{
    return document.cookie.includes('laravel_session=')
}

async function ensureSessionEstablished(): Promise<void>
{
    if (hasSessionCookie())
    {
        return
    }
    try
    {
        await fetch('/csrf/ping', {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Cache-Control': 'no-cache, no-store, must-revalidate',
                'Pragma': 'no-cache',
            },
            cache: 'no-store',
        })
        // Refresh CSRF token from server
        const res = await fetch('/csrf/token', {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Cache-Control': 'no-cache, no-store, must-revalidate',
                'Pragma': 'no-cache',
            },
            cache: 'no-store',
        })
        if (res.ok)
        {
            const data = await res.json().catch(() => null) as { token?: string } | null
            if (data?.token)
            {
                csrfTokenCache = data.token
            }
        }
    }
    catch (e)
    {
        console.warn('[csrf] ensureSessionEstablished failed', e)
    }
}

async function postJson(url: string, body: unknown): Promise<Response>
{
    const csrf = getCsrfToken()
    const doFetch = () => fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
        },
        credentials: 'same-origin',
        body: JSON.stringify(body),
    })
    let res = await doFetch()
    if (res.status === 419 || res.status === 401)
    {
        console.warn('[csrf] POST got', res.status, '— retrying after session warmup')
        await ensureSessionEstablished()
        // refresh header closure by re-reading token
        res = await doFetch()
        if (res.status === 419)
        {
            // One more fallback: try without cached token, re-read meta
            csrfTokenCache = readMetaCsrf()
            res = await doFetch()
        }
    }
    return res
}

async function deleteJson(url: string, body: unknown): Promise<Response>
{
    const csrf = getCsrfToken()
    const doFetch = () => fetch(url, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
        },
        credentials: 'same-origin',
        body: JSON.stringify(body),
    })
    let res = await doFetch()
    if (res.status === 419 || res.status === 401)
    {
        console.warn('[csrf] DELETE got', res.status, '— retrying after session warmup')
        await ensureSessionEstablished()
        res = await doFetch()
        if (res.status === 419)
        {
            csrfTokenCache = readMetaCsrf()
            res = await doFetch()
        }
    }
    return res
}

export function useWebPush()
{
    async function getAnyRegistration(): Promise<ServiceWorkerRegistration | null>
    {
        // Try exact match first
        const direct = await navigator.serviceWorker.getRegistration().catch(() => null)
        if (direct) return direct
        // Then try any existing registration (e.g., scoped at /build/)
        const regs = await navigator.serviceWorker.getRegistrations().catch(() => [])
        if (regs.length > 0)
        {
            // Prefer one controlling something (has active)
            const active = regs.find((r) => !!r.active) || regs[0]
            return active
        }
        return null
    }
    function isSupported(): boolean
    {
        return 'Notification' in window && 'serviceWorker' in navigator && 'PushManager' in window
    }

    async function isSubscribed(): Promise<boolean>
    {
        if (!isSupported()) return false
        const reg = await getAnyRegistration()
        if (!reg) {
            console.warn('[push] isSubscribed(): no registration found')
            return false
        }
        const sub = await reg.pushManager.getSubscription()
        return !!sub
    }

    async function ensurePermission(): Promise<NotificationPermission>
    {
        if (!('Notification' in window))
        {
            return 'denied'
        }

        if (Notification.permission !== 'granted')
        {
            try
            {
                return await Notification.requestPermission()
            }
            catch
            {
                return Notification.permission
            }
        }

        return 'granted'
    }

    async function subscribe(): Promise<boolean>
    {
        try
        {
            console.log('[push] subscribe(): start')
            if (!isSupported())
            {
                console.warn('Push not supported in this browser/context')
                return false
            }

            const permission = await ensurePermission()
            console.log('[push] subscribe(): permission =', permission)
            if (permission !== 'granted')
            {
                return false
            }

            // Prefer existing registration even if scope is /build/
            let registration = await getAnyRegistration()
            if (!registration)
            {
                console.warn('[push] subscribe(): no registration available; waiting for ready...')
                registration = await navigator.serviceWorker.ready
            }
            console.log('[push] subscribe(): registration scope =', registration?.scope)

            const vapidPublicKeyRaw = (import.meta.env.VITE_VAPID_PUBLIC_KEY as string | undefined) ?? ''
            const vapidPublicKey = vapidPublicKeyRaw.trim()
            if (!vapidPublicKey)
            {
                console.warn('VAPID public key missing (VITE_VAPID_PUBLIC_KEY)')
                return false
            }
            console.log('[push] subscribe(): VAPID key length =', vapidPublicKey.length)

            console.log('[push] subscribe(): calling pushManager.subscribe')
            const sub = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: base64UrlToUint8Array(vapidPublicKey),
            })
            console.log('[push] subscribe(): pushManager.subscribe OK')

            const json = sub.toJSON() as PushSubscriptionJSON

            console.log('[push] subscribe(): POST /push/subscribe')
            const res = await postJson('/push/subscribe', {
                endpoint: json.endpoint,
                keys: json.keys,
                content_encoding: (json as any).contentEncoding ?? 'aesgcm',
            })
            if (!res.ok)
            {
                const text = await res.text().catch(() => '')
                console.error('Subscribe failed:', res.status, text)
                return false
            }
            console.log('[push] subscribe(): server OK')
            return true
        }
        catch (e)
        {
            console.error('Subscribe failed', e)
            return false
        }
    }

    async function unsubscribe(): Promise<boolean>
    {
        try
        {
            console.log('[push] unsubscribe(): start')
            if (!isSupported()) return false
            let registration = await getAnyRegistration()
            if (!registration)
            {
                registration = await navigator.serviceWorker.ready
            }
            const sub = await registration.pushManager.getSubscription()
            if (!sub)
            {
                console.log('[push] unsubscribe(): no active subscription')
                return true
            }

            const json = sub.toJSON() as PushSubscriptionJSON
            await sub.unsubscribe()

            console.log('[push] unsubscribe(): DELETE /push/unsubscribe')
            const res = await deleteJson('/push/unsubscribe', { endpoint: json.endpoint })
            return res.ok
        }
        catch (e)
        {
            console.error('Unsubscribe failed', e)
            return false
        }
    }

    return { subscribe, unsubscribe, ensurePermission, isSupported, isSubscribed, ensureSessionEstablished }
}
