<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import PaginationControls from '../../components/common/PaginationControls.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { usePagination } from '../../composables/usePagination'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const route = useRoute()
const grid = ref(null)
const scoreValues = ref({})
const alert = ref(null)
const saving = ref(false)
const calculating = ref(false)
const uiStore = useUiStore()

const section = computed(() => grid.value?.course_section)
const components = computed(() => grid.value?.score_components ?? [])
const enrollments = computed(() => grid.value?.enrollments ?? [])
const { currentPage: enrollmentPage, paginatedItems: paginatedEnrollments } = usePagination(enrollments)

async function loadGrid() {
  grid.value = extractData(await teacherService.scoreGrid(route.params.id))
  hydrateScoreValues()
}

function scoreKey(enrollmentId, componentId) {
  return `${enrollmentId}:${componentId}`
}

function hydrateScoreValues() {
  const values = {}
  enrollments.value.forEach((enrollment) => {
    components.value.forEach((component) => {
      const score = enrollment.student_scores?.find((item) => item.score_component_id === component.id)
      values[scoreKey(enrollment.id, component.id)] = score?.raw_score ?? ''
    })
  })
  scoreValues.value = values
}

function buildScoresPayload() {
  const scores = []
  enrollments.value.forEach((enrollment) => {
    components.value.forEach((component) => {
      const rawScore = scoreValues.value[scoreKey(enrollment.id, component.id)]
      if (rawScore !== '' && rawScore !== null && rawScore !== undefined) {
        scores.push({
          enrollment_id: enrollment.id,
          score_component_id: component.id,
          raw_score: rawScore,
        })
      }
    })
  })
  return scores
}

function existingWeightedScore(enrollment, component) {
  return enrollment.student_scores?.find((item) => item.score_component_id === component.id)?.weighted_score
}

async function saveScores() {
  saving.value = true
  try {
    await teacherService.saveScores(route.params.id, buildScoresPayload())
    alert.value = { type: 'success', message: 'Scores saved.' }
    await loadGrid()
  } catch (error) {
    alert.value = { type: 'error', message: error.response?.data?.message ?? 'Unable to save scores.' }
  } finally {
    saving.value = false
  }
}

async function calculateGrades() {
  calculating.value = true
  try {
    await teacherService.calculateGrades(route.params.id)
    alert.value = { type: 'success', message: 'Grades calculated.' }
    await loadGrid()
  } catch (error) {
    alert.value = { type: 'error', message: error.response?.data?.message ?? 'Unable to calculate grades.' }
  } finally {
    calculating.value = false
  }
}

onMounted(loadGrid)
</script>

<template>
  <section v-if="grid" class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Score Grid') }}</h1>
        <p class="mt-1 text-sm text-slate-500">
          {{ courseTitle(section?.course, uiStore.language) }} |
          {{ semesterLabel(section?.semester) }} | {{ uiStore.t('sectionLine', { section: section?.section_no }) }}
        </p>
      </div>
      <div class="flex flex-wrap gap-2">
        <RouterLink :to="`/teacher/course-sections/${section?.id}/grade-criteria`">
          <BaseButton variant="secondary">Grade Criteria</BaseButton>
        </RouterLink>
        <BaseButton variant="secondary" :loading="saving" :disabled="section?.grades_locked" @click="saveScores">Save Scores</BaseButton>
        <BaseButton :loading="calculating" :disabled="section?.grades_locked" @click="calculateGrades">Calculate Grades</BaseButton>
      </div>
    </div>

    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <AlertMessage
      v-if="section?.grades_locked"
      type="info"
      message="Grades are submitted and locked. Ask an admin to unlock the section before editing scores."
    />

    <div class="app-table overflow-hidden rounded-lg border border-slate-200 bg-white">
      <div class="overflow-x-auto">
        <table class="app-table__table min-w-full divide-y divide-slate-200 text-sm">
          <thead class="app-table__head bg-slate-50">
            <tr>
              <th class="sticky left-0 z-10 bg-slate-50 px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                {{ uiStore.t('Student') }}
              </th>
              <th
                v-for="component in components"
                :key="component.id"
                class="min-w-40 px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500"
              >
                {{ component.component_name }}
                <span class="block normal-case text-slate-400">
                  {{ uiStore.t('maxWeight', { max: formatNumber(component.max_score), weight: formatNumber(component.weight_percentage) }) }}
                </span>
              </th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">{{ uiStore.t('Total') }}</th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">{{ uiStore.t('Grade') }}</th>
            </tr>
          </thead>
          <tbody class="app-table__body divide-y divide-slate-100">
            <tr v-for="enrollment in paginatedEnrollments" :key="enrollment.id" class="hover:bg-blue-50/40">
              <td class="sticky left-0 z-10 whitespace-nowrap bg-white px-4 py-3">
                <p class="font-medium text-slate-900">{{ enrollment.student?.name ?? '-' }}</p>
                <p class="text-xs text-slate-500">{{ enrollment.student?.student_profile?.student_code ?? '-' }}</p>
              </td>
              <td v-for="component in components" :key="component.id" class="px-4 py-3">
                <input
                  v-model="scoreValues[scoreKey(enrollment.id, component.id)]"
                  :disabled="section?.grades_locked"
                  :max="component.max_score"
                  min="0"
                  step="0.01"
                  type="number"
                  class="h-9 w-24 rounded-md border border-slate-300 px-2 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 disabled:bg-slate-100"
                />
                <p class="mt-1 text-xs text-slate-400">
                  {{ uiStore.t('weightedValue', { value: formatNumber(existingWeightedScore(enrollment, component)) }) }}
                </p>
              </td>
              <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ formatNumber(enrollment.total_score) }}</td>
              <td class="whitespace-nowrap px-4 py-3"><GradeBadge :grade="enrollment.final_grade" /></td>
            </tr>
            <tr v-if="enrollments.length === 0">
              <td :colspan="components.length + 3" class="px-4 py-8 text-center text-slate-500">
                {{ uiStore.t('No enrolled students.') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <PaginationControls v-model:current-page="enrollmentPage" label="students" :total-items="enrollments.length" />
    </div>
  </section>
</template>
