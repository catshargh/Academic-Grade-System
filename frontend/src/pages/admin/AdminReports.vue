<script setup>
import { computed, onMounted, ref } from 'vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import PaginationControls from '../../components/common/PaginationControls.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { usePagination } from '../../composables/usePagination'
import { courseTitle, extractCollection, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const semesters = ref([])
const students = ref([])
const selectedSemesterId = ref('')
const selectedStudentId = ref('')
const semesterReport = ref(null)
const transcript = ref(null)
const uiStore = useUiStore()
const transcriptSemesters = computed(() => transcript.value?.semesters ?? [])
const { currentPage: transcriptSemesterPage, paginatedItems: paginatedTranscriptSemesters } = usePagination(transcriptSemesters)

const semesterOptions = computed(() =>
  semesters.value.map((semester) => ({ label: semesterLabel(semester), value: semester.id })),
)

const studentOptions = computed(() =>
  students.value.map((student) => ({
    label: `${student.name} (${student.student_profile?.student_code ?? student.email})`,
    value: student.id,
  })),
)

const semesterColumns = [
  { key: 'student_id', label: 'Student ID' },
  { key: 'registered_credits', label: 'Registered' },
  { key: 'earned_credits', label: 'Earned' },
  { key: 'gpa_credits', label: 'GPA Credits' },
  { key: 'semester_gpa', label: 'GPA' },
]

const transcriptColumns = [
  { key: 'course_code', label: 'Code' },
  { key: 'course_name_th', label: 'Course' },
  { key: 'credits', label: 'Credits' },
  { key: 'final_grade', label: 'Grade' },
  { key: 'grade_point', label: 'Point' },
]

async function loadOptions() {
  const [semesterPayload, studentPayload] = await Promise.all([
    adminService.semesters.list({ per_page: 100 }),
    adminService.users({ role: 'student', status: 'approved', per_page: 100 }),
  ])
  semesters.value = extractCollection(semesterPayload)
  students.value = extractCollection(studentPayload)
  selectedSemesterId.value = semesters.value[0]?.id ?? ''
  selectedStudentId.value = students.value[0]?.id ?? ''
}

async function loadSemesterReport() {
  if (!selectedSemesterId.value) return
  semesterReport.value = extractData(await adminService.semesterReport(selectedSemesterId.value))
}

async function loadStudentTranscript() {
  if (!selectedStudentId.value) return
  transcript.value = extractData(await adminService.studentTranscript(selectedStudentId.value))
}

onMounted(async () => {
  await loadOptions()
})
</script>

<template>
  <section class="space-y-6">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Reports') }}</h1>

    <div class="grid gap-5 xl:grid-cols-2">
      <div class="space-y-4 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
          <BaseSelect v-model="selectedSemesterId" label="Semester" :options="semesterOptions" class="sm:flex-1" />
          <BaseButton @click="loadSemesterReport">View Semester Report</BaseButton>
        </div>

        <div v-if="semesterReport" class="space-y-4">
          <div class="grid gap-3 sm:grid-cols-3">
            <GpaCard label="Students" :value="semesterReport.total_students" />
            <GpaCard label="Enrollments" :value="semesterReport.total_enrollments" />
            <GpaCard label="Semester" :value="semesterLabel(semesterReport.semester)" />
          </div>
          <DataTable :columns="semesterColumns" :rows="semesterReport.students ?? []">
            <template #cell-semester_gpa="{ value }">{{ formatNumber(value) }}</template>
          </DataTable>
        </div>
      </div>

      <div class="space-y-4 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
          <BaseSelect v-model="selectedStudentId" label="Student" :options="studentOptions" class="sm:flex-1" />
          <BaseButton @click="loadStudentTranscript">View Transcript</BaseButton>
        </div>

        <div v-if="transcript" class="space-y-4">
          <div class="grid gap-3 sm:grid-cols-2">
            <GpaCard label="Cumulative GPA" :value="formatNumber(transcript.cumulative_gpa)" />
            <GpaCard label="Semesters" :value="transcript.semesters?.length ?? 0" />
          </div>

          <div v-for="semester in paginatedTranscriptSemesters" :key="semester.semester.id" class="space-y-3">
            <div class="flex items-center justify-between border-b border-slate-200 pb-2">
              <h2 class="font-semibold text-slate-900">{{ semesterLabel(semester.semester) }}</h2>
              <span class="text-sm text-slate-500">{{ uiStore.t('GPA') }} {{ formatNumber(semester.summary?.semester_gpa) }}</span>
            </div>
            <DataTable :columns="transcriptColumns" :rows="semester.courses">
              <template #cell-course_name_th="{ row }">{{ courseTitle(row, uiStore.language) }}</template>
              <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
              <template #cell-grade_point="{ value }">{{ value === null ? '-' : formatNumber(value) }}</template>
            </DataTable>
          </div>
          <PaginationControls
            v-model:current-page="transcriptSemesterPage"
            label="semesters"
            :total-items="transcriptSemesters.length"
          />
        </div>
      </div>
    </div>
  </section>
</template>
