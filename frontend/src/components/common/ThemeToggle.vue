<script setup>
import { computed } from 'vue'
import { useUiStore } from '../../stores/uiStore'

const uiStore = useUiStore()
const isDark = computed(() => uiStore.theme === 'dark')
const currentLabel = computed(() => uiStore.t(isDark.value ? 'darkMode' : 'lightMode'))
const nextLabel = computed(() => uiStore.t(isDark.value ? 'lightMode' : 'darkMode'))
</script>

<template>
  <button
    type="button"
    class="inline-flex h-8 items-center gap-2 rounded-md border border-slate-300 bg-slate-50 px-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
    :aria-label="`${uiStore.t('themeLabel')}: ${currentLabel}`"
    :title="nextLabel"
    @click="uiStore.toggleTheme"
  >
    <span class="theme-toggle__palette" aria-hidden="true">
      <span class="theme-toggle__swatch theme-toggle__swatch--primary" />
      <span class="theme-toggle__swatch theme-toggle__swatch--accent" />
      <span class="theme-toggle__swatch theme-toggle__swatch--soft" />
    </span>
    <span class="hidden sm:inline">{{ currentLabel }}</span>
  </button>
</template>

<style scoped>
.theme-toggle__palette {
  display: inline-grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  width: 2.25rem;
  height: 1rem;
  overflow: hidden;
  border: 1px solid var(--color-border);
  border-radius: 999px;
  background: var(--color-surface);
}

.theme-toggle__swatch--primary {
  background: var(--color-primary-bg);
}

.theme-toggle__swatch--accent {
  background: var(--color-primary-muted);
}

.theme-toggle__swatch--soft {
  background: var(--color-primary-soft);
}
</style>
