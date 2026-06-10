<script setup>
import { useUiStore } from '../../stores/uiStore'

const uiStore = useUiStore()
</script>

<template>
  <div
    class="flex items-center rounded-md border border-slate-300 bg-slate-50 p-0.5"
    role="group"
    :aria-label="uiStore.t('languageLabel')"
  >
    <button
      v-for="option in uiStore.languageOptions"
      :key="option.code"
      type="button"
      :aria-pressed="uiStore.language === option.code"
      :aria-label="`${uiStore.t('languageLabel')}: ${option.label}`"
      :title="option.label"
      :class="[
        'h-7 min-w-9 rounded px-2 text-xs font-semibold leading-none transition',
        uiStore.language === option.code
          ? 'bg-white text-blue-700 shadow-sm'
          : 'text-slate-600 hover:bg-white/75 hover:text-slate-900',
      ]"
      @click="uiStore.setLanguage(option.code)"
    >
      {{ option.shortLabel }}
    </button>
  </div>
</template>
