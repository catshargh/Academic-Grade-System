<script setup>
import { computed, onMounted, ref } from 'vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import CreditSummaryCard from '../../components/dashboard/CreditSummaryCard.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { studentService } from '../../services/studentService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const dashboard = ref(null)
const uiStore = useUiStore()

const courses = computed(() => dashboard.value?.courses ?? [])
const summary = computed(() => dashboard.value?.summary ?? {})

const columns = [
  { key: 'course', label: 'Course' },
  { key: 'credits', label: 'Credits' },
  { key: 'enrollment_status', label: 'Status' },
  { key: 'final_grade', label: 'Grade' },
]

async function loadDashboard() {
  dashboard.value = extractData(await studentService.dashboard())
}

onMounted(loadDashboard)
</script>

<template>
  <section class="space-y-5">
    <div>
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Student Dashboard') }}</h1>
      <p class="mt-1 text-sm text-slate-500">
        {{ uiStore.t('Current semester') }}: {{ semesterLabel(dashboard?.current_semester) }}
      </p>
    </div>

    <div class="grid gap-4 md:grid-cols-5">
      <CreditSummaryCard title="Registered Credits" :value="summary.registered_credits ?? 0" />
      <CreditSummaryCard title="Earned Credits" :value="summary.earned_credits ?? 0" tone="green" />
      <CreditSummaryCard title="GPA Credits" :value="summary.gpa_credits ?? 0" tone="amber" />
      <GpaCard label="Semester GPA" :value="formatNumber(dashboard?.latest_gpa)" />
      <GpaCard label="Cumulative GPA" :value="formatNumber(dashboard?.cumulative_gpa)" />
    </div>

    <div class="space-y-3">
      <h2 class="text-lg font-semibold text-slate-900">{{ uiStore.t('Latest Enrolled Courses') }}</h2>
      <DataTable :columns="columns" :rows="courses">
        <template #cell-course="{ row }">{{ courseTitle(row.course_section?.course, uiStore.language) }}</template>
        <template #cell-credits="{ row }">{{ row.course_section?.course?.credits ?? '-' }}</template>
        <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
        <template #actions="{ row }">
          <RouterLink :to="`/student/courses/${row.id}/scores`" class="text-sm font-medium text-blue-700 hover:text-blue-900">
            {{ uiStore.t('View Scores') }}
          </RouterLink>
        </template>
      </DataTable>
    </div>
  </section>
</template>
