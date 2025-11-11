<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ref } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import HeadingSmall from '@/components/HeadingSmall.vue'
import { Button } from '@/components/ui/button'
import { Label } from '@/components/ui/label'
import { Input } from '@/components/ui/input'
import { SearchSelectOrAdd } from '@/components/ui/select'
import InputError from '@/components/InputError.vue'
import { Form } from '@inertiajs/vue3'
import { index, store } from '@/routes/labs'

type Panel = { id: number; name: string }

const props = defineProps<{ panels: Panel[] }>()
const localPanels = ref<Panel[]>([...props.panels])
const selectedPanelId = ref<number | null>(null)

const nowLocal = new Date()
  .toISOString()
  .slice(0, 16) // yyyy-mm-ddThh:mm for datetime-local

</script>

<template>
  <AppLayout>
    <Head title="Add Lab Run" />

    <div class="mb-4">
      <Link :href="index().url">
        <Button variant="ghost">Back</Button>
      </Link>
    </div>

    <div class="flex items-center mb-4">
      <HeadingSmall title="Add Lab Run" description="Record a new lab run" />
    </div>

    <div class="rounded-lg border p-4 max-w-lg space-y-4">
      <Form
        v-bind="{ ...store.form(), action: store().url, method: store().method }"
        #default="{ errors, processing }"
      >
        <div class="space-y-4">
          <div>
            <Label for="lab_panel_id">Panel</Label>
            <SearchSelectOrAdd
              name="lab_panel_id"
              v-model="selectedPanelId"
              :options="localPanels.map(p => ({ value: p.id, label: p.name }))"
              placeholder="Search panels..."
              add-label="Create"
              required
              @add="async (q) => {
                try {
                  const token = (document.querySelector('meta[name=csrf-token]') as HTMLMetaElement)?.content
                  const res = await fetch('/labs/panels', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token ?? '' },
                    body: JSON.stringify({ name: q }),
                  })
                  if (res.ok) {
                    const data = await res.json()
                    localPanels.value.push({ id: data.id, name: data.name })
                    selectedPanelId.value = data.id
                  }
                } catch (e) { console.error('[labs] create panel failed', e) }
              }"
            />
            <InputError class="mt-1" :message="errors.lab_panel_id" />
          </div>

          <div>
            <Label for="provider">Provider (optional)</Label>
            <Input name="provider" type="text" />
            <InputError class="mt-1" :message="errors.provider" />
          </div>

          <div>
            <Label for="run_at_local">Run At (local)</Label>
            <Input name="run_at_local" type="datetime-local" :default-value="nowLocal" />
            <InputError class="mt-1" :message="errors.run_at_local" />
          </div>

          <div class="flex items-center gap-3">
            <Link :href="index().url">
              <Button type="button" variant="ghost">Back</Button>
            </Link>
            <Button type="submit" :disabled="processing">{{ processing ? 'Saving…' : 'Save' }}</Button>
            <a :href="index().url" class="text-sm text-muted-foreground">Cancel</a>
          </div>
        </div>
      </Form>
    </div>
  </AppLayout>
</template>
