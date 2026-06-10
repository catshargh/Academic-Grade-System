export function gradeTone(grade) {
  if (grade === 'A') return 'green'
  if (['B+', 'B'].includes(grade)) return 'blue'
  if (['C+', 'C'].includes(grade)) return 'yellow'
  if (['D+', 'D'].includes(grade)) return 'orange'
  if (grade === 'F') return 'red'
  if (['W', 'I'].includes(grade)) return 'gray'
  if (grade === 'P') return 'purple'
  return 'gray'
}

export function calculateWeightTotal(components = []) {
  return components.reduce((total, component) => total + Number(component.weight_percentage ?? 0), 0)
}

export function weightedScore(rawScore, maxScore, weightPercentage) {
  if (!Number(maxScore)) return 0
  return Number(((Number(rawScore) / Number(maxScore)) * Number(weightPercentage)).toFixed(2))
}
