<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { onMounted, ref } from 'vue'

import HeadingSmall from '@/components/HeadingSmall.vue'
import { Button } from '@/components/ui/button'
import AppLayout from '@/layouts/AppLayout.vue'
import SettingsLayout from '@/layouts/settings/Layout.vue'
import { edit } from '@/routes/notifications'
import type { BreadcrumbItem } from '@/types'
import { useWebPush } from '@/composables/useWebPush'
import { useToast } from '@/composables/useToast'

const breadcrumbItems: BreadcrumbItem[] = [
  { title: 'Notification settings', href: edit().url },
]

const enabled = ref(false)
const loading = ref(false)
const { subscribe, unsubscribe, ensurePermission, isSupported, isSubscribed } = useWebPush()
const { success, error, info } = useToast()

onMounted(async () =>
{
  enabled.value = await isSubscribed()
})

async function handleEnable(): Promise<void>
{
  if (loading.value) return
  loading.value = true
  try
  {
    if (!isSupported())
    {
      error('Push is not supported in this browser')
      return
    }

    const perm = await ensurePermission()
    if (perm !== 'granted')
    {
      error('Notifications permission was not granted. Use the lock icon to allow, then click Enable again.')
      return
    }

    const result = await Promise.race<Promise<boolean> | Promise<boolean>>([
      subscribe(),
      new Promise<boolean>((resolve) => setTimeout(() => resolve(false), 8000)),
    ])
    const ok = result === true
    enabled.value = await isSubscribed()
    if (ok && enabled.value) success('Push notifications enabled')
    else error('Failed to enable push notifications')
  }
  finally
  {
    loading.value = false
  }
}

async function handleDisable(): Promise<void>
{
  if (loading.value) return
  loading.value = true
  try
  {
    const ok = await unsubscribe()
    if (ok)
    {
      enabled.value = false
      success('Push notifications disabled')
    }
    else error('Failed to disable push notifications')
  }
  finally
  {
    loading.value = false
  }
}

async function handleTest(): Promise<void>
{
  try
  {
    const reg = await navigator.serviceWorker.ready
    if ('showNotification' in reg)
    {
      await reg.showNotification('Test Notification', {
        body: 'This is a test notification from the app',
        icon: '/favicon.png',
        badge: '/favicon.png',
        data: { url: '/dashboard' },
        actions: [
          { action: 'taken', title: 'Taken' },
          { action: 'snooze', title: 'Snooze' },
          { action: 'skip', title: 'Skip' },
        ],
      })
      info('Test notification displayed')
      return
    }
    const controller = navigator.serviceWorker.controller
    controller?.postMessage({ type: 'test-notification' })
    info('Test notification requested')
  }
  catch (e)
  {
    error('Failed to show test notification')
     
    console.error(e)
  }
}
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbItems">
    <Head title="Notification settings" />

    <SettingsLayout>
      <div class="space-y-6">
        <HeadingSmall title="Notification settings" description="Manage push notifications" />

        <div class="rounded-lg border p-4 space-y-4">
          <div class="text-sm text-muted-foreground">
            Your browser permission controls whether prompts appear. If you previously blocked notifications, use the
            lock icon in the address bar to allow them and try again.
          </div>

          <div class="flex items-center gap-3">
            <Button size="sm" :disabled="loading || enabled" @click="handleEnable">Enable</Button>
            <Button size="sm" variant="ghost" :disabled="loading || !enabled" @click="handleDisable">Disable</Button>
            <div class="ml-auto">
              <Button size="sm" variant="outline" :disabled="loading" @click="handleTest">Test Notification</Button>
            </div>
          </div>
        </div>
      </div>
    </SettingsLayout>
  </AppLayout>
</template>
