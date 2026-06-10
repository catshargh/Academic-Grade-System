<script setup>
import { onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { extractCollection } from '../../utils/formatters'

const rows = ref([])
const editingId = ref(null)
const alert = ref(null)
const uiStore = useUiStore()
const form = reactive({
  course_code: '',
  course_name_th: '',
  course_name_en: '',
  credits: 1,
  lecture_hours: 0,
  practice_hours: 0,
  self_study_hours: 0,
  evaluation_type: 'LETTER_GRADE',
})

const columns = [
  { key: 'course_code', label: 'Code' },
  { key: 'course_name_th', label: 'Thai Name' },
  { key: 'course_name_en', label: 'English Name' },
  { key: 'credits', label: 'Credits' },
  { key: 'lecture_hours', label: 'Lecture' },
  { key: 'practice_hours', label: 'Practice' },
  { key: 'self_study_hours', label: 'Self Study' },
  { key: 'evaluation_type', label: 'Evaluation' },
]

async function loadRows() {
  rows.value = extractCollection(await adminService.courses.list({ per_page: 100 }))
}

function edit(row) {
  editingId.value = row.id
  Object.assign(form, row)
}

function reset() {
  editingId.value = null
  Object.assign(form, {
    course_code: '',
    course_name_th: '',
    course_name_en: '',
    credits: 1,
    lecture_hours: 0,
    practice_hours: 0,
    self_study_hours: 0,
    evaluation_type: 'LETTER_GRADE',
  })
}

async function save() {
  if (editingId.value) {
    await adminService.courses.update(editingId.value, form)
    alert.value = { type: 'success', message: 'Course updated.' }
  } else {
    await adminService.courses.create(form)
    alert.value = { type: 'success', message: 'Course created.' }
  }
  reset()
  loadRows()
}

async function remove(row) {
  if (!confirm(uiStore.t('Delete this course?'))) return
  await adminService.courses.remove(row.id)
  loadRows()
}

onMounted(loadRows)
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Courses') }}</h1>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-4 xl:grid-cols-8" @submit.prevent="save">
      <BaseInput v-model="form.course_code" label="Code" required />
      <BaseInput v-model="form.course_name_th" label="Thai Name" required />
      <BaseInput v-model="form.course_name_en" label="English Name" />
      <BaseInput v-model="form.credits" label="Credits" type="number" min="1" required />
      <BaseInput v-model="form.lecture_hours" label="Lecture" type="number" min="0" required />
      <BaseInput v-model="form.practice_hours" label="Practice" type="number" min="0" required />
      <BaseInput v-model="form.self_study_hours" label="Self Study" type="number" min="0" required />
      <BaseSelect v-model="form.evaluation_type" label="Evaluation" :options="['LETTER_GRADE', 'PASS_FAIL']" />
      <div class="flex gap-2 md:col-span-4 xl:col-span-8">
        <BaseButton type="submit">{{ editingId ? 'Update Course' : 'Create Course' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" @click="reset">Cancel</BaseButton>
      </div>
    </form>
    <DataTable :columns="columns" :rows="rows">
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="secondary" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="danger" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
