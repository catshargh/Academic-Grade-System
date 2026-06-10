import { computed, ref, unref, watch } from 'vue'

export const DEFAULT_PAGE_SIZE = 10

export function usePagination(items, pageSize = DEFAULT_PAGE_SIZE) {
  const currentPage = ref(1)
  const normalizedPageSize = computed(() => Math.max(1, Number(unref(pageSize)) || DEFAULT_PAGE_SIZE))
  const totalItems = computed(() => unref(items)?.length ?? 0)
  const pageCount = computed(() => Math.max(1, Math.ceil(totalItems.value / normalizedPageSize.value)))
  const startIndex = computed(() => (currentPage.value - 1) * normalizedPageSize.value)
  const endIndex = computed(() => Math.min(startIndex.value + normalizedPageSize.value, totalItems.value))
  const paginatedItems = computed(() => (unref(items) ?? []).slice(startIndex.value, endIndex.value))

  watch(
    () => unref(items),
    () => {
      currentPage.value = 1
    },
  )

  watch([pageCount, normalizedPageSize], () => {
    currentPage.value = Math.min(Math.max(currentPage.value, 1), pageCount.value)
  })

  return {
    currentPage,
    endIndex,
    pageCount,
    pageSize: normalizedPageSize,
    paginatedItems,
    startIndex,
    totalItems,
  }
}
