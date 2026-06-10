<script setup>
import { useUiStore } from '../../stores/uiStore'

defineProps({
  title: {
    type: String,
    required: true,
  },
  value: {
    type: [String, Number],
    default: 0,
  },
  tone: {
    type: String,
    default: 'blue',
  },
})

const uiStore = useUiStore()

const toneClass = {
  blue: 'border-blue-100 text-blue-800',
  green: 'border-emerald-100 text-emerald-700',
  amber: 'border-amber-100 text-amber-700',
  slate: 'border-slate-200 text-slate-800',
}
</script>

<template>
  <div :class="['rounded-lg border bg-white p-4 shadow-sm', toneClass[tone] ?? toneClass.blue]">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ uiStore.t(title) }}</p>
    <p class="mt-2 text-2xl font-semibold">{{ value }}</p>
  </div>
</template>
