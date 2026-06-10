<script setup>
defineProps({
  size: {
    type: String,
    default: 'md',
  },
  label: {
    type: String,
    default: 'Loading',
  },
})

const sizeClass = {
  sm: 'h-4 w-4 border-2',
  md: 'h-6 w-6 border-2',
  lg: 'h-10 w-10 border-[3px]',
}
</script>

<template>
  <span
    role="status"
    :aria-label="label"
    :class="[
      'inline-block animate-spin rounded-full border-current border-r-transparent',
      sizeClass[size] ?? sizeClass.md,
    ]"
  />
</template>
