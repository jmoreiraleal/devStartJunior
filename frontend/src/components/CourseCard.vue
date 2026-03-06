<template>
  <article class="course-card">
    <h3>{{ course.title }}</h3>
    <p>{{ course.description }}</p>
    <small>Categoria: {{ course.category?.name }} • Nível: {{ course.difficulty_level }}</small>
  </article>
</template>

<script setup>
defineProps({
  course: {
    type: Object,
    required: true,
  },
})
</script>
