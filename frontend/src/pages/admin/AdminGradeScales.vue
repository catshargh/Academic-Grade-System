<script setup>
import { onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { extractCollection, formatNumber } from '../../utils/formatters'

const rows = ref([])
const editingId = ref(null)
const alert = ref(null)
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

async function loadRows() {
  rows.value = extractCollection(await adminService.gradeScales.list({ per_page: 100 }))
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

async function save() {
  if (editingId.value) {
    await adminService.gradeScales.update(editingId.value, form)
    alert.value = { type: 'success', message: 'Grade scale updated.' }
  } else {
    await adminService.gradeScales.create(form)
    alert.value = { type: 'success', message: 'Grade scale created.' }
  }
  reset()
  loadRows()
}

async function remove(row) {
  if (!confirm(uiStore.t('Delete this grade scale?'))) return
  await adminService.gradeScales.remove(row.id)
  loadRows()
}

function boolText(value) {
  return uiStore.t(value ? 'Yes' : 'No')
}

onMounted(loadRows)
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Grade Scales') }}</h1>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />

    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-4 xl:grid-cols-8" @submit.prevent="save">
      <BaseInput v-model="form.grade" label="Grade" required />
      <BaseInput v-model="form.min_score" label="Min Score" type="number" min="0" max="100" step="0.01" />
      <BaseInput v-model="form.max_score" label="Max Score" type="number" min="0" max="100" step="0.01" />
      <BaseInput v-model="form.grade_point" label="Grade Point" type="number" min="0" max="4" step="0.01" />
      <BaseSelect v-model="form.is_passed" label="Passed" :options="booleanOptions" />
      <BaseSelect v-model="form.is_gpa_counted" label="GPA Counted" :options="booleanOptions" />
      <BaseSelect v-model="form.is_credit_earned" label="Credit Earned" :options="booleanOptions" />
      <div class="flex items-end gap-2">
        <BaseButton type="submit">{{ editingId ? 'Update' : 'Create' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" @click="reset">Cancel</BaseButton>
      </div>
    </form>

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
          <BaseButton size="sm" variant="secondary" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="danger" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
