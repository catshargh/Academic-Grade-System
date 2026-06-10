<script setup>
import { RouterLink, useRoute } from 'vue-router'
import { useUiStore } from '../../stores/uiStore'

defineProps({
  title: {
    type: String,
    default: 'Academic Grade System',
  },
  menu: {
    type: Array,
    default: () => [],
  },
  open: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['close'])
const route = useRoute()
const uiStore = useUiStore()

function isMenuItemActive(item) {
  if (item.activeIncludes) {
    return route.path.includes(item.activeIncludes)
  }

  if (item.exact) {
    return route.path === item.path
  }

  return route.path === item.path || route.path.startsWith(`${item.path}/`)
}
</script>

<template>
  <aside
    :class="[
      'fixed inset-y-0 left-0 z-40 w-72 overflow-y-auto border-r border-slate-200 bg-white transition-transform lg:translate-x-0',
      open ? 'translate-x-0' : '-translate-x-full',
    ]"
  >
    <div class="flex h-16 items-center border-b border-slate-200 px-5">
      <div>
        <p class="text-sm font-semibold text-blue-800">{{ uiStore.t(title) }}</p>
        <p class="text-xs text-slate-500">{{ uiStore.t('brandTitle') }}</p>
      </div>
    </div>
    <nav class="space-y-1 px-3 py-4">
      <RouterLink
        v-for="item in menu"
        :key="`${item.label}-${item.path}`"
        :to="item.path"
        :class="[
          'block rounded-md px-3 py-2 text-sm font-medium transition',
          isMenuItemActive(item) ? 'sidebar-link--active' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-800',
        ]"
        @click="emit('close')"
      >
        {{ uiStore.t(item.label) }}
      </RouterLink>
    </nav>
  </aside>
  <button
    v-if="open"
    class="fixed inset-0 z-30 bg-slate-950/30 lg:hidden"
    type="button"
    :aria-label="uiStore.t('Close sidebar')"
    @click="emit('close')"
  />
</template>
