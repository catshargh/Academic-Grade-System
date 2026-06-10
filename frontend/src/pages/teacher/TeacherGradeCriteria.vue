<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractCollection, extractData, formatNumber } from '../../utils/formatters'

const route = useRoute()
const section = ref(null)
const rows = ref([])
const editingId = ref(null)
const alert = ref(null)
const saving = ref(false)
const resetting = ref(false)
const uiStore = useUiStore()

const form = reactive({
  grade: '',
  min_score: '',
  max_score: '',
  grade_point: '',
  is_passed: true,
  is_gpa_counted: true,
  is_credit_earned: true,
})

const booleanOptions = [
  { label: 'Yes', value: true },
  { label: 'No', value: false },
]

const columns = [
  { key: 'grade', label: 'Grade' },
  { key: 'score_range', label: 'Score Range' },
  { key: 'grade_point', label: 'Point' },
  { key: 'is_gpa_counted', label: 'GPA Counted' },
  { key: 'is_credit_earned', label: 'Credit Earned' },
  { key: 'is_passed', label: 'Passed' },
]

async function loadPage() {
  const [sectionPayload, criteriaPayload] = await Promise.all([
    teacherService.section(route.params.id),
    teacherService.gradeCriteria(route.params.id),
  ])

  section.value = extractData(sectionPayload)
  rows.value = extractCollection(criteriaPayload)
}

async function loadCriteria() {
  rows.value = extractCollection(await teacherService.gradeCriteria(route.params.id))
}

function edit(row) {
  editingId.value = row.id
  Object.assign(form, {
    grade: row.grade,
    min_score: row.min_score ?? '',
    max_score: row.max_score ?? '',
    grade_point: row.grade_point ?? '',
    is_passed: Boolean(row.is_passed),
    is_gpa_counted: Boolean(row.is_gpa_counted),
    is_credit_earned: Boolean(row.is_credit_earned),
  })
}

function reset() {
  editingId.value = null
  Object.assign(form, {
    grade: '',
    min_score: '',
    max_score: '',
    grade_point: '',
    is_passed: true,
    is_gpa_counted: true,
    is_credit_earned: true,
  })
}

function payload() {
  return {
    grade: form.grade,
    min_score: form.min_score === '' ? null : form.min_score,
    max_score: form.max_score === '' ? null : form.max_score,
    grade_point: form.grade_point === '' ? null : form.grade_point,
    is_passed: form.is_passed,
    is_gpa_counted: form.is_gpa_counted,
    is_credit_earned: form.is_credit_earned,
  }
}

async function save() {
  saving.value = true
  try {
    if (editingId.value) {
      await teacherService.updateGradeCriterion(route.params.id, editingId.value, payload())
      alert.value = { type: 'success', message: 'Grade criterion updated.' }
    } else {
      await teacherService.createGradeCriterion(route.params.id, payload())
      alert.value = { type: 'success', message: 'Grade criterion created.' }
    }

    reset()
    await loadCriteria()
  } catch (error) {
    alert.value = { type: 'error', message: error.response?.data?.message ?? 'Unable to save grade criterion.' }
  } finally {
    saving.value = false
  }
}

async function remove(row) {
  if (!confirm(uiStore.t('Delete this grade criterion?'))) return

  try {
    await teacherService.deleteGradeCriterion(route.params.id, row.id)
    alert.value = { type: 'success', message: 'Grade criterion deleted.' }
    await loadCriteria()
  } catch (error) {
    alert.value = { type: 'error', message: error.response?.data?.message ?? 'Unable to delete grade criterion.' }
  }
}

async function resetDefaults() {
  if (!confirm(uiStore.t('Reset grade criteria to global defaults?'))) return

  resetting.value = true
  try {
    rows.value = extractCollection(await teacherService.resetGradeCriteria(route.params.id))
    alert.value = { type: 'success', message: 'Grade criteria reset.' }
    reset()
  } catch (error) {
    alert.value = { type: 'error', message: error.response?.data?.message ?? 'Unable to reset grade criteria.' }
  } finally {
    resetting.value = false
  }
}

function boolText(value) {
  return uiStore.t(value ? 'Yes' : 'No')
}

onMounted(async () => {
  await loadPage()
  reset()
})
</script>

<template>
  <section v-if="section" class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Grade Criteria') }}</h1>
        <p class="mt-1 text-sm text-slate-500">
          {{ courseTitle(section.course, uiStore.language) }} | {{ uiStore.t('sectionLine', { section: section.section_no }) }}
        </p>
      </div>
      <div class="flex flex-wrap gap-2">
        <RouterLink :to="`/teacher/course-sections/${section.id}/components`">
          <BaseButton variant="secondary">Score Components</BaseButton>
        </RouterLink>
        <RouterLink :to="`/teacher/course-sections/${section.id}/score-grid`">
          <BaseButton>Score Grid</BaseButton>
        </RouterLink>
      </div>
    </div>

    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <AlertMessage
      v-if="section.grades_locked"
      type="info"
      message="Grades are submitted and locked. Ask an admin to unlock the section before editing grade criteria."
    />

    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-4 xl:grid-cols-8" @submit.prevent="save">
      <BaseInput v-model="form.grade" label="Grade" required />
      <BaseInput v-model="form.min_score" label="Min Score" type="number" min="0" max="100" step="0.01" />
      <BaseInput v-model="form.max_score" label="Max Score" type="number" min="0" max="100" step="0.01" />
      <BaseInput v-model="form.grade_point" label="Grade Point" type="number" min="0" max="4" step="0.01" />
      <BaseSelect v-model="form.is_passed" label="Passed" :options="booleanOptions" />
      <BaseSelect v-model="form.is_gpa_counted" label="GPA Counted" :options="booleanOptions" />
      <BaseSelect v-model="form.is_credit_earned" label="Credit Earned" :options="booleanOptions" />
      <div class="flex items-end gap-2">
        <BaseButton type="submit" :loading="saving" :disabled="section.grades_locked">{{ editingId ? 'Update' : 'Create' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" :disabled="saving" @click="reset">Cancel</BaseButton>
      </div>
    </form>

    <div class="flex flex-wrap justify-end gap-2">
      <BaseButton variant="secondary" :loading="resetting" :disabled="section.grades_locked" @click="resetDefaults">Reset Defaults</BaseButton>
    </div>

    <DataTable :columns="columns" :rows="rows" :paginated="false">
      <template #cell-grade="{ value }"><GradeBadge :grade="value" /></template>
      <template #cell-score_range="{ row }">
        <span v-if="row.min_score !== null && row.max_score !== null">{{ formatNumber(row.min_score) }} - {{ formatNumber(row.max_score) }}</span>
        <span v-else>-</span>
      </template>
      <template #cell-grade_point="{ value }">{{ value === null ? '-' : formatNumber(value) }}</template>
      <template #cell-is_gpa_counted="{ value }">{{ boolText(value) }}</template>
      <template #cell-is_credit_earned="{ value }">{{ boolText(value) }}</template>
      <template #cell-is_passed="{ value }">{{ boolText(value) }}</template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="secondary" :disabled="section.grades_locked" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="danger" :disabled="section.grades_locked" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
