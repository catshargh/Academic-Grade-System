<script setup>
import { useUiStore } from '../../stores/uiStore'

defineProps({
  type: {
    type: String,
    default: 'info',
  },
  message: {
    type: String,
    default: '',
  },
  errors: {
    type: [Object, Array],
    default: () => ({}),
  },
})

const uiStore = useUiStore()

const typeClass = {
  info: 'border-blue-200 bg-blue-50 text-blue-800',
  success: 'border-emerald-200 bg-emerald-50 text-emerald-800',
  warning: 'border-amber-200 bg-amber-50 text-amber-800',
  error: 'border-red-200 bg-red-50 text-red-800',
}
</script>

<template>
  <div v-if="message" :class="['rounded-md border px-4 py-3 text-sm', typeClass[type] ?? typeClass.info]">
    <p class="font-medium">{{ uiStore.t(message) }}</p>
    <ul v-if="Object.keys(errors ?? {}).length" class="mt-2 list-disc space-y-1 pl-5">
      <li v-for="(items, key) in errors" :key="key">
        {{ Array.isArray(items) ? items.join(', ') : items }}
      </li>
    </ul>
  </div>
</template>
