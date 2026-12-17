<script setup>
import { computed, ref } from 'vue'

const props = defineProps({
  resultado: { type: Object, default: null }, // respuesta de la API: { encontrados, no_encontrados }
  validando: { type: Boolean, default: false },
  error: { type: String, default: '' },
  ms: { type: Number, default: null },
})

const copiado = ref(false)

const total = computed(() =>
  props.resultado ? props.resultado.encontrados.length + props.resultado.no_encontrados.length : 0,
)

async function copiarNoEncontrados() {
  try {
    await navigator.clipboard.writeText(props.resultado.no_encontrados.join('\n'))
    copiado.value = true
    setTimeout(() => (copiado.value = false), 2000)
  } catch {
    // Si el navegador no deja usar el portapapeles, los códigos igual se pueden seleccionar a mano
  }
}
</script>

<template>
  <section class="panel validacion">
    <h2>Validación</h2>
    <div class="panel-body">
      <p v-if="validando" class="muted">Consultando la API…</p>

      <div v-else-if="error" class="error">{{ error }}</div>

      <template v-else-if="resultado">
        <div v-if="resultado.no_encontrados.length > 0" class="alerta" role="alert">
          <p class="alerta-titulo">⚠ Códigos no encontrados ({{ resultado.no_encontrados.length }} de {{ total }})</p>
          <ul class="chips">
            <li v-for="codigo in resultado.no_encontrados" :key="codigo">{{ codigo }}</li>
          </ul>
          <button type="button" class="link" @click="copiarNoEncontrados">
            {{ copiado ? 'Copiados al portapapeles' : 'Copiar los no encontrados' }}
          </button>
        </div>

        <template v-if="resultado.encontrados.length > 0">
          <p class="ok">✓ Códigos encontrados ({{ resultado.encontrados.length }} de {{ total }})</p>
          <p class="encontrados">{{ resultado.encontrados.join(' · ') }}</p>
        </template>
      </template>

      <p v-else class="muted">
        Pega códigos y pulsa «Filtrar por códigos pegados». Los que no existan en la base de datos aparecen aquí.
      </p>
    </div>
    <div v-if="ms !== null" class="status">POST /api/validar-equipos · {{ ms }} ms</div>
  </section>
</template>