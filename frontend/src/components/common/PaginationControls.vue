<script setup>
import { computed } from 'vue'
import { DEFAULT_PAGE_SIZE } from '../../composables/usePagination'
import { useUiStore } from '../../stores/uiStore'

const props = defineProps({
  currentPage: {
    type: Number,
    default: 1,
  },
  label: {
    type: String,
    default: 'items',
  },
  pageSize: {
    type: Number,
    default: DEFAULT_PAGE_SIZE,
  },
  totalItems: {
    type: Number,
    default: 0,
  },
})

const emit = defineEmits(['update:currentPage'])
const uiStore = useUiStore()

const normalizedPageSize = computed(() => Math.max(1, Number(props.pageSize) || DEFAULT_PAGE_SIZE))
const pageCount = computed(() => Math.max(1, Math.ceil(props.totalItems / normalizedPageSize.value)))
const safeCurrentPage = computed(() => Math.min(Math.max(props.currentPage, 1), pageCount.value))
const firstItem = computed(() => (props.totalItems === 0 ? 0 : (safeCurrentPage.value - 1) * normalizedPageSize.value + 1))
const lastItem = computed(() => Math.min(safeCurrentPage.value * normalizedPageSize.value, props.totalItems))

const visiblePages = computed(() => {
  const maxVisiblePages = 5
  const count = pageCount.value
  let start = Math.max(1, safeCurrentPage.value - Math.floor(maxVisiblePages / 2))
  let end = Math.min(count, start + maxVisiblePages - 1)
  start = Math.max(1, end - maxVisiblePages + 1)

  const pages = []
  for (let page = start; page <= end; page += 1) {
    pages.push(page)
  }
  return pages
})

function goToPage(page) {
  emit('update:currentPage', Math.min(Math.max(page, 1), pageCount.value))
}
</script>

<template>
  <nav
    v-if="pageCount > 1"
    class="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between"
    :aria-label="uiStore.t('Pagination')"
  >
    <p>
      {{ uiStore.t('pageShowing', { first: firstItem, last: lastItem, total: totalItems, label: uiStore.t(label) }) }}
      <span class="text-slate-400">({{ uiStore.t('perPage', { size: normalizedPageSize }) }})</span>
    </p>

    <div class="flex flex-wrap items-center gap-1">
      <button
        type="button"
        class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-slate-300 bg-white px-3 font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
        :disabled="safeCurrentPage === 1"
        :aria-label="uiStore.t('Previous page')"
        @click="goToPage(safeCurrentPage - 1)"
      >
        &lt;
      </button>

      <button
        v-if="visiblePages[0] > 1"
        type="button"
        class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-slate-300 bg-white px-3 font-medium text-slate-700 transition hover:bg-slate-100"
        @click="goToPage(1)"
      >
        1
      </button>
      <span v-if="visiblePages[0] > 2" class="px-2 text-slate-400">...</span>

      <button
        v-for="page in visiblePages"
        :key="page"
        type="button"
        class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border px-3 font-medium transition"
        :class="
          page === safeCurrentPage
            ? 'border-blue-700 bg-blue-700 text-white'
            : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100'
        "
        :aria-current="page === safeCurrentPage ? 'page' : undefined"
        @click="goToPage(page)"
      >
        {{ page }}
      </button>

      <span v-if="visiblePages.at(-1) < pageCount - 1" class="px-2 text-slate-400">...</span>
      <button
        v-if="visiblePages.at(-1) < pageCount"
        type="button"
        class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-slate-300 bg-white px-3 font-medium text-slate-700 transition hover:bg-slate-100"
        @click="goToPage(pageCount)"
      >
        {{ pageCount }}
      </button>

      <button
        type="button"
        class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-slate-300 bg-white px-3 font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
        :disabled="safeCurrentPage === pageCount"
        :aria-label="uiStore.t('Next page')"
        @click="goToPage(safeCurrentPage + 1)"
      >
        &gt;
      </button>
    </div>
  </nav>
</template>
