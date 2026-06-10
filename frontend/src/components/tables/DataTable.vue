<script setup>
import { computed, toRef } from 'vue'
import PaginationControls from '../common/PaginationControls.vue'
import { DEFAULT_PAGE_SIZE, usePagination } from '../../composables/usePagination'
import { useUiStore } from '../../stores/uiStore'

const props = defineProps({
  columns: {
    type: Array,
    required: true,
  },
  rows: {
    type: Array,
    default: () => [],
  },
  emptyText: {
    type: String,
    default: 'No records found.',
  },
  pageSize: {
    type: Number,
    default: DEFAULT_PAGE_SIZE,
  },
  paginated: {
    type: Boolean,
    default: true,
  },
  paginationLabel: {
    type: String,
    default: 'items',
  },
})

const { currentPage, paginatedItems, startIndex } = usePagination(toRef(props, 'rows'), toRef(props, 'pageSize'))
const uiStore = useUiStore()
const displayRows = computed(() => (props.paginated ? paginatedItems.value : props.rows))
const displayStartIndex = computed(() => (props.paginated ? startIndex.value : 0))

function rowKey(row, rowIndex) {
  return row.id ?? `${displayStartIndex.value + rowIndex}-${JSON.stringify(row)}`
}
</script>

<template>
  <div class="app-table overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
      <table class="app-table__table min-w-full divide-y divide-slate-200 text-sm">
        <thead class="app-table__head bg-slate-50">
          <tr>
            <th
              v-for="column in columns"
              :key="column.key"
              class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500"
            >
              {{ uiStore.t(column.label) }}
            </th>
            <th v-if="$slots.actions" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
              {{ uiStore.t('Actions') }}
            </th>
          </tr>
        </thead>
        <tbody class="app-table__body divide-y divide-slate-100 bg-white">
          <tr v-for="(row, rowIndex) in displayRows" :key="rowKey(row, rowIndex)" class="hover:bg-blue-50/40">
            <td v-for="column in columns" :key="column.key" class="whitespace-nowrap px-4 py-3 text-slate-700">
              <slot :name="`cell-${column.key}`" :row="row" :value="row[column.key]">
                {{ row[column.key] ?? '-' }}
              </slot>
            </td>
            <td v-if="$slots.actions" class="whitespace-nowrap px-4 py-3 text-right">
              <slot name="actions" :row="row" />
            </td>
          </tr>
          <tr v-if="rows.length === 0">
            <td :colspan="columns.length + ($slots.actions ? 1 : 0)" class="px-4 py-8 text-center text-slate-500">
              {{ uiStore.t(emptyText) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <PaginationControls
      v-if="paginated"
      v-model:current-page="currentPage"
      :label="uiStore.t(paginationLabel)"
      :page-size="pageSize"
      :total-items="rows.length"
    />
  </div>
</template>
