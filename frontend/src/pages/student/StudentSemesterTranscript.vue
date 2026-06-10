<script setup>
import { computed, onMounted, ref } from 'vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import CreditSummaryCard from '../../components/dashboard/CreditSummaryCard.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { studentService } from '../../services/studentService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractCollection, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const semesters = ref([])
const selectedSemesterId = ref('')
const transcript = ref(null)
const uiStore = useUiStore()

const semesterOptions = computed(() =>
  semesters.value.map((semester) => ({ label: semesterLabel(semester), value: semester.id })),
)

const columns = [
  { key: 'course_code', label: 'Code' },
  { key: 'course_name_th', label: 'Course' },
  { key: 'credits', label: 'Credits' },
  { key: 'enrollment_status', label: 'Status' },
  { key: 'final_grade', label: 'Grade' },
  { key: 'grade_point', label: 'Point' },
]

async function loadSemesters() {
  semesters.value = extractCollection(await studentService.semesters())
  selectedSemesterId.value = semesters.value[0]?.id ?? ''
}

async function loadTranscript() {
  if (!selectedSemesterId.value) return
  transcript.value = extractData(await studentService.semesterTranscript(selectedSemesterId.value))
}

onMounted(async () => {
  await loadSemesters()
  await loadTranscript()
})
</script>

<template>
  <section class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Semester Transcript') }}</h1>
        <p v-if="transcript?.student" class="mt-1 text-sm text-slate-500">
          {{ transcript.student.student_code }} | {{ transcript.student.name }} | {{ transcript.student.major }}
        </p>
      </div>
      <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <BaseSelect v-model="selectedSemesterId" label="Semester" :options="semesterOptions" />
        <BaseButton @click="loadTranscript">View</BaseButton>
      </div>
    </div>

    <template v-if="transcript">
      <div class="grid gap-4 md:grid-cols-4">
        <CreditSummaryCard title="Registered" :value="transcript.summary?.registered_credits ?? 0" />
        <CreditSummaryCard title="Earned" :value="transcript.summary?.earned_credits ?? 0" tone="green" />
        <CreditSummaryCard title="GPA Credits" :value="transcript.summary?.gpa_credits ?? 0" tone="amber" />
        <GpaCard label="Semester GPA" :value="formatNumber(transcript.summary?.semester_gpa)" />
      </div>

      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
          <h2 class="text-lg font-semibold text-slate-900">{{ semesterLabel(transcript.semester) }}</h2>
          <span class="text-sm text-slate-500">{{ uiStore.t('statusLine', { status: uiStore.t('completed') }) }}</span>
        </div>
        <DataTable :columns="columns" :rows="transcript.courses ?? []">
          <template #cell-course_name_th="{ row }">{{ courseTitle(row, uiStore.language) }}</template>
          <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
          <template #cell-grade_point="{ value }">{{ value === null ? '-' : formatNumber(value) }}</template>
        </DataTable>
      </div>
    </template>
  </section>
</template>
