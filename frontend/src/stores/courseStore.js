import { defineStore } from 'pinia'
import { api } from '../services/api'

export const useCourseStore = defineStore('courses', {
  state: () => ({
    courses: [],
    lessons: [],
    selectedCourse: null,
    loading: false,
  }),
  actions: {
    async fetchCourses(params = {}) {
      this.loading = true
      try {
        const { data } = await api.get('/courses', { params })
        this.courses = data.data ?? []
      } finally {
        this.loading = false
      }
    },
    async fetchLessons(courseId) {
      this.loading = true
      try {
        const { data } = await api.get(`/courses/${courseId}/lessons`)
        this.selectedCourse = data.course
        this.lessons = data.lessons
      } finally {
        this.loading = false
      }
    },
    async completeLesson(lessonId) {
      await api.post(`/lessons/${lessonId}/complete`, { last_watched_second: 0 })
    },
  },
})
