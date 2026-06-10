<script setup>
import PageLoadingState from './components/common/PageLoadingState.vue'
import { useUiStore } from './stores/uiStore'

const uiStore = useUiStore()
</script>

<template>
  <div :aria-busy="uiStore.loading ? 'true' : 'false'" :inert="uiStore.loading ? '' : null">
    <RouterView />
  </div>
  <PageLoadingState v-if="uiStore.loading" />
</template>
