const API_URL = (import.meta.env.VITE_API_URL ?? '').replace(/\/$/, '')

/** Error de la API */
export class ApiError extends Error {
  constructor(message, status = 0) {
    super(message)
    this.name = 'ApiError'
    this.status = status
  }
}

export async function request(path, options = {}) {
  let response
  try {
    response = await fetch(`${API_URL}${path}`, {
      ...options,
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...options.headers,
      },
    })
  } catch {
    throw new ApiError('No se pudo conectar con la API. Revisa que el backend esté levantado.')
  }

  const payload = await response.json().catch(() => ({}))
  if (!response.ok) {
    throw new ApiError(payload.message ?? `La API respondió con el error ${response.status}.`, response.status)
  }
  return payload
}