<script setup>
import { onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { extractCollection, semesterLabel } from '../../utils/formatters'

const rows = ref([])
const academicYears = ref([])
const editingId = ref(null)
const alert = ref(null)
const form = reactive({ academic_year_id: '', semester_no: 1, start_date: '', end_date: '' })
const uiStore = useUiStore()

const columns = [
  { key: 'semester', label: 'Semester' },
  { key: 'start_date', label: 'Start Date' },
  { key: 'end_date', label: 'End Date' },
]

async function loadOptions() {
  academicYears.value = extractCollection(await adminService.academicYears.list()).map((year) => ({
    label: year.year_name,
    value: year.id,
  }))
}

async function loadRows() {
  rows.value = extractCollection(await adminService.semesters.list())
}

function edit(row) {
  editingId.value = row.id
  form.academic_year_id = row.academic_year_id
  form.semester_no = row.semester_no
  form.start_date = row.start_date?.slice(0, 10)
  form.end_date = row.end_date?.slice(0, 10)
}

function reset() {
  editingId.value = null
  Object.assign(form, { academic_year_id: '', semester_no: 1, start_date: '', end_date: '' })
}

async function save() {
  if (editingId.value) {
    await adminService.semesters.update(editingId.value, form)
    alert.value = { type: 'success', message: 'Semester updated.' }
  } else {
    await adminService.semesters.create(form)
    alert.value = { type: 'success', message: 'Semester created.' }
  }
  reset()
  loadRows()
}

async function remove(row) {
  if (!confirm(uiStore.t('Delete this semester?'))) return
  await adminService.semesters.remove(row.id)
  loadRows()
}

onMounted(async () => {
  await loadOptions()
  await loadRows()
})
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Semesters') }}</h1>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-5" @submit.prevent="save">
      <BaseSelect v-model="form.academic_year_id" label="Academic Year" :options="academicYears" />
      <BaseInput v-model="form.semester_no" label="Semester No" type="number" min="1" max="3" required />
      <BaseInput v-model="form.start_date" label="Start Date" type="date" required />
      <BaseInput v-model="form.end_date" label="End Date" type="date" required />
      <div class="flex items-end gap-2">
        <BaseButton type="submit">{{ editingId ? 'Update' : 'Create' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" @click="reset">Cancel</BaseButton>
      </div>
    </form>
    <DataTable :columns="columns" :rows="rows">
      <template #cell-semester="{ row }">{{ semesterLabel(row) }}</template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="secondary" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="danger" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
