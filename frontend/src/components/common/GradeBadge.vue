<script setup>
import { useUiStore } from '../../stores/uiStore'

defineProps({
  grade: {
    type: [String, null],
    default: null,
  },
})

const uiStore = useUiStore()

const colorMap = {
  A: 'bg-emerald-100 text-emerald-700 ring-emerald-200',
  'B+': 'bg-blue-100 text-blue-700 ring-blue-200',
  B: 'bg-blue-100 text-blue-700 ring-blue-200',
  'C+': 'bg-yellow-100 text-yellow-800 ring-yellow-200',
  C: 'bg-yellow-100 text-yellow-800 ring-yellow-200',
  'D+': 'bg-orange-100 text-orange-700 ring-orange-200',
  D: 'bg-orange-100 text-orange-700 ring-orange-200',
  F: 'bg-red-100 text-red-700 ring-red-200',
  W: 'bg-slate-100 text-slate-700 ring-slate-200',
  I: 'bg-slate-100 text-slate-700 ring-slate-200',
  P: 'bg-purple-100 text-purple-700 ring-purple-200',
}
</script>

<template>
  <span
    :class="[
      'inline-flex min-w-10 items-center justify-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1',
      colorMap[grade] ?? 'bg-slate-100 text-slate-500 ring-slate-200',
    ]"
  >
    {{ uiStore.t(grade ?? '-') }}
  </span>
</template>
