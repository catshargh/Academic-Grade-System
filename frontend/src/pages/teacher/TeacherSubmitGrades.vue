<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { calculateWeightTotal } from '../../utils/gradeUtils'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const route = useRoute()
const section = ref(null)
const alert = ref(null)
const submitting = ref(false)
const uiStore = useUiStore()

const columns = [
  { key: 'student', label: 'Student' },
  { key: 'enrollment_status', label: 'Status' },
  { key: 'total_score', label: 'Total Score' },
  { key: 'final_grade', label: 'Final Grade' },
  { key: 'grade_point', label: 'Point' },
]

const totalWeight = computed(() => calculateWeightTotal(section.value?.score_components ?? []))
const canSubmit = computed(() => section.value && !section.value.grades_locked && totalWeight.value === 100)

async function loadSection() {
  section.value = extractData(await teacherService.section(route.params.id))
}

async function submitGrades() {
  if (!confirm(uiStore.t('Submit final grades for this course section?'))) return
  submitting.value = true
  try {
    await teacherService.submitGrades(route.params.id)
    alert.value = { type: 'success', message: 'Grades submitted and locked.' }
    await loadSection()
  } catch (error) {
    alert.value = { type: 'error', message: error.response?.data?.message ?? 'Unable to submit grades.' }
  } finally {
    submitting.value = false
  }
}

onMounted(loadSection)
</script>

<template>
  <section v-if="section" class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Grade Submission') }}</h1>
        <p class="mt-1 text-sm text-slate-500">
          {{ courseTitle(section.course, uiStore.language) }} | {{ semesterLabel(section.semester) }} |
          {{ uiStore.t('sectionLine', { section: section.section_no }) }}
        </p>
      </div>
      <BaseButton variant="success" :loading="submitting" :disabled="!canSubmit" @click="submitGrades">Submit Grades</BaseButton>
    </div>

    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <AlertMessage v-if="section.grades_locked" type="info" message="This section has already been submitted and is locked." />
    <AlertMessage
      v-else-if="totalWeight !== 100"
      type="warning"
      :message="uiStore.t('scoreComponentWeightWarning', { weight: formatNumber(totalWeight) })"
    />

    <DataTable :columns="columns" :rows="section.enrollments ?? []">
      <template #cell-student="{ row }">
        {{ row.student?.student_profile?.student_code ?? '-' }} {{ row.student?.name ?? '-' }}
      </template>
      <template #cell-total_score="{ value }">{{ formatNumber(value) }}</template>
      <template #cell-final_grade="{ value }"><GradeBadge :grade="value" /></template>
      <template #cell-grade_point="{ value }">{{ value === null ? '-' : formatNumber(value) }}</template>
    </DataTable>
  </section>
</template>
