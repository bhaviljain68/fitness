<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import HeadingSmall from '@/components/HeadingSmall.vue'
import { Button } from '@/components/ui/button'
import { Card, CardContent } from '@/components/ui/card'
import { create } from '@/routes/labs'

type Panel = { id: number; name: string }
type Run = { id: number; run_at: string | null; provider: string | null; panel: Panel | null }

defineProps<{ runs: { data: Run[]; links: any[] } }>()
</script>

<template>
  <AppLayout>
    <Head title="Lab Runs" />

    <div class="flex items-center mb-4">
      <HeadingSmall title="Lab Runs" description="Your recorded lab runs" />
      <div class="ml-auto">
        <Link :href="create().url">
          <Button size="sm">Add Run</Button>
        </Link>
      </div>
    </div>

    <Card>
      <CardContent class="p-0">
        <div class="divide-y">
          <div v-for="run in runs.data" :key="run.id" class="p-4 flex items-center gap-4">
            <div class="font-medium">{{ run.panel?.name ?? 'Custom' }}</div>
            <div class="text-sm text-muted-foreground">
              {{ run.provider ?? '—' }}
            </div>
            <div class="ml-auto text-sm">
              {{ run.run_at ? new Date(run.run_at).toLocaleString() : '' }}
            </div>
          </div>
        </div>
      </CardContent>
    </Card>
  </AppLayout>
  
</template>
