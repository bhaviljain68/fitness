<script setup lang="ts">
import { computed, ref, type HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'
import { useVModel } from '@vueuse/core'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import { Input } from '@/components/ui/input'
import { ChevronDown, Plus, Search } from 'lucide-vue-next'

type Option = { value: string | number; label: string }

const props = defineProps<{
  name?: string
  options: Option[]
  placeholder?: string
  addLabel?: string
  defaultValue?: string | number | null
  modelValue?: string | number | null
  class?: HTMLAttributes['class']
  required?: boolean
}>()

const emits = defineEmits<{
  (e: 'update:modelValue', payload: string | number | null): void
  (e: 'add', query: string): void
}>()

const modelValue = useVModel(props, 'modelValue', emits, {
  passive: true,
  defaultValue: props.defaultValue ?? null,
})

const q = ref('')
const filtered = computed(() => {
  const term = q.value.trim().toLowerCase()
  if (!term) return props.options
  return props.options.filter(o => o.label.toLowerCase().includes(term))
})

const selectedLabel = computed(() => {
  const found = props.options.find(o => o.value === modelValue.value)
  return found ? found.label : (props.placeholder ?? 'Select')
})

function selectValue(val: string | number | null) {
  modelValue.value = val
}
</script>

<script lang="ts">
export default {}
</script>

<template>
  <div :class="cn('relative', props.class)">
    <input v-if="name" type="hidden" :name="name" :value="modelValue ?? ''" :required="required">
    <DropdownMenu>
      <DropdownMenuTrigger as-child>
        <button
          type="button"
          class="flex h-9 w-full items-center justify-between rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none transition-[color,box-shadow]
                 hover:bg-accent hover:text-accent-foreground
                 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] dark:bg-input/30"
          :aria-invalid="required && !modelValue ? 'true' : undefined"
        >
          <span class="truncate">{{ selectedLabel }}</span>
          <ChevronDown class="ml-2 h-4 w-4 opacity-70" />
        </button>
      </DropdownMenuTrigger>
      <DropdownMenuContent class="w-(--reka-dropdown-menu-trigger-width) min-w-56 p-1">
        <div class="flex items-center gap-2 p-1">
          <Search class="h-4 w-4 opacity-60" />
          <Input v-model="q" class="h-7" placeholder="Search..." @keydown.stop @keyup.stop @keypress.stop />
        </div>
        <DropdownMenuItem
          v-for="opt in filtered"
          :key="String(opt.value)"
          class="cursor-pointer"
          :data-state="modelValue === opt.value ? 'checked' : undefined"
          @click="selectValue(opt.value)"
        >
          {{ opt.label }}
        </DropdownMenuItem>
        <DropdownMenuSeparator />
        <DropdownMenuItem
          v-if="q.trim() && !props.options.some(o => o.label.toLowerCase() === q.trim().toLowerCase())"
          class="cursor-pointer text-primary"
          @click="$emit('add', q.trim())"
        >
          <Plus class="mr-2 h-4 w-4" /> {{ addLabel ?? 'Create' }} "{{ q }}"
        </DropdownMenuItem>
      </DropdownMenuContent>
    </DropdownMenu>
  </div>
</template>
