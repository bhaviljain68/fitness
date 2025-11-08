import { reactive } from 'vue'

export type ToastVariant = 'info' | 'success' | 'error'

export interface ToastItem {
  id: number
  message: string
  variant: ToastVariant
  timeout?: number
}

const state = reactive<{ toasts: ToastItem[] }>({ toasts: [] })
let idCounter = 1

function push(message: string, variant: ToastVariant = 'info', duration = 3000): number
{
  const id = idCounter++
  state.toasts.push({ id, message, variant })
  if (duration > 0)
  {
    setTimeout(() => remove(id), duration)
  }
  return id
}

function remove(id: number): void
{
  const idx = state.toasts.findIndex((t) => t.id === id)
  if (idx !== -1)
  {
    state.toasts.splice(idx, 1)
  }
}

export function useToast()
{
  return {
    toasts: state.toasts,
    info: (m: string, d?: number) => push(m, 'info', d ?? 3000),
    success: (m: string, d?: number) => push(m, 'success', d ?? 3000),
    error: (m: string, d?: number) => push(m, 'error', d ?? 4000),
    remove,
  }
}

