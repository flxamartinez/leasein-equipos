import { request } from './request'

export const equipoService = {
  listar() {
    return request('/api/equipos')
  },

  validarCodigos(codigos) {
    return request('/api/validar-equipos', {
      method: 'POST',
      body: JSON.stringify({ codigos }),
    })
  },
}