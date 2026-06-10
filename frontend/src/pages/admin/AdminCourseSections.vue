<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GradeBadge from '../../components/common/GradeBadge.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractCollection, semesterLabel } from '../../utils/formatters'

const rows = ref([])
const courses = ref([])
const semesters = ref([])
const teachers = ref([])
const editingId = ref(null)
const alert = ref(null)
const uiStore = useUiStore()

const form = reactive({
  course_id: '',
  semester_id: '',
  teacher_ids: [],
  section_no: '',
})

const columns = [
  { key: 'course', label: 'Course' },
  { key: 'semester', label: 'Semester' },
  { key: 'section_no', label: 'Section' },
  { key: 'teachers', label: 'Instructors' },
  { key: 'grades_locked', label: 'Grades' },
]

const courseOptions = computed(() =>
  courses.value.map((course) => ({ label: courseTitle(course, uiStore.language), value: course.id })),
)

const semesterOptions = computed(() =>
  semesters.value.map((semester) => ({ label: semesterLabel(semester), value: semester.id })),
)

const teacherOptions = computed(() =>
  teachers.value.map((teacher) => ({ label: `${teacher.name} (${teacher.email})`, value: teacher.id })),
)

async function loadOptions() {
  const [coursePayload, semesterPayload, teacherPayload] = await Promise.all([
    adminService.courses.list({ per_page: 100 }),
    adminService.semesters.list({ per_page: 100 }),
    adminService.users({ role: 'teacher', status: 'approved', per_page: 100 }),
  ])
  courses.value = extractCollection(coursePayload)
  semesters.value = extractCollection(semesterPayload)
  teachers.value = extractCollection(teacherPayload)
}

async function loadRows() {
  rows.value = extractCollection(await adminService.courseSections.list({ per_page: 100 }))
}

function edit(row) {
  editingId.value = row.id
  Object.assign(form, {
    course_id: row.course_id,
    semester_id: row.semester_id,
    teacher_ids: row.teacher_ids ?? row.teachers?.map((teacher) => teacher.id) ?? (row.teacher_id ? [row.teacher_id] : []),
    section_no: row.section_no,
  })
}

function reset() {
  editingId.value = null
  Object.assign(form, { course_id: '', semester_id: '', teacher_ids: [], section_no: '' })
}

async function save() {
  if (form.teacher_ids.length === 0) {
    alert.value = { type: 'error', message: 'Select at least one instructor.' }
    return
  }

  if (editingId.value) {
    await adminService.courseSections.update(editingId.value, form)
    alert.value = { type: 'success', message: 'Course section updated.' }
  } else {
    await adminService.courseSections.create(form)
    alert.value = { type: 'success', message: 'Course section created.' }
  }
  reset()
  loadRows()
}

async function remove(row) {
  if (!confirm(uiStore.t('Delete this course section?'))) return
  await adminService.courseSections.remove(row.id)
  loadRows()
}

async function unlock(row) {
  await adminService.unlockGrades(row.id)
  alert.value = { type: 'success', message: 'Grades unlocked for this section.' }
  loadRows()
}

function instructorNames(row) {
  const instructors = row.teachers?.length ? row.teachers : row.teacher ? [row.teacher] : []
  return instructors.map((teacher) => teacher.name).join(', ') || '-'
}

onMounted(async () => {
  await loadOptions()
  await loadRows()
})
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Course Sections') }}</h1>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />

    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-5" @submit.prevent="save">
      <BaseSelect v-model="form.course_id" label="Course" :options="courseOptions" />
      <BaseSelect v-model="form.semester_id" label="Semester" :options="semesterOptions" />
      <BaseInput v-model="form.section_no" label="Section Number" required />
      <fieldset class="md:col-span-2">
        <legend class="mb-1 block text-sm font-medium text-slate-700">{{ uiStore.t('Instructors') }}</legend>
        <div class="grid max-h-36 gap-2 overflow-y-auto rounded-md border border-slate-200 bg-white p-3">
          <label v-for="teacher in teacherOptions" :key="teacher.value" class="flex items-center gap-2 text-sm text-slate-700">
            <input
              v-model="form.teacher_ids"
              :value="teacher.value"
              type="checkbox"
              class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600"
            />
            <span>{{ teacher.label }}</span>
          </label>
        </div>
      </fieldset>
      <div class="flex items-end gap-2">
        <BaseButton type="submit">{{ editingId ? 'Update' : 'Create' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" @click="reset">Cancel</BaseButton>
      </div>
    </form>

    <DataTable :columns="columns" :rows="rows">
      <template #cell-course="{ row }">{{ courseTitle(row.course, uiStore.language) }}</template>
      <template #cell-semester="{ row }">{{ semesterLabel(row.semester) }}</template>
      <template #cell-teachers="{ row }">{{ instructorNames(row) }}</template>
      <template #cell-grades_locked="{ value }">
        <GradeBadge :grade="value ? 'Locked' : 'Open'" />
      </template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="secondary" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="ghost" :disabled="!row.grades_locked" @click="unlock(row)">Unlock</BaseButton>
          <BaseButton size="sm" variant="danger" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
