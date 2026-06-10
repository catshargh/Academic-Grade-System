<script setup>
import { onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { extractCollection } from '../../utils/formatters'

const rows = ref([])
const editingId = ref(null)
const alert = ref(null)
const form = reactive({ year_name: '' })
const uiStore = useUiStore()

const columns = [{ key: 'year_name', label: 'Academic Year' }]

async function loadRows() {
  rows.value = extractCollection(await adminService.academicYears.list())
}

function edit(row) {
  editingId.value = row.id
  form.year_name = row.year_name
}

function reset() {
  editingId.value = null
  form.year_name = ''
}

async function save() {
  if (editingId.value) {
    await adminService.academicYears.update(editingId.value, form)
    alert.value = { type: 'success', message: 'Academic year updated.' }
  } else {
    await adminService.academicYears.create(form)
    alert.value = { type: 'success', message: 'Academic year created.' }
  }
  reset()
  loadRows()
}

async function remove(row) {
  if (!confirm(uiStore.t('Delete this academic year?'))) return
  await adminService.academicYears.remove(row.id)
  alert.value = { type: 'success', message: 'Academic year deleted.' }
  loadRows()
}

onMounted(loadRows)
</script>

<template>
  <section class="space-y-5">
    <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Academic Years') }}</h1>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <form class="grid gap-3 rounded-lg border border-slate-200 bg-white p-4 md:grid-cols-[1fr_auto_auto]" @submit.prevent="save">
      <BaseInput v-model="form.year_name" label="Year Name" required />
      <BaseButton class="self-end" type="submit">{{ editingId ? 'Update' : 'Create' }}</BaseButton>
      <BaseButton v-if="editingId" class="self-end" variant="secondary" @click="reset">Cancel</BaseButton>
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
