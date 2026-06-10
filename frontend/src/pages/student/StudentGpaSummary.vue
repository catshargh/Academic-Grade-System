<script setup>
import { computed, onMounted, ref } from 'vue'
import PaginationControls from '../../components/common/PaginationControls.vue'
import CreditSummaryCard from '../../components/dashboard/CreditSummaryCard.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { studentService } from '../../services/studentService'
import { useUiStore } from '../../stores/uiStore'
import { usePagination } from '../../composables/usePagination'
import { extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const transcript = ref(null)
const uiStore = useUiStore()

const rows = computed(() =>
  (transcript.value?.semesters ?? []).map((semester) => ({
    id: semester.semester.id,
    semester: semesterLabel(semester.semester),
    registered_credits: semester.summary?.registered_credits ?? 0,
    earned_credits: semester.summary?.earned_credits ?? 0,
    gpa_credits: semester.summary?.gpa_credits ?? 0,
    semester_gpa: semester.summary?.semester_gpa,
  })),
)

const cumulativeCredits = computed(() =>
  rows.value.reduce((total, row) => total + Number(row.earned_credits ?? 0), 0),
)

const { currentPage: trendPage, paginatedItems: paginatedTrendRows } = usePagination(rows)

const columns = [
  { key: 'semester', label: 'Semester' },
  { key: 'registered_credits', label: 'Registered' },
  { key: 'earned_credits', label: 'Earned' },
  { key: 'gpa_credits', label: 'GPA Credits' },
  { key: 'semester_gpa', label: 'GPA' },
]

async function loadTranscript() {
  transcript.value = extractData(await studentService.fullTranscript())
}

function barWidth(gpa) {
  return `${Math.min((Number(gpa ?? 0) / 4) * 100, 100)}%`
}

onMounted(loadTranscript)
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('GPA Summary') }}</h1>

    <div class="grid gap-4 md:grid-cols-3">
      <GpaCard label="Cumulative GPA" :value="formatNumber(transcript?.cumulative_gpa)" />
      <CreditSummaryCard title="Cumulative Credits" :value="cumulativeCredits" tone="green" />
      <CreditSummaryCard title="Completed Semesters" :value="rows.length" tone="slate" />
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4">
      <h2 class="mb-4 text-lg font-semibold text-slate-900">{{ uiStore.t('GPA Trend') }}</h2>
      <div class="space-y-3">
        <div v-for="row in paginatedTrendRows" :key="row.id" class="grid gap-2 sm:grid-cols-[9rem_1fr_4rem] sm:items-center">
          <span class="text-sm font-medium text-slate-700">{{ row.semester }}</span>
          <div class="h-3 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-blue-700" :style="{ width: barWidth(row.semester_gpa) }" />
          </div>
          <span class="text-sm font-semibold text-blue-800">{{ formatNumber(row.semester_gpa) }}</span>
        </div>
      </div>
      <PaginationControls v-model:current-page="trendPage" label="semesters" :total-items="rows.length" class="mt-4 -mx-4 -mb-4" />
    </div>

    <DataTable :columns="columns" :rows="rows">
      <template #cell-semester_gpa="{ value }">{{ formatNumber(value) }}</template>
    </DataTable>
  </section>
</template>
