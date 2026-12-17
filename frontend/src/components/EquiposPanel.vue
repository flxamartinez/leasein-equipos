<script setup>
import { computed, ref } from 'vue'
import { FilterMatchMode, FilterService } from '@primevue/core/api'
import Column from 'primevue/column'
import DataTable from 'primevue/datatable'

const props = defineProps({
  equipos: { type: Array, required: true }, // ya filtrados por los códigos pegados
  total: { type: Number, default: 0 },
  cargando: { type: Boolean, default: false },
  despertando: { type: Boolean, default: false },
  error: { type: String, default: '' },
  ms: { type: Number, default: null },
  codigosPegados: { type: Number, default: 0 },
})
defineEmits(['reintentar'])

const columnas = [
  { campo: 'codigo', titulo: 'Código' },
  { campo: 'cliente', titulo: 'Cliente' },
  { campo: 'tipo', titulo: 'Tipo' },
  { campo: 'estado', titulo: 'Estado' },
  // La fecha se muestra y se filtra como dd/mm/aaaa, pero se ordena por el valor ISO
  { campo: 'fechaTexto', titulo: 'Fecha de Entrega', orden: 'fecha_entrega' },
]

// Un filtro por columna. CONTAINS = el texto aparece en cualquier parte (sin importar mayúsculas ni tildes)
function filtrosVacios() {
  return Object.fromEntries(
    columnas.map(({ campo }) => [campo, { value: null, matchMode: FilterMatchMode.CONTAINS }]),
  )
}

const filtros = ref(filtrosVacios())

const hayFiltros = computed(() => Object.values(filtros.value).some((filtro) => filtro.value))

// Filas que quedan con los filtros de columna (misma función que usa el DataTable por dentro)
const filas = computed(
  () =>
    props.equipos.filter((equipo) =>
      columnas.every(({ campo }) => FilterService.filters.contains(equipo[campo], filtros.value[campo].value)),
    ).length,
)

const textoVacio = computed(() => {
  if (props.cargando) return 'Cargando equipos…'
  if (props.total === 0) return 'Sin datos.'
  return 'Sin filas para estos filtros.'
})

const claseEstado = {
  Disponible: 'disponible',
  Alquilado: 'alquilado',
  Reservado: 'reservado',
  'En mantenimiento': 'mantenimiento',
}

function limpiarFiltros() {
  filtros.value = filtrosVacios()
}
</script>

<template>
  <section class="panel equipos">
    <h2>Equipos</h2>
    <div class="toolbar">
      <button class="btn secondary" :disabled="!hayFiltros" @click="limpiarFiltros">Limpiar filtros</button>
      <span class="lbl">Cada columna busca por subcadena: «EQ» encuentra EQ001 y EQ-A12.</span>
    </div>

    <p v-if="despertando" class="aviso">
      La API se está despertando (servidor gratuito). La primera carga puede tardar hasta un minuto.
    </p>
    <div v-if="error" class="error">
      {{ error }}
      <button class="btn secondary" @click="$emit('reintentar')">Reintentar</button>
    </div>

    <div class="panel-body flush">
      <DataTable
        v-model:filters="filtros"
        :value="equipos"
        :loading="cargando"
        filter-display="row"
        data-key="id"
        sort-field="codigo"
        :sort-order="1"
        removable-sort
        row-hover
        show-gridlines
        scrollable
        scroll-height="flex"
        class="tabla-equipos"
      >
        <template #empty>
          <span class="muted">{{ textoVacio }}</span>
        </template>

        <Column header-class="rownum" body-class="rownum" filter-header-class="rownum">
          <template #body="{ index }">{{ index + 1 }}</template>
        </Column>

        <Column
          v-for="col in columnas"
          :key="col.campo"
          :field="col.campo"
          :header="col.titulo"
          :sort-field="col.orden ?? col.campo"
          sortable
          :show-filter-menu="false"
        >
          <template #filter="{ filterModel, filterCallback }">
            <input
              v-model="filterModel.value"
              class="filtro"
              type="text"
              placeholder="contiene…"
              :aria-label="`Filtrar por ${col.titulo}`"
              @input="filterCallback()"
            />
          </template>
          <template #body="{ data }">
            <span v-if="!data[col.campo]" class="nulo">NULL</span>
            <span v-else-if="col.campo === 'estado'" class="estado" :class="claseEstado[data.estado]">
              {{ data.estado }}
            </span>
            <template v-else>{{ data[col.campo] }}</template>
          </template>
        </Column>
      </DataTable>
    </div>

    <div class="status">
      <template v-if="cargando">Cargando equipos…</template>
      <template v-else>
        {{ filas === total ? `${total} filas` : `${filas} de ${total} filas` }}
        <template v-if="codigosPegados > 0">
          · filtrado por {{ codigosPegados }} {{ codigosPegados === 1 ? 'código pegado' : 'códigos pegados' }}
        </template>
        <template v-if="ms !== null"> · GET /api/equipos · {{ ms }} ms</template>
      </template>
    </div>
  </section>
</template>