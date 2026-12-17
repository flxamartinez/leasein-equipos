// Mismos límites que ValidarEquiposRequest en el backend
export const MAX_CODIGOS = 500
export const MAX_LARGO_CODIGO = 50

/**
 * Convierte lo pegado desde Excel en una lista de códigos.
 * Acepta uno por línea y también tabulaciones, espacios, comas o punto y coma.
 * Quita vacíos y repetidos (sin importar mayúsculas), igual que la API.
 */
export function parsearCodigos(texto) {
  const vistos = new Set()
  const codigos = []

  for (const parte of texto.split(/[\s,;]+/)) {
    const codigo = parte.trim()
    const clave = codigo.toUpperCase()
    if (codigo && !vistos.has(clave)) {
      vistos.add(clave)
      codigos.push(codigo)
    }
  }

  return codigos
}

/**
 * Revisa la lista antes de llamar a la API, con las mismas reglas del backend.
 * Devuelve el mensaje de error, o '' si la lista es válida.
 */
export function errorEnCodigos(codigos) {
  if (codigos.length === 0) {
    return 'Pega al menos un código.'
  }
  if (codigos.length > MAX_CODIGOS) {
    return `Puedes validar hasta ${MAX_CODIGOS} códigos por consulta (pegaste ${codigos.length}).`
  }
  const largo = codigos.find((codigo) => codigo.length > MAX_LARGO_CODIGO)
  if (largo) {
    return `Cada código puede tener como máximo ${MAX_LARGO_CODIGO} caracteres: «${largo.slice(0, 12)}…».`
  }
  return ''
}

/**
 * Misma regla que la API: el código del equipo contiene alguno de los buscados,
 * sin distinguir mayúsculas. Así la tabla y la alerta nunca se contradicen.
 */
export function coincideConAlguno(codigoEquipo, buscados) {
  const codigo = codigoEquipo.toLowerCase()
  return buscados.some((buscado) => codigo.includes(buscado.toLowerCase()))
}

/** "2026-12-01" → "01/12/2026" (vacío si no hay fecha) */
export function formatearFecha(iso) {
  if (!iso) return ''
  const [anio, mes, dia] = iso.split('-')
  return `${dia}/${mes}/${anio}`
}