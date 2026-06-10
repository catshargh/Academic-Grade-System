import api from './api'

export const studentService = {
  dashboard() {
    return api.get('/student/dashboard').then((response) => response.data)
  },
  semesters() {
    return api.get('/student/semesters').then((response) => response.data)
  },
  semesterTranscript(semesterId) {
    return api.get(`/student/semesters/${semesterId}/transcript`).then((response) => response.data)
  },
  courseScores(enrollmentId) {
    return api.get(`/student/courses/${enrollmentId}/scores`).then((response) => response.data)
  },
  fullTranscript() {
    return api.get('/student/transcript').then((response) => response.data)
  },
}
