<template>
  <section>
    <RouterLink to="/">← Voltar</RouterLink>

    <h1>{{ store.selectedCourse?.title }}</h1>
    <p>{{ store.selectedCourse?.description }}</p>

    <h2>Aulas</h2>
    <ul>
      <li v-for="lesson in store.lessons" :key="lesson.id">
        <h3>{{ lesson.position }}. {{ lesson.title }}</h3>
        <p>{{ lesson.description }}</p>
        <a :href="lesson.video_url" target="_blank" rel="noreferrer">Assistir vídeo</a>

        <ul>
          <li v-for="material in lesson.materials" :key="material.id">
            <a :href="material.file_url" target="_blank" rel="noreferrer">
              {{ material.material_type.toUpperCase() }}: {{ material.title }}
            </a>
          </li>
        </ul>

        <button @click="complete(lesson.id)">Marcar como concluída</button>
      </li>
    </ul>
  </section>
</template>

<script setup>
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useCourseStore } from '../stores/courseStore'

const route = useRoute()
const store = useCourseStore()

async function complete(lessonId) {
  await store.completeLesson(lessonId)
  window.alert('Aula concluída com sucesso!')
}

onMounted(() => {
  store.fetchLessons(route.params.id)
})
</script>
