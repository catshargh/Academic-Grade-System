<script setup>
import LanguageSwitcher from '../components/common/LanguageSwitcher.vue'
import ThemeToggle from '../components/common/ThemeToggle.vue'
import { useUiStore } from '../stores/uiStore'

const uiStore = useUiStore()
</script>

<template>
  <main class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10">
    <section class="w-full max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
      <div class="mb-6 flex items-start justify-between gap-4">
        <div class="min-w-0">
          <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">{{ uiStore.t('brandEyebrow') }}</p>
          <h1 class="mt-2 text-2xl font-semibold text-slate-950">{{ uiStore.t('brandTitle') }}</h1>
        </div>
        <div class="flex shrink-0 items-center gap-2">
          <ThemeToggle />
          <LanguageSwitcher />
        </div>
      </div>
      <RouterView />
    </section>
  </main>
</template>
