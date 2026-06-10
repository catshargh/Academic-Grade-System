<script setup>
import { onMounted, reactive, ref } from 'vue'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import DataTable from '../../components/tables/DataTable.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'
import { extractCollection } from '../../utils/formatters'

const users = ref([])
const filters = reactive({ role: '', status: '' })
const alert = ref(null)
const loading = ref(false)
const uiStore = useUiStore()

const columns = [
  { key: 'name', label: 'Name' },
  { key: 'email', label: 'Email' },
  { key: 'role', label: 'Role' },
  { key: 'status', label: 'Status' },
]

async function loadUsers() {
  loading.value = true
  const payload = await adminService.users(filters)
  users.value = extractCollection(payload)
  loading.value = false
}

async function approve(user) {
  await adminService.approveUser(user.id)
  alert.value = { type: 'success', message: 'User approved.' }
  loadUsers()
}

async function reject(user) {
  await adminService.rejectUser(user.id)
  alert.value = { type: 'success', message: 'User rejected.' }
  loadUsers()
}

onMounted(loadUsers)
</script>

<template>
  <section class="space-y-5">
    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Users') }}</h1>
      <div class="grid gap-3 sm:grid-cols-3">
        <BaseSelect
          v-model="filters.role"
          label="Role"
          placeholder="All roles"
          :options="['admin', 'teacher', 'student']"
          @change="loadUsers"
        />
        <BaseSelect
          v-model="filters.status"
          label="Status"
          placeholder="All statuses"
          :options="['pending', 'approved', 'rejected']"
          @change="loadUsers"
        />
        <BaseButton class="self-end" variant="secondary" :loading="loading" @click="loadUsers">Filter</BaseButton>
      </div>
    </div>
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" />
    <DataTable :columns="columns" :rows="users">
      <template #cell-role="{ value }">
        <span class="capitalize">{{ uiStore.t(value) }}</span>
      </template>
      <template #cell-status="{ value }">
        <span class="capitalize">{{ uiStore.t(value) }}</span>
      </template>
      <template #actions="{ row }">
        <div class="flex justify-end gap-2">
          <BaseButton size="sm" variant="success" :disabled="row.status === 'approved'" @click="approve(row)">Approve</BaseButton>
          <BaseButton size="sm" variant="danger" :disabled="row.status === 'rejected'" @click="reject(row)">Reject</BaseButton>
        </div>
      </template>
    </DataTable>
  </section>
</template>
