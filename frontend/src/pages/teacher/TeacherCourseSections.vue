<script setup>
import { onMounted, ref } from 'vue'
import BaseButton from '../../components/common/BaseButton.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractCollection, semesterLabel } from '../../utils/formatters'

const sections = ref([])
const loading = ref(false)
const uiStore = useUiStore()

const columns = [
  { key: 'course', label: 'Course' },
  { key: 'semester', label: 'Semester' },
  { key: 'section_no', label: 'Section' },
  { key: 'students', label: 'Students' },
  { key: 'grades_locked', label: 'Status' },
]

async function loadSections() {
  loading.value = true
  const basicSections = extractCollection(await teacherService.sections())
  sections.value = await Promise.all(
    basicSections.map((section) => teacherService.section(section.id).then((payload) => payload.data)),
  )
  loading.value = false
}

onMounted(loadSections)
</script>

<template>
  <section class="space-y-5">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('My Course Sections') }}</h1>
      <BaseButton variant="secondary" :loading="loading" @click="loadSections">Refresh</BaseButton>
    </div>

    <DataTable :columns="columns" :rows="sections">
      <template #cell-course="{ row }">{{ courseTitle(row.course, uiStore.language) }}</template>
      <template #cell-semester="{ row }">{{ semesterLabel(row.semester) }}</template>
      <template #cell-students="{ row }">{{ row.enrollments?.length ?? 0 }}</template>
      <template #cell-grades_locked="{ value }">{{ uiStore.t(value ? 'Submitted' : 'Open') }}</template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <RouterLink :to="`/teacher/course-sections/${row.id}`">
            <BaseButton size="sm" variant="secondary">Detail</BaseButton>
          </RouterLink>
          <RouterLink :to="`/teacher/course-sections/${row.id}/score-grid`">
            <BaseButton size="sm">Score Grid</BaseButton>
          </RouterLink>
        </div>
      </template>
    </DataTable>
  </section>
</template>
