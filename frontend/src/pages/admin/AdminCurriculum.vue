<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractCollection } from '../../utils/formatters'

const rows = ref([])
const courses = ref([])
const editingId = ref(null)
const alert = ref(null)
const filters = reactive({ curriculum_year: '', course_group: '' })
const uiStore = useUiStore()

const form = reactive({
  curriculum_year: '2566',
  course_id: '',
  course_group: 'CORE',
  is_required: true,
})

const groupOptions = ['GENERAL', 'CORE', 'ELECTIVE']
const booleanOptions = [
  { label: 'Required', value: true },
  { label: 'Optional', value: false },
]

const courseOptions = computed(() =>
  courses.value.map((course) => ({ label: courseTitle(course, uiStore.language), value: course.id })),
)

const columns = [
  { key: 'curriculum_year', label: 'Curriculum Year' },
  { key: 'course', label: 'Course' },
  { key: 'course_group', label: 'Group' },
  { key: 'is_required', label: 'Requirement' },
]

async function loadOptions() {
  courses.value = extractCollection(await adminService.courses.list({ per_page: 100 }))
}

async function loadRows() {
  rows.value = extractCollection(await adminService.curriculumCourses.list({ ...filters, per_page: 100 }))
}

function edit(row) {
  editingId.value = row.id
  Object.assign(form, {
    curriculum_year: row.curriculum_year,
    course_id: row.course_id,
    course_group: row.course_group,
    is_required: Boolean(row.is_required),
  })
}

function reset() {
  editingId.value = null
  Object.assign(form, { curriculum_year: '2566', course_id: '', course_group: 'CORE', is_required: true })
}

async function save() {
  if (editingId.value) {
    await adminService.curriculumCourses.update(editingId.value, form)
    alert.value = { type: 'success', message: 'Curriculum course updated.' }
  } else {
    await adminService.curriculumCourses.create(form)
    alert.value = { type: 'success', message: 'Curriculum course added.' }
  }
  reset()
  loadRows()
}

async function remove(row) {
  if (!confirm(uiStore.t('Remove this course from the curriculum?'))) return
  await adminService.curriculumCourses.remove(row.id)
  loadRows()
}

onMounted(async () => {
  await loadOptions()
  await loadRows()
})
</script>

<template>
  <section class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Curriculum') }}</h1>
      <div class="grid gap-3 sm:grid-cols-3">
        <BaseInput v-model="filters.curriculum_year" label="Curriculum Year" placeholder="All years" />
        <BaseSelect v-model="filters.course_group" label="Group" placeholder="All groups" :options="groupOptions" />
        <BaseButton class="self-end" variant="secondary" @click="loadRows">Filter</BaseButton>
      </div>
    </div>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />

    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-5" @submit.prevent="save">
      <BaseInput v-model="form.curriculum_year" label="Curriculum Year" required />
      <BaseSelect v-model="form.course_id" label="Course" :options="courseOptions" />
      <BaseSelect v-model="form.course_group" label="Group" :options="groupOptions" />
      <BaseSelect v-model="form.is_required" label="Requirement" :options="booleanOptions" />
      <div class="flex items-end gap-2">
        <BaseButton type="submit">{{ editingId ? 'Update' : 'Add Course' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" @click="reset">Cancel</BaseButton>
      </div>
    </form>

    <DataTable :columns="columns" :rows="rows">
      <template #cell-course="{ row }">{{ courseTitle(row.course, uiStore.language) }}</template>
      <template #cell-is_required="{ value }">{{ uiStore.t(value ? 'Required' : 'Optional') }}</template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="secondary" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="danger" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
