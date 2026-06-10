<script setup>
import { useUiStore } from '../../stores/uiStore'

defineProps({
  label: {
    type: String,
    required: true,
  },
  value: {
    type: [String, Number, null],
    default: null,
  },
})

const uiStore = useUiStore()
</script>

<template>
  <div class="rounded-lg border border-blue-100 bg-white p-5 shadow-sm">
    <p class="text-sm font-medium text-slate-500">{{ uiStore.t(label) }}</p>
    <p class="mt-2 text-3xl font-semibold text-blue-800">{{ value ?? '-' }}</p>
  </div>
</template>
