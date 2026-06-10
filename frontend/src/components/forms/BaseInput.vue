<script setup>
import { computed, ref } from 'vue'
import { useUiStore } from '../../stores/uiStore'

const model = defineModel({ type: [String, Number], default: '' })
const uiStore = useUiStore()

const props = defineProps({
  label: {
    type: String,
    default: '',
  },
  type: {
    type: String,
    default: 'text',
  },
  placeholder: {
    type: String,
    default: '',
  },
  error: {
    type: String,
    default: '',
  },
  min: {
    type: [String, Number],
    default: undefined,
  },
  max: {
    type: [String, Number],
    default: undefined,
  },
  step: {
    type: [String, Number],
    default: undefined,
  },
  autocomplete: {
    type: String,
    default: undefined,
  },
  required: {
    type: Boolean,
    default: false,
  },
  togglePassword: {
    type: Boolean,
    default: false,
  },
})

const showPassword = ref(false)
const canTogglePassword = computed(() => props.type === 'password' && props.togglePassword)
const inputType = computed(() => (canTogglePassword.value && showPassword.value ? 'text' : props.type))
const togglePasswordLabel = computed(() => uiStore.t(showPassword.value ? 'hidePassword' : 'showPassword'))

function togglePasswordVisibility() {
  showPassword.value = !showPassword.value
}
</script>

<template>
  <label class="block">
    <span v-if="label" class="mb-1 block text-sm font-medium text-slate-700">{{ uiStore.t(label) }}</span>
    <span class="relative block">
      <input
        v-model="model"
        :type="inputType"
        :placeholder="uiStore.t(placeholder)"
        :min="min"
        :max="max"
        :step="step"
        :autocomplete="autocomplete"
        :required="required"
        :class="[
          'h-10 w-full rounded-md border border-slate-300 bg-white pl-3 text-sm text-slate-900 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100',
          canTogglePassword ? 'pr-11' : 'pr-3',
        ]"
      />
      <button
        v-if="canTogglePassword"
        type="button"
        class="absolute inset-y-0 right-0 flex w-10 items-center justify-center rounded-r-md text-slate-500 transition hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-100"
        :aria-label="togglePasswordLabel"
        :aria-pressed="showPassword"
        :title="togglePasswordLabel"
        @click="togglePasswordVisibility"
      >
        <svg
          v-if="showPassword"
          aria-hidden="true"
          class="h-4 w-4"
          fill="none"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewBox="0 0 24 24"
        >
          <path d="M10.733 5.076A10.744 10.744 0 0 1 12 5c4.664 0 8.255 2.835 10 7a11.554 11.554 0 0 1-1.555 2.644" />
          <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
          <path d="M17.479 17.499A10.75 10.75 0 0 1 12 19c-4.664 0-8.255-2.835-10-7a11.774 11.774 0 0 1 4.04-5.12" />
          <path d="m2 2 20 20" />
        </svg>
        <svg
          v-else
          aria-hidden="true"
          class="h-4 w-4"
          fill="none"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewBox="0 0 24 24"
        >
          <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
          <circle cx="12" cy="12" r="3" />
        </svg>
      </button>
    </span>
    <span v-if="error" class="mt-1 block text-xs text-red-600">{{ uiStore.t(error) }}</span>
  </label>
</template>
