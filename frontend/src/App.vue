<script setup>
import { computed, onMounted, ref } from 'vue'
import CodigosPanel from './components/CodigosPanel.vue'
import EquiposPanel from './components/EquiposPanel.vue'
import ValidacionPanel from './components/ValidacionPanel.vue'
import { equipoService } from './services/equipoService'
import { coincideConAlguno, formatearFecha } from './utils/codigos'

// GET /api/equipos
const equipos = ref([])
const cargando = ref(true)
const despertando = ref(false)
const errorCarga = ref('')
const msCarga = ref(null)

// POST /api/validar-equipos
const codigosPegados = ref([])
const resultado = ref(null)
const validando = ref(false)
const errorValidacion = ref('')
const msValidacion = ref(null)

// La tabla recibe solo los equipos que contienen alguno de los códigos pegados (si hay)
const equiposVisibles = computed(() =>
  codigosPegados.value.length === 0
    ? equipos.value
    : equipos.value.filter((equipo) => coincideConAlguno(equipo.codigo, codigosPegados.value)),
)

async function cargarEquipos() {
  cargando.value = true
  errorCarga.value = ''
  // En Render gratis la API se duerme sin visitas: si tarda, avisamos que está despertando
  const aviso = setTimeout(() => (despertando.value = true), 3000)
  const inicio = performance.now()
  try {
    const data = await equipoService.listar()
    equipos.value = data.map((equipo) => ({ ...equipo, fechaTexto: formatearFecha(equipo.fecha_entrega) }))
    msCarga.value = Math.round(performance.now() - inicio)
  } catch (error) {
    errorCarga.value = error.message
  } finally {
    clearTimeout(aviso)
    despertando.value = false
    cargando.value = false
  }
}

async function filtrarPorCodigos(codigos) {
  codigosPegados.value = codigos
  resultado.value = null
  errorValidacion.value = ''
  validando.value = true
  const inicio = performance.now()
  try {
    resultado.value = await equipoService.validarCodigos(codigos)
  } catch (error) {
    errorValidacion.value = error.message
  } finally {
    msValidacion.value = Math.round(performance.now() - inicio)
    validando.value = false
  }
}

function limpiarCodigos() {
  codigosPegados.value = []
  resultado.value = null
  errorValidacion.value = ''
  msValidacion.value = null
}

onMounted(cargarEquipos)
</script>

<template>
  <div class="app">
    <header class="topbar">
      <h1>Validador de equipos</h1>
      <span class="db">— base de datos: leasein</span>
    </header>

    <div class="layout">
      <div class="sidebar">
        <CodigosPanel
          :validando="validando"
          :filtro-activo="codigosPegados.length > 0"
          @filtrar="filtrarPorCodigos"
          @limpiar="limpiarCodigos"
        />
        <ValidacionPanel
          :resultado="resultado"
          :validando="validando"
          :error="errorValidacion"
          :ms="msValidacion"
        />
      </div>

      <EquiposPanel
        :equipos="equiposVisibles"
        :total="equipos.length"
        :cargando="cargando"
        :despertando="despertando"
        :error="errorCarga"
        :ms="msCarga"
        :codigos-pegados="codigosPegados.length"
        @reintentar="cargarEquipos"
      />
    </div>
  </div>
</template>