 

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

function getCookie(name: string): string | null
{
    const match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/[.$?*|{}()\[\]\\\/\+^]/g, '\\$&') + '=([^;]*)'))
    return match ? decodeURIComponent(match[1]) : null
}

async function postJson(url: string, body: unknown): Promise<Response>
{
    const csrf = getCookie('XSRF-TOKEN')
    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            ...(csrf ? { 'X-XSRF-TOKEN': csrf } : {}),
        },
        credentials: 'same-origin',
        body: JSON.stringify(body),
    })
}

async function deleteJson(url: string, body: unknown): Promise<Response>
{
    const csrf = getCookie('XSRF-TOKEN')
    return fetch(url, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            ...(csrf ? { 'X-XSRF-TOKEN': csrf } : {}),
        },
        credentials: 'same-origin',
        body: JSON.stringify(body),
    })
}

export function useWebPush()
{
    async function ensurePermission(): Promise<NotificationPermission>
    {
        if (!('Notification' in window))
        {
            return 'denied'
        }

        if (Notification.permission === 'default')
        {
            return await Notification.requestPermission()
        }

        return Notification.permission
    }

    async function subscribe(): Promise<boolean>
    {
        if (!('serviceWorker' in navigator) || !('PushManager' in window))
        {
            return false
        }

        const permission = await ensurePermission()
        if (permission !== 'granted')
        {
            return false
        }

        const registration = await navigator.serviceWorker.ready

        const vapidPublicKey = import.meta.env.VITE_VAPID_PUBLIC_KEY as string | undefined
        if (!vapidPublicKey)
        {
            console.warn('VAPID public key missing (VITE_VAPID_PUBLIC_KEY)')
            return false
        }

        const sub = await registration.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: base64UrlToUint8Array(vapidPublicKey),
        })

        const json = sub.toJSON() as PushSubscriptionJSON

        const res = await postJson('/push/subscribe', {
            endpoint: json.endpoint,
            keys: json.keys,
            content_encoding: (json as any).contentEncoding ?? 'aesgcm',
        })

        return res.ok
    }

    async function unsubscribe(): Promise<boolean>
    {
        if (!('serviceWorker' in navigator) || !('PushManager' in window))
        {
            return false
        }

        const registration = await navigator.serviceWorker.ready
        const sub = await registration.pushManager.getSubscription()
        if (!sub)
        {
            return true
        }

        const json = sub.toJSON() as PushSubscriptionJSON

        await sub.unsubscribe()

        const res = await deleteJson('/push/unsubscribe', {
            endpoint: json.endpoint,
        })

        return res.ok
    }

    return { subscribe, unsubscribe, ensurePermission }
}

