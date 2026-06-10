<script setup>
import BaseButton from './BaseButton.vue'
import LanguageSwitcher from './LanguageSwitcher.vue'
import ThemeToggle from './ThemeToggle.vue'
import { useUiStore } from '../../stores/uiStore'

defineProps({
  user: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['toggle-sidebar', 'logout'])
const uiStore = useUiStore()
</script>

<template>
  <header
    class="sticky top-0 z-20 flex min-h-16 flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 sm:flex-nowrap lg:px-6"
  >
    <div class="flex min-w-0 items-center gap-3">
      <BaseButton variant="secondary" size="sm" class="lg:hidden" @click="emit('toggle-sidebar')">
        {{ uiStore.t('menu') }}
      </BaseButton>
      <div class="min-w-0">
        <p class="truncate text-sm font-semibold text-slate-900">{{ user?.name ?? uiStore.t('fallbackUser') }}</p>
        <p class="truncate text-xs capitalize text-slate-500">{{ user?.role ?? uiStore.t('fallbackRole') }}</p>
      </div>
    </div>
    <div class="flex shrink-0 items-center gap-2">
      <ThemeToggle />
      <LanguageSwitcher />
      <BaseButton variant="secondary" size="sm" @click="emit('logout')">
        {{ uiStore.t('logout') }}
      </BaseButton>
    </div>
  </header>
</template>
