<script setup>
import { useSlots } from 'vue'
import ProgressSpinner from './ProgressSpinner.vue'
import { useUiStore } from '../../stores/uiStore'

const slots = useSlots()
const uiStore = useUiStore()

const props = defineProps({
  type: {
    type: String,
    default: 'button',
  },
  variant: {
    type: String,
    default: 'primary',
  },
  size: {
    type: String,
    default: 'md',
  },
  loading: {
    type: Boolean,
    default: false,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
})

const variantClass = {
  primary: 'border-blue-700 bg-blue-700 text-white hover:bg-blue-800',
  secondary: 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50',
  danger: 'border-red-600 bg-red-600 text-white hover:bg-red-700',
  success: 'border-emerald-600 bg-emerald-600 text-white hover:bg-emerald-700',
  ghost: 'border-transparent bg-transparent text-slate-700 hover:bg-slate-100',
}

const sizeClass = {
  sm: 'h-8 px-3 text-xs',
  md: 'h-10 px-4 text-sm',
  lg: 'h-11 px-5 text-sm',
}

function translatedDefaultText() {
  const nodes = slots.default?.() ?? []
  const textNode = nodes.length === 1 && typeof nodes[0].children === 'string' ? nodes[0].children.trim() : ''
  return textNode ? uiStore.t(textNode) : ''
}
</script>

<template>
  <button
    :type="props.type"
    :disabled="props.disabled || props.loading"
    :class="[
      'inline-flex items-center justify-center gap-2 rounded-md border font-medium transition disabled:cursor-not-allowed disabled:opacity-60',
      variantClass[props.variant] ?? variantClass.primary,
      sizeClass[props.size] ?? sizeClass.md,
    ]"
  >
    <ProgressSpinner v-if="props.loading" size="sm" />
    <template v-if="translatedDefaultText()">{{ translatedDefaultText() }}</template>
    <slot v-else />
  </button>
</template>
