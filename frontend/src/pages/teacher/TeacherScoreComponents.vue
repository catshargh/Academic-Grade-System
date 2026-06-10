<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { teacherService } from '../../services/teacherService'
import { useUiStore } from '../../stores/uiStore'
import { calculateWeightTotal } from '../../utils/gradeUtils'
import { courseTitle, extractData, formatNumber } from '../../utils/formatters'

const route = useRoute()
const section = ref(null)
const editingId = ref(null)
const alert = ref(null)
const uiStore = useUiStore()

const form = reactive({
  component_name: '',
  component_type: 'ASSIGNMENT',
  max_score: '',
  weight_percentage: '',
  sort_order: 1,
})

const columns = [
  { key: 'sort_order', label: 'Order' },
  { key: 'component_name', label: 'Component' },
  { key: 'component_type', label: 'Type' },
  { key: 'max_score', label: 'Max' },
  { key: 'weight_percentage', label: 'Weight' },
]

const components = computed(() => section.value?.score_components ?? [])
const totalWeight = computed(() => calculateWeightTotal(components.value))
const progressWidth = computed(() => `${Math.min(totalWeight.value, 100)}%`)
const weightWarning = computed(() => {
  if (totalWeight.value === 100) return ''
  if (totalWeight.value > 100) return uiStore.t('Total weight is above 100%. Reduce component weights before calculating grades.')
  return uiStore.t('Total weight must equal 100% before grades can be calculated.')
})

async function loadSection() {
  section.value = extractData(await teacherService.section(route.params.id))
}

function edit(component) {
  editingId.value = component.id
  Object.assign(form, {
    component_name: component.component_name,
    component_type: component.component_type,
    max_score: component.max_score,
    weight_percentage: component.weight_percentage,
    sort_order: component.sort_order,
  })
}

function reset() {
  editingId.value = null
  Object.assign(form, {
    component_name: '',
    component_type: 'ASSIGNMENT',
    max_score: '',
    weight_percentage: '',
    sort_order: components.value.length + 1,
  })
}

function wouldExceedWeight() {
  const editedWeight = components.value.find((component) => component.id === editingId.value)?.weight_percentage ?? 0
  const nextTotal = totalWeight.value - Number(editedWeight) + Number(form.weight_percentage || 0)
  return nextTotal > 100
}

async function save() {
  if (wouldExceedWeight()) {
    alert.value = { type: 'error', message: 'Component weights cannot exceed 100%.' }
    return
  }

  if (editingId.value) {
    await teacherService.updateComponent(editingId.value, form)
    alert.value = { type: 'success', message: 'Score component updated.' }
  } else {
    await teacherService.createComponent(route.params.id, form)
    alert.value = { type: 'success', message: 'Score component created.' }
  }
  await loadSection()
  reset()
}

async function remove(component) {
  if (!confirm(uiStore.t('Delete this score component?'))) return
  await teacherService.deleteComponent(component.id)
  await loadSection()
}

onMounted(async () => {
  await loadSection()
  reset()
})
</script>

<template>
  <section v-if="section" class="space-y-5">
    <div>
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Score Components') }}</h1>
      <p class="mt-1 text-sm text-slate-500">
        {{ courseTitle(section.course, uiStore.language) }} | {{ uiStore.t('sectionLine', { section: section.section_no }) }}
      </p>
    </div>

    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />

    <div class="rounded-lg border border-slate-200 bg-white p-4">
      <div class="flex items-center justify-between text-sm">
        <span class="font-medium text-slate-700">{{ uiStore.t('Total weight') }}</span>
        <span :class="totalWeight === 100 ? 'text-emerald-700' : 'text-amber-700'">{{ formatNumber(totalWeight) }}%</span>
      </div>
      <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
        <div
          class="h-full rounded-full bg-blue-700 transition-all"
          :class="{ 'bg-emerald-600': totalWeight === 100, 'bg-red-600': totalWeight > 100 }"
          :style="{ width: progressWidth }"
        />
      </div>
      <p v-if="weightWarning" class="mt-2 text-sm text-amber-700">{{ weightWarning }}</p>
    </div>

    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-6" @submit.prevent="save">
      <BaseInput v-model="form.component_name" label="Component Name" required class="md:col-span-2" />
      <BaseSelect v-model="form.component_type" label="Type" :options="['QUIZ', 'ASSIGNMENT', 'MIDTERM', 'FINAL', 'ATTENDANCE', 'OTHER']" />
      <BaseInput v-model="form.max_score" label="Max Score" type="number" min="0.01" step="0.01" required />
      <BaseInput v-model="form.weight_percentage" label="Weight %" type="number" min="0" max="100" step="0.01" required />
      <BaseInput v-model="form.sort_order" label="Order" type="number" min="1" required />
      <div class="flex gap-2 md:col-span-6">
        <BaseButton type="submit" :disabled="section.grades_locked">{{ editingId ? 'Update Component' : 'Create Component' }}</BaseButton>
        <BaseButton v-if="editingId" variant="secondary" @click="reset">Cancel</BaseButton>
      </div>
    </form>

    <DataTable :columns="columns" :rows="components">
      <template #cell-max_score="{ value }">{{ formatNumber(value) }}</template>
      <template #cell-weight_percentage="{ value }">{{ formatNumber(value) }}%</template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="secondary" :disabled="section.grades_locked" @click="edit(row)">Edit</BaseButton>
          <BaseButton size="sm" variant="danger" :disabled="section.grades_locked" @click="remove(row)">Delete</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
