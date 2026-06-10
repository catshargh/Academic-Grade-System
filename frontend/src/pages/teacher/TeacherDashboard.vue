<script setup>
import { computed, onMounted, ref } from 'vue'
import BaseButton from '../../components/common/BaseButton.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractCollection, formatNumber, semesterLabel } from '../../utils/formatters'

const sections = ref([])
const loading = ref(false)
const uiStore = useUiStore()

const columns = [
  { key: 'course', label: 'Course' },
  { key: 'semester', label: 'Semester' },
  { key: 'section_no', label: 'Section' },
  { key: 'status', label: 'Status' },
]

const openSections = computed(() => sections.value.filter((section) => !section.grades_locked))
const lockedSections = computed(() => sections.value.filter((section) => section.grades_locked))

async function loadSections() {
  loading.value = true
  const basicSections = extractCollection(await teacherService.sections())
  const details = await Promise.all(
    basicSections.map((section) => teacherService.section(section.id).then((payload) => payload.data)),
  )
  sections.value = details
  loading.value = false
}

function componentTotal(section) {
  return formatNumber((section.score_components ?? []).reduce((total, component) => total + Number(component.weight_percentage ?? 0), 0))
}

onMounted(loadSections)
</script>

<template>
  <section class="space-y-5">
    <div class="flex items-center justify-between gap-3">
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Teacher Dashboard') }}</h1>
      <BaseButton variant="secondary" :loading="loading" @click="loadSections">Refresh</BaseButton>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      <GpaCard label="Assigned Sections" :value="sections.length" />
      <GpaCard label="Pending Score Entry" :value="openSections.length" />
      <GpaCard label="Submitted Grades" :value="lockedSections.length" />
    </div>

    <DataTable :columns="columns" :rows="sections">
      <template #cell-course="{ row }">{{ courseTitle(row.course, uiStore.language) }}</template>
      <template #cell-semester="{ row }">{{ semesterLabel(row.semester) }}</template>
      <template #cell-status="{ row }">
        <span :class="row.grades_locked ? 'text-emerald-700' : 'text-amber-700'">
          {{ row.grades_locked ? uiStore.t('Submitted') : uiStore.t('openWeightStatus', { weight: componentTotal(row) }) }}
        </span>
      </template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <RouterLink :to="`/teacher/course-sections/${row.id}`">
            <BaseButton size="sm" variant="secondary">Open</BaseButton>
          </RouterLink>
          <RouterLink :to="`/teacher/course-sections/${row.id}/score-grid`">
            <BaseButton size="sm">Scores</BaseButton>
          </RouterLink>
        </div>
      </template>
    </DataTable>
  </section>
</template>
