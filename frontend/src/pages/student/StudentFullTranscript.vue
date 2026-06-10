<script setup>
import { computed, onMounted, ref } from 'vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import PaginationControls from '../../components/common/PaginationControls.vue'
import CreditSummaryCard from '../../components/dashboard/CreditSummaryCard.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { studentService } from '../../services/studentService'
import { useUiStore } from '../../stores/uiStore'
import { usePagination } from '../../composables/usePagination'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const transcript = ref(null)
const transcriptSemesters = computed(() => transcript.value?.semesters ?? [])
const uiStore = useUiStore()

const cumulativeCredits = computed(() =>
  transcriptSemesters.value.reduce((total, semester) => total + Number(semester.summary?.earned_credits ?? 0), 0),
)

const { currentPage: semesterPage, paginatedItems: paginatedSemesters } = usePagination(transcriptSemesters)

const columns = [
  { key: 'course_code', label: 'Code' },
  { key: 'course_name_th', label: 'Course' },
  { key: 'credits', label: 'Credits' },
  { key: 'final_grade', label: 'Grade' },
  { key: 'grade_point', label: 'Point' },
]

async function loadTranscript() {
  transcript.value = extractData(await studentService.fullTranscript())
}

onMounted(loadTranscript)
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Full Transcript') }}</h1>

    <div v-if="transcript" class="grid gap-4 md:grid-cols-3">
      <GpaCard label="Cumulative GPA" :value="formatNumber(transcript.cumulative_gpa)" />
      <CreditSummaryCard title="Cumulative Credits" :value="cumulativeCredits" tone="green" />
      <CreditSummaryCard title="Semesters" :value="transcript.semesters?.length ?? 0" tone="slate" />
    </div>

    <div v-for="semester in paginatedSemesters" :key="semester.semester.id" class="space-y-3 rounded-lg border border-slate-200 bg-white p-4">
      <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">{{ semesterLabel(semester.semester) }}</h2>
          <p class="text-sm text-slate-500">
            {{
              uiStore.t('registeredEarnedGpaCredits', {
                registered: semester.summary?.registered_credits ?? 0,
                earned: semester.summary?.earned_credits ?? 0,
                gpa: semester.summary?.gpa_credits ?? 0,
              })
            }}
          </p>
        </div>
        <span class="text-lg font-semibold text-blue-800">{{ uiStore.t('GPA') }} {{ formatNumber(semester.summary?.semester_gpa) }}</span>
      </div>
      <DataTable :columns="columns" :rows="semester.courses">
        <template #cell-course_name_th="{ row }">{{ courseTitle(row, uiStore.language) }}</template>
        <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
        <template #cell-grade_point="{ value }">{{ value === null ? '-' : formatNumber(value) }}</template>
      </DataTable>
    </div>
    <PaginationControls v-model:current-page="semesterPage" label="semesters" :total-items="transcriptSemesters.length" />
  </section>
</template>
