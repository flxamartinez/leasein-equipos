<script setup>
import { computed, ref } from 'vue'
import { errorEnCodigos, parsearCodigos } from '../utils/codigos'

defineProps({
  validando: { type: Boolean, default: false },
  filtroActivo: { type: Boolean, default: false },
})
const emit = defineEmits(['filtrar', 'limpiar'])

const texto = ref('')
const error = ref('')
const codigos = computed(() => parsearCodigos(texto.value))

function filtrar() {
  error.value = errorEnCodigos(codigos.value)
  if (!error.value) {
    emit('filtrar', codigos.value)
  }
}

function limpiar() {
  texto.value = ''
  error.value = ''
  emit('limpiar')
}
</script>

<template>
  <section class="panel codigos">
    <h2>Códigos pegados</h2>
    <div class="toolbar">
      <button class="btn" :disabled="validando" @click="filtrar">▶ Filtrar por códigos pegados</button>
      <button class="btn secondary" :disabled="validando || (!texto && !filtroActivo)" @click="limpiar">
        Limpiar
      </button>
    </div>
    <div class="panel-body flush">
      <textarea
        v-model="texto"
        spellcheck="false"
        aria-label="Códigos de equipo, uno por línea"
        placeholder="EQ001&#10;EQ-A12&#10;LAP-0003"
        @input="error = ''"
        @keydown.ctrl.enter="filtrar"
        @keydown.meta.enter="filtrar"
      />
    </div>
    <div class="status">
      <span v-if="error" class="texto-error">{{ error }}</span>
      <template v-else>
        {{ codigos.length }} {{ codigos.length === 1 ? 'código' : 'códigos' }} · uno por línea · Ctrl+Enter filtra
      </template>
    </div>
  </section>
</template>