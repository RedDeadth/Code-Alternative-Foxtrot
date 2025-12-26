<template>
  <AppLayout>
    <div class="px-4 py-6">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <div>
          <h1 class="text-xl font-bold text-slate-800">Mis Protocolos</h1>
          <p class="text-sm text-slate-500">Evaluaciones realizadas</p>
        </div>
        <router-link 
          to="/protocolos/nuevo"
          class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-4 py-2 rounded-xl font-medium text-sm shadow-lg"
        >
          + Nuevo
        </router-link>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin w-8 h-8 border-4 border-indigo-200 border-t-indigo-600 rounded-full mx-auto"></div>
        <p class="text-slate-500 mt-4">Cargando...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="evaluations.length === 0" class="text-center py-12">
        <div class="text-5xl mb-4">📋</div>
        <p class="text-slate-600 font-medium">Sin evaluaciones aún</p>
        <p class="text-slate-400 text-sm mt-1">Crea tu primera evaluación</p>
      </div>

      <!-- Evaluations List -->
      <div v-else class="space-y-4">
        <div 
          v-for="item in evaluations" 
          :key="item.id"
          class="bg-white p-5 rounded-2xl border-2 border-slate-100 shadow-sm"
        >
          <div class="flex items-start justify-between mb-4">
            <div>
              <h3 class="font-bold text-slate-800">{{ item.project_name }}</h3>
              <p class="text-xs text-slate-400">Por: {{ item.user_name }}</p>
            </div>
            <div class="text-right">
              <div class="text-2xl font-black text-indigo-600">{{ item.general }}</div>
              <div class="text-xs text-slate-400">Promedio</div>
            </div>
          </div>

          <!-- Dimensions Grid -->
          <div class="grid grid-cols-6 gap-2">
            <div v-for="(value, index) in getDimensions(item)" :key="index" class="text-center">
              <div class="text-xs text-slate-400 mb-1">D{{ index + 1 }}</div>
              <div 
                class="text-sm font-bold py-1 px-2 rounded-lg"
                :class="getDimensionColor(value)"
              >
                {{ value || '-' }}
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex gap-2 mt-4 pt-4 border-t border-slate-100">
            <button 
              @click="downloadPdf(item.id)"
              class="flex-1 text-center py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-xl"
            >
              📄 Descargar PDF
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '../layouts/AppLayout.vue';
import { protocolosService, reportesService } from '../services/api';

const loading = ref(true);
const evaluations = ref([]);

onMounted(async () => {
  try {
    const data = await protocolosService.getEvaluations();
    evaluations.value = data.evaluations || data;
  } catch (error) {
    console.error('Error loading evaluations:', error);
  } finally {
    loading.value = false;
  }
});

function getDimensions(item) {
  return [item.d1, item.d2, item.d3, item.d4, item.d5, item.d6];
}

function getDimensionColor(value) {
  if (!value) return 'bg-slate-100 text-slate-400';
  if (value >= 5) return 'bg-green-100 text-green-700';
  if (value >= 3) return 'bg-amber-100 text-amber-700';
  return 'bg-red-100 text-red-700';
}

async function downloadPdf(id) {
  try {
    const blob = await reportesService.downloadIndividual(id);
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `reporte_evaluacion_${id}.pdf`;
    a.click();
    window.URL.revokeObjectURL(url);
  } catch (error) {
    console.error('Error downloading PDF:', error);
    alert('Error al descargar el PDF');
  }
}
</script>
