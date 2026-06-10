<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import GradeBadge from '../../components/common/GradeBadge.vue'
import GpaCard from '../../components/dashboard/GpaCard.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { studentService } from '../../services/studentService'
import { useUiStore } from '../../stores/uiStore'
import { courseTitle, extractData, formatNumber, semesterLabel } from '../../utils/formatters'

const route = useRoute()
const detail = ref(null)
const uiStore = useUiStore()

const enrollment = computed(() => detail.value?.enrollment)
const scores = computed(() => detail.value?.scores ?? [])

const columns = [
  { key: 'component_name', label: 'Component' },
  { key: 'component_type', label: 'Type' },
  { key: 'max_score', label: 'Max Score' },
  { key: 'weight_percentage', label: 'Weight' },
  { key: 'raw_score', label: 'Raw Score' },
  { key: 'weighted_score', label: 'Weighted Score' },
]

async function loadScores() {
  detail.value = extractData(await studentService.courseScores(route.params.enrollmentId))
}

onMounted(loadScores)
</script>

<template>
  <section v-if="detail" class="space-y-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <h1 class="text-2xl font-semibold text-slate-950">{{ courseTitle(enrollment?.course, uiStore.language) }}</h1>
        <p class="mt-1 text-sm text-slate-500">{{ semesterLabel(enrollment?.semester) }}</p>
      </div>
      <GradeBadge :grade="enrollment?.final_grade" />
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      <GpaCard label="Total Score" :value="formatNumber(enrollment?.total_score)" />
      <GpaCard label="Final Grade" :value="enrollment?.final_grade ?? '-'" />
      <GpaCard label="Grade Point" :value="formatNumber(enrollment?.grade_point)" />
    </div>

    <DataTable :columns="columns" :rows="scores">
      <template #cell-component_name="{ row }">{{ row.score_component?.component_name ?? '-' }}</template>
      <template #cell-component_type="{ row }">{{ uiStore.t(row.score_component?.component_type ?? '-') }}</template>
      <template #cell-max_score="{ row }">{{ formatNumber(row.score_component?.max_score) }}</template>
      <template #cell-weight_percentage="{ row }">{{ formatNumber(row.score_component?.weight_percentage) }}%</template>
      <template #cell-raw_score="{ value }">{{ formatNumber(value) }}</template>
      <template #cell-weighted_score="{ value }">{{ formatNumber(value) }}</template>
    </DataTable>
  </section>
</template>
