<script setup>
import { useUiStore } from '../../stores/uiStore'

const model = defineModel({ type: [String, Number, Boolean], default: '' })
const emit = defineEmits(['change'])
const uiStore = useUiStore()

defineProps({
  label: {
    type: String,
    default: '',
  },
  options: {
    type: Array,
    default: () => [],
  },
  placeholder: {
    type: String,
    default: 'Select',
  },
  error: {
    type: String,
    default: '',
  },
})
</script>

<template>
  <label class="block">
    <span v-if="label" class="mb-1 block text-sm font-medium text-slate-700">{{ uiStore.t(label) }}</span>
    <select
      v-model="model"
      @change="emit('change', $event)"
      class="h-10 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
    >
      <option value="">{{ uiStore.t(placeholder) }}</option>
      <option
        v-for="option in options"
        :key="option.value ?? option.id ?? option"
        :value="option.value ?? option.id ?? option"
      >
        {{ uiStore.t(option.label ?? option.name ?? option.year_name ?? option.course_code ?? option) }}
      </option>
    </select>
    <span v-if="error" class="mt-1 block text-xs text-red-600">{{ uiStore.t(error) }}</span>
  </label>
</template>
