import api from './api'

export const teacherService = {
  sections() {
    return api.get('/teacher/course-sections').then((response) => response.data)
  },
  section(id) {
    return api.get(`/teacher/course-sections/${id}`).then((response) => response.data)
  },
  gradeCriteria(sectionId) {
    return api.get(`/teacher/course-sections/${sectionId}/grade-criteria`).then((response) => response.data)
  },
  createGradeCriterion(sectionId, payload) {
    return api.post(`/teacher/course-sections/${sectionId}/grade-criteria`, payload).then((response) => response.data)
  },
  updateGradeCriterion(sectionId, criterionId, payload) {
    return api.put(`/teacher/course-sections/${sectionId}/grade-criteria/${criterionId}`, payload).then((response) => response.data)
  },
  deleteGradeCriterion(sectionId, criterionId) {
    return api.delete(`/teacher/course-sections/${sectionId}/grade-criteria/${criterionId}`).then((response) => response.data)
  },
  resetGradeCriteria(sectionId) {
    return api.post(`/teacher/course-sections/${sectionId}/grade-criteria/reset-defaults`).then((response) => response.data)
  },
  createComponent(sectionId, payload) {
    return api.post(`/teacher/course-sections/${sectionId}/score-components`, payload).then((response) => response.data)
  },
  updateComponent(componentId, payload) {
    return api.put(`/teacher/score-components/${componentId}`, payload).then((response) => response.data)
  },
  deleteComponent(componentId) {
    return api.delete(`/teacher/score-components/${componentId}`).then((response) => response.data)
  },
  scoreGrid(sectionId) {
    return api.get(`/teacher/course-sections/${sectionId}/score-grid`).then((response) => response.data)
  },
  saveScores(sectionId, scores) {
    return api.post(`/teacher/course-sections/${sectionId}/scores`, { scores }).then((response) => response.data)
  },
  calculateGrades(sectionId) {
    return api.post(`/teacher/course-sections/${sectionId}/calculate-grades`).then((response) => response.data)
  },
  submitGrades(sectionId) {
    return api.post(`/teacher/course-sections/${sectionId}/submit-grades`).then((response) => response.data)
  },
}
