<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import HeadingSmall from '@/components/HeadingSmall.vue'
import { Button } from '@/components/ui/button'
import { Form } from '@inertiajs/vue3'
import { index, store } from '@/routes/labs'

type Panel = { id: number; name: string }

defineProps<{ panels: Panel[] }>()

const nowLocal = new Date()
  .toISOString()
  .slice(0, 16) // yyyy-mm-ddThh:mm for datetime-local

</script>

<template>
  <AppLayout>
    <Head title="Add Lab Run" />

    <div class="flex items-center mb-4">
      <HeadingSmall title="Add Lab Run" description="Record a new lab run" />
    </div>

    <div class="rounded-lg border p-4 max-w-lg">
      <Form
        v-bind="{ ...store.form(), action: store().url, method: store().method }"
        #default="{ errors, processing }"
      >
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1">Panel (optional)</label>
            <select name="lab_panel_id" class="w-full border rounded px-3 py-2">
              <option :value="''">— None —</option>
              <option v-for="p in panels" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
            <div class="text-xs text-red-600 mt-1" v-if="errors.lab_panel_id">{{ errors.lab_panel_id }}</div>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Provider (optional)</label>
            <input type="text" name="provider" class="w-full border rounded px-3 py-2" />
            <div class="text-xs text-red-600 mt-1" v-if="errors.provider">{{ errors.provider }}</div>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Run At (local)</label>
            <input type="datetime-local" :value="nowLocal" name="run_at_local" class="w-full border rounded px-3 py-2" />
            <div class="text-xs text-red-600 mt-1" v-if="errors.run_at_local">{{ errors.run_at_local }}</div>
          </div>

          <div class="flex items-center gap-3">
            <Button type="submit" :disabled="processing">{{ processing ? 'Saving…' : 'Save' }}</Button>
            <a :href="index().url" class="text-sm text-muted-foreground">Cancel</a>
          </div>
        </div>
      </Form>
    </div>
  </AppLayout>
</template>
