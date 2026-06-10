import api from './api'

const query = (params = {}) => ({ params })

const resource = (path) => ({
  list(params) {
    return api.get(path, query(params)).then((response) => response.data)
  },
  get(id) {
    return api.get(`${path}/${id}`).then((response) => response.data)
  },
  create(payload) {
    return api.post(path, payload).then((response) => response.data)
  },
  update(id, payload) {
    return api.put(`${path}/${id}`, payload).then((response) => response.data)
  },
  remove(id) {
    return api.delete(`${path}/${id}`).then((response) => response.data)
  },
})

export const adminService = {
  dashboard() {
    return api.get('/admin/dashboard').then((response) => response.data)
  },
  users(params) {
    return api.get('/admin/users', query(params)).then((response) => response.data)
  },
  approveUser(id) {
    return api.patch(`/admin/users/${id}/approve`).then((response) => response.data)
  },
  rejectUser(id) {
    return api.patch(`/admin/users/${id}/reject`).then((response) => response.data)
  },
  semesterReport(semesterId) {
    return api.get(`/admin/reports/semester/${semesterId}`).then((response) => response.data)
  },
  studentTranscript(studentId) {
    return api.get(`/admin/reports/student/${studentId}/transcript`).then((response) => response.data)
  },
  unlockGrades(sectionId) {
    return api.patch(`/admin/course-sections/${sectionId}/unlock-grades`).then((response) => response.data)
  },
  academicYears: resource('/admin/academic-years'),
  semesters: resource('/admin/semesters'),
  courses: resource('/admin/courses'),
  courseSections: resource('/admin/course-sections'),
  gradeScales: resource('/admin/grade-scales'),
  curriculumCourses: resource('/admin/curriculum-courses'),
}
