<script setup>
import ProgressSpinner from './ProgressSpinner.vue'
import Skeleton from './Skeleton.vue'
import { useUiStore } from '../../stores/uiStore'

const uiStore = useUiStore()
</script>

<template>
  <div
    :class="['loading-overlay fixed inset-0 z-50 flex items-center justify-center px-4 py-8', `loading-theme-${uiStore.theme}`]"
    role="status"
    aria-live="polite"
  >
    <div class="loading-panel w-full max-w-2xl overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl">
      <div class="loading-header flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4">
        <div class="flex min-w-0 items-center gap-3">
          <span class="loading-spinner-shell flex h-11 w-11 shrink-0 items-center justify-center rounded-full">
            <ProgressSpinner size="md" :label="uiStore.t('Loading page')" />
          </span>
          <div class="min-w-0">
            <p class="text-sm font-semibold text-slate-950">{{ uiStore.t('Loading page') }}</p>
            <p class="text-xs text-slate-500">{{ uiStore.t('Please wait while the latest data loads.') }}</p>
          </div>
        </div>
        <div class="hidden min-w-32 shrink-0 sm:block">
          <Skeleton class="loading-skeleton mb-2 h-2 w-full rounded-full" />
          <Skeleton class="loading-skeleton ml-auto h-2 w-2/3 rounded-full" />
        </div>
      </div>

      <div class="loading-progress" aria-hidden="true"></div>

      <div class="grid gap-4 p-5 md:grid-cols-[0.85fr_1.15fr]">
        <div class="space-y-3">
          <div class="loading-card rounded-lg border border-slate-200 p-4">
            <Skeleton class="loading-skeleton h-4 w-24 rounded-full" />
            <Skeleton class="loading-skeleton mt-4 h-8 w-16 rounded-md" />
            <Skeleton class="loading-skeleton mt-3 h-3 w-full rounded-full" />
            <Skeleton class="loading-skeleton mt-2 h-3 w-3/4 rounded-full" />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div class="loading-tile rounded-lg border border-slate-200 p-3">
              <Skeleton class="loading-skeleton h-3 w-16 rounded-full" />
              <Skeleton class="loading-skeleton mt-3 h-6 w-12 rounded-md" />
            </div>
            <div class="loading-tile rounded-lg border border-slate-200 p-3">
              <Skeleton class="loading-skeleton h-3 w-14 rounded-full" />
              <Skeleton class="loading-skeleton mt-3 h-6 w-10 rounded-md" />
            </div>
          </div>
        </div>

        <div class="loading-table rounded-lg border border-slate-200">
          <div class="grid grid-cols-[1.1fr_0.8fr_0.7fr] gap-3 border-b border-slate-200 p-3">
            <Skeleton class="loading-skeleton h-3 rounded-full" />
            <Skeleton class="loading-skeleton h-3 rounded-full" />
            <Skeleton class="loading-skeleton h-3 rounded-full" />
          </div>
          <div class="space-y-3 p-3">
            <div v-for="row in 4" :key="row" class="grid grid-cols-[1.1fr_0.8fr_0.7fr] items-center gap-3">
              <Skeleton class="loading-skeleton h-4 rounded-full" />
              <Skeleton class="loading-skeleton h-4 rounded-full" />
              <Skeleton class="loading-skeleton h-7 rounded-md" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.loading-overlay {
  --loading-overlay-bg: rgb(52 73 121 / 0.22);
  --loading-panel-bg: #fffafb;
  --loading-panel-shadow: 0 22px 60px rgb(52 73 121 / 0.2);
  --loading-header-bg: linear-gradient(180deg, rgb(255 255 255 / 0.72), transparent);
  --loading-spinner-color: var(--color-primary-link);
  --loading-spinner-bg: #eef2ff;
  --loading-spinner-ring: rgb(93 109 165 / 0.22);
  --loading-progress-track: #eee7f0;
  --loading-progress-bar: var(--color-primary-bg);
  --loading-surface-bg: #fffafb;
  --loading-skeleton-bg: linear-gradient(90deg, #f2e2e8 0%, #ead8e0 48%, #f2e2e8 100%);
  --loading-border: var(--color-border);
  --loading-divider: var(--color-border);
  background: rgb(52 73 121 / 0.22);
  backdrop-filter: blur(5px);
}

.loading-panel {
  background: var(--loading-panel-bg);
  border-color: var(--loading-border);
  box-shadow: var(--loading-panel-shadow);
}

.loading-header {
  background: var(--loading-header-bg);
  border-color: var(--loading-divider);
}

.loading-spinner-shell {
  color: var(--loading-spinner-color);
  background: var(--loading-spinner-bg);
  box-shadow: inset 0 0 0 1px var(--loading-spinner-ring);
}

.loading-progress {
  position: relative;
  height: 3px;
  overflow: hidden;
  background: var(--loading-progress-track);
}

.loading-progress::after {
  position: absolute;
  inset-block: 0;
  left: -35%;
  width: 35%;
  content: "";
  background: var(--loading-progress-bar);
  border-radius: 999px;
  animation: loading-progress-slide 1.2s ease-in-out infinite;
}

.loading-card,
.loading-tile,
.loading-table {
  background: var(--loading-surface-bg);
  border-color: var(--loading-border);
}

.loading-skeleton {
  background: var(--loading-skeleton-bg);
  background-size: 220% 100%;
  animation: loading-sheen 1.35s ease-in-out infinite;
}

.loading-table > div {
  border-color: var(--loading-divider);
}

@keyframes loading-progress-slide {
  0% {
    transform: translateX(0);
  }

  50% {
    transform: translateX(240%);
  }

  100% {
    transform: translateX(385%);
  }
}

@keyframes loading-sheen {
  0% {
    background-position: 110% 0;
  }

  100% {
    background-position: -110% 0;
  }
}

.loading-theme-dark {
  --loading-overlay-bg: rgb(4 10 25 / 0.68);
  --loading-panel-bg: #0b1838;
  --loading-panel-shadow: 0 22px 70px rgb(0 0 0 / 0.34);
  --loading-header-bg: #101f42;
  --loading-spinner-color: #88a5e0;
  --loading-spinner-bg: rgb(18 36 72 / 0.82);
  --loading-spinner-ring: rgb(136 165 224 / 0.2);
  --loading-progress-track: rgb(58 96 160 / 0.18);
  --loading-progress-bar: #6f8fd0;
  --loading-surface-bg: #111f41;
  --loading-skeleton-bg: linear-gradient(90deg, #1a315f 0%, #274778 48%, #1a315f 100%);
  --loading-border: rgb(58 96 160 / 0.38);
  --loading-divider: rgb(58 96 160 / 0.32);
  background: var(--loading-overlay-bg);
}
</style>
