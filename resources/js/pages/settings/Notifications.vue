<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { onMounted, ref } from 'vue'

import HeadingSmall from '@/components/HeadingSmall.vue'
import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'
import AppLayout from '@/layouts/AppLayout.vue'
import SettingsLayout from '@/layouts/settings/Layout.vue'
import { edit } from '@/routes/notifications'
import type { BreadcrumbItem } from '@/types'
import { useWebPush } from '@/composables/useWebPush'
import { useToast } from '@/composables/useToast'

const breadcrumbItems: BreadcrumbItem[] = [
  {
    title: 'Notification settings',
    href: edit().url,
  },
]

const enabled = ref(false)
const loading = ref(false)
const { subscribe, unsubscribe, ensurePermission } = useWebPush()
const { success, error } = useToast()

onMounted(async () =>
{
  if ('serviceWorker' in navigator && 'PushManager' in window)
  {
    const reg = await navigator.serviceWorker.ready
    const sub = await reg.pushManager.getSubscription()
    enabled.value = !!sub
  }
})

async function togglePush(): Promise<void>
{
  if (loading.value)
  {
    return
  }

  loading.value = true
  try
  {
    if (!enabled.value)
    {
      const perm = await ensurePermission()
      if (perm !== 'granted')
      {
        error('Notifications permission was not granted')
        return
      }
      const ok = await subscribe()
      enabled.value = ok
      if (ok) success('Push notifications enabled')
      else error('Failed to enable push notifications')
    }
    else
    {
      const ok = await unsubscribe()
      if (ok)
      {
        enabled.value = false
        success('Push notifications disabled')
      }
      else error('Failed to disable push notifications')
    }
  }
  finally
  {
    loading.value = false
  }
}
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbItems">
    <Head title="Notification settings" />

    <SettingsLayout>
      <div class="space-y-6">
        <HeadingSmall title="Notification settings" description="Manage push notifications" />

        <div class="rounded-lg border p-4">
          <div class="flex items-center gap-3">
            <Checkbox :checked="enabled" @update:checked="togglePush" :disabled="loading" />
            <div>
              <div class="font-medium">Enable push notifications</div>
              <div class="text-sm text-muted-foreground">
                Uses your browser’s notification system. You can change this any time.
              </div>
            </div>
          </div>

          <div class="mt-4">
            <Button variant="ghost" size="sm" @click="togglePush" :disabled="loading">
              {{ enabled ? 'Disable' : 'Enable' }}
            </Button>
          </div>
        </div>
      </div>
    </SettingsLayout>
  </AppLayout>
  
</template>
