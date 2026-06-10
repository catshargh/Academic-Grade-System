<script setup>
import { computed, onMounted, ref } from 'vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { studentService } from '../../services/studentService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const transcript = ref(null)
const uiStore = useUiStore()

const courses = computed(() =>
  (transcript.value?.semesters ?? []).flatMap((semester) =>
    (semester.courses ?? []).map((course) => ({
      ...course,
      id: course.enrollment_id,
      semester_label: semesterLabel(semester.semester),
      course_title: courseTitle(course, uiStore.language),
    })),
  ),
)

const columns = [
  { key: 'semester_label', label: 'Semester' },
  { key: 'course_title', label: 'Course' },
  { key: 'credits', label: 'Credits' },
  { key: 'enrollment_status', label: 'Status' },
  { key: 'total_score', label: 'Total' },
  { key: 'final_grade', label: 'Grade' },
]

async function loadTranscript() {
  transcript.value = extractData(await studentService.fullTranscript())
}

onMounted(loadTranscript)
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('My Courses') }}</h1>
    <DataTable :columns="columns" :rows="courses">
      <template #cell-course_title="{ row }">{{ courseTitle(row, uiStore.language) }}</template>
      <template #cell-total_score="{ value }">{{ formatNumber(value) }}</template>
      <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
      <template #actions="{ row }">
        <RouterLink :to="`/student/courses/${row.enrollment_id}/scores`" class="text-sm font-medium text-blue-700 hover:text-blue-900">
          {{ uiStore.t('Scores') }}
        </RouterLink>
      </template>
    </DataTable>
  </section>
</template>
