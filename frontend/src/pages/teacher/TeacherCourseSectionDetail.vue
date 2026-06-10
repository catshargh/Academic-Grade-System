<script setup>
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const route = useRoute()
const section = ref(null)
const uiStore = useUiStore()

const componentColumns = [
  { key: 'component_name', label: 'Component' },
  { key: 'component_type', label: 'Type' },
  { key: 'max_score', label: 'Max' },
  { key: 'weight_percentage', label: 'Weight' },
]

const gradeCriteriaColumns = [
  { key: 'grade', label: 'Grade' },
  { key: 'score_range', label: 'Score Range' },
  { key: 'grade_point', label: 'Point' },
]

const studentColumns = [
  { key: 'student', label: 'Student' },
  { key: 'enrollment_status', label: 'Status' },
  { key: 'total_score', label: 'Total' },
  { key: 'final_grade', label: 'Grade' },
]

async function loadSection() {
  section.value = extractData(await teacherService.section(route.params.id))
}

function instructorNames(section) {
  const instructors = section.teachers?.length ? section.teachers : section.teacher ? [section.teacher] : []
  return instructors.map((teacher) => teacher.name).join(', ') || '-'
}

onMounted(loadSection)
</script>

<template>
  <section v-if="section" class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-950">{{ courseTitle(section.course, uiStore.language) }}</h1>
        <p class="mt-1 text-sm text-slate-500">
          {{ semesterLabel(section.semester) }} | {{ uiStore.t('sectionLine', { section: section.section_no }) }} |
          {{ uiStore.t(section.grades_locked ? 'Submitted' : 'Open') }}
        </p>
        <p class="mt-1 text-sm text-slate-500">{{ uiStore.t('Instructors') }}: {{ instructorNames(section) }}</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <RouterLink :to="`/teacher/course-sections/${section.id}/components`">
          <BaseButton variant="secondary">Score Components</BaseButton>
        </RouterLink>
        <RouterLink :to="`/teacher/course-sections/${section.id}/grade-criteria`">
          <BaseButton variant="secondary">Grade Criteria</BaseButton>
        </RouterLink>
        <RouterLink :to="`/teacher/course-sections/${section.id}/score-grid`">
          <BaseButton>Score Grid</BaseButton>
        </RouterLink>
        <RouterLink :to="`/teacher/course-sections/${section.id}/submit-grades`">
          <BaseButton variant="success">Submit Grades</BaseButton>
        </RouterLink>
      </div>
    </div>

    <div class="grid gap-4 md:grid-cols-4">
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-sm text-slate-500">{{ uiStore.t('Credits') }}</p>
        <p class="mt-2 text-2xl font-semibold text-blue-800">{{ section.course?.credits ?? '-' }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-sm text-slate-500">{{ uiStore.t('Students') }}</p>
        <p class="mt-2 text-2xl font-semibold text-blue-800">{{ section.enrollments?.length ?? 0 }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-sm text-slate-500">{{ uiStore.t('Components') }}</p>
        <p class="mt-2 text-2xl font-semibold text-blue-800">{{ section.score_components?.length ?? 0 }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-sm text-slate-500">{{ uiStore.t('Criteria') }}</p>
        <p class="mt-2 text-2xl font-semibold text-blue-800">{{ section.grade_criteria?.length ?? 0 }}</p>
      </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-3">
      <div class="space-y-3">
        <h2 class="text-lg font-semibold text-slate-900">{{ uiStore.t('Score Components') }}</h2>
        <DataTable :columns="componentColumns" :rows="section.score_components ?? []">
          <template #cell-max_score="{ value }">{{ formatNumber(value) }}</template>
          <template #cell-weight_percentage="{ value }">{{ formatNumber(value) }}%</template>
        </DataTable>
      </div>

      <div class="space-y-3">
        <h2 class="text-lg font-semibold text-slate-900">{{ uiStore.t('Grade Criteria') }}</h2>
        <DataTable :columns="gradeCriteriaColumns" :rows="section.grade_criteria ?? []" :paginated="false">
          <template #cell-grade="{ value }"><GradeBadge :grade="value" /></template>
          <template #cell-score_range="{ row }">
            <span v-if="row.min_score !== null && row.max_score !== null">{{ formatNumber(row.min_score) }} - {{ formatNumber(row.max_score) }}</span>
            <span v-else>-</span>
          </template>
          <template #cell-grade_point="{ value }">{{ value === null ? '-' : formatNumber(value) }}</template>
        </DataTable>
      </div>

      <div class="space-y-3">
        <h2 class="text-lg font-semibold text-slate-900">{{ uiStore.t('Enrolled Students') }}</h2>
        <DataTable :columns="studentColumns" :rows="section.enrollments ?? []">
          <template #cell-student="{ row }">
            {{ row.student?.student_profile?.student_code ?? '-' }} {{ row.student?.name ?? '-' }}
          </template>
          <template #cell-total_score="{ value }">{{ formatNumber(value) }}</template>
          <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
        </DataTable>
      </div>
    </div>
  </section>
</template>
