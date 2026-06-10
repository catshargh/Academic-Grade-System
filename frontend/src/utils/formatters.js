export function extractCollection(payload) {
  if (Array.isArray(payload?.data)) return payload.data
  if (Array.isArray(payload?.data?.data)) return payload.data.data
  if (Array.isArray(payload)) return payload
  return []
}

export function extractData(payload) {
  return payload?.data ?? payload
}

export function formatNumber(value, digits = 2) {
  if (value === null || value === undefined || value === '') return '-'
  return Number(value).toFixed(digits)
}

export function formatCredits(value) {
  if (value === null || value === undefined || value === '') return '0'
  return String(Number(value))
}

export function semesterLabel(semester) {
  if (!semester) return '-'
  const year = semester.academic_year?.year_name ?? semester.academicYear?.year_name ?? semester.academic_year ?? '-'
  return `${semester.semester_no}/${year}`
}

export function courseTitle(course, language = 'en') {
  if (!course) return '-'
  const localizedName = language === 'th'
    ? course.course_name_th ?? course.course_name_en
    : course.course_name_en ?? course.course_name_th
  return `${course.course_code} ${localizedName}`
}
