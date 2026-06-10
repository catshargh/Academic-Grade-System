<script setup>
import { onMounted, ref } from 'vue'
import CreditSummaryCard from '../../components/dashboard/CreditSummaryCard.vue'
import ProgressSpinner from '../../components/common/ProgressSpinner.vue'
import Skeleton from '../../components/common/Skeleton.vue'
import { adminService } from '../../services/adminService'
import { useUiStore } from '../../stores/uiStore'

const dashboard = ref(null)
const loading = ref(true)
const uiStore = useUiStore()

onMounted(async () => {
  const payload = await adminService.dashboard()
  dashboard.value = payload.data
  loading.value = false
})
</script>

<template>
  <section class="space-y-6">
    <div>
      <h1 class="text-2xl font-semibold text-slate-950">{{ uiStore.t('Admin Dashboard') }}</h1>
    </div>
    <div v-if="loading" class="space-y-4">
      <div class="flex justify-center py-3"><ProgressSpinner /></div>
      <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <Skeleton class="h-24" />
        <Skeleton class="h-24" />
        <Skeleton class="h-24" />
        <Skeleton class="h-24" />
        <Skeleton class="h-24" />
      </div>
    </div>
    <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
      <CreditSummaryCard title="Students" :value="dashboard.total_students" />
      <CreditSummaryCard title="Teachers" :value="dashboard.total_teachers" tone="green" />
      <CreditSummaryCard title="Courses" :value="dashboard.total_courses" tone="amber" />
      <CreditSummaryCard title="Semesters" :value="dashboard.total_semesters" tone="slate" />
      <CreditSummaryCard title="Enrollments" :value="dashboard.total_enrollments" />
    </div>
  </section>
</template>
