<script setup lang="ts">
import { useToast } from '@/composables/useToast'

const { toasts, remove } = useToast()
</script>

<template>
  <div class="pointer-events-none fixed inset-0 z-[60] flex flex-col items-end gap-2 p-4">
    <TransitionGroup name="toast" tag="div" class="ml-auto flex w-full max-w-sm flex-col gap-2">
      <div
        v-for="t in toasts"
        :key="t.id"
        class="pointer-events-auto rounded-md border bg-background/95 p-3 shadow-lg backdrop-blur supports-[backdrop-filter]:bg-background/60"
        :class="{
          'border-blue-300 text-blue-950 dark:text-blue-100': t.variant === 'info',
          'border-green-300 text-green-950 dark:text-green-100': t.variant === 'success',
          'border-red-300 text-red-950 dark:text-red-100': t.variant === 'error'
        }"
        role="status"
      >
        <div class="flex items-start gap-3">
          <div class="flex-1 text-sm">{{ t.message }}</div>
          <button class="text-xs opacity-60 hover:opacity-100" @click="remove(t.id)">Close</button>
        </div>
      </div>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.15s ease;
}
.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateY(6px) scale(0.98);
}
</style>

