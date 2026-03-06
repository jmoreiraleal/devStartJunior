<template>
  <section>
    <h1>Cursos Online</h1>
    <p>Escolha um curso por categoria e nível de dificuldade.</p>

    <div v-if="store.loading">Carregando cursos...</div>

    <div v-else class="grid">
      <RouterLink
        v-for="course in store.courses"
        :key="course.id"
        :to="`/courses/${course.id}`"
      >
        <CourseCard :course="course" />
      </RouterLink>
    </div>
  </section>
</template>

<script setup>
import { onMounted } from 'vue'
import { useCourseStore } from '../stores/courseStore'
import CourseCard from '../components/CourseCard.vue'

const store = useCourseStore()

onMounted(() => {
  store.fetchCourses()
})
</script>
