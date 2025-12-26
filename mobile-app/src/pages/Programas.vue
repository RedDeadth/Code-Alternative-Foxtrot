<template>
  <AppLayout>
    <div class="px-4 py-6">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <div>
          <h1 class="text-xl font-bold text-slate-800">Proyectos</h1>
          <p class="text-sm text-slate-500">Gestiona tus proyectos</p>
        </div>
        <button 
          @click="showModal = true"
          class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-4 py-2 rounded-xl font-medium text-sm shadow-lg"
        >
          + Nuevo
        </button>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin w-8 h-8 border-4 border-indigo-200 border-t-indigo-600 rounded-full mx-auto"></div>
      </div>

      <!-- Empty State -->
      <div v-else-if="programs.length === 0" class="text-center py-12">
        <div class="text-5xl mb-4">🎯</div>
        <p class="text-slate-600 font-medium">Sin proyectos aún</p>
        <p class="text-slate-400 text-sm mt-1">Crea tu primer proyecto</p>
      </div>

      <!-- Programs List -->
      <div v-else class="space-y-3">
        <div 
          v-for="program in programs" 
          :key="program.id"
          class="bg-white p-4 rounded-2xl border-2 border-slate-100 shadow-sm flex items-center gap-4"
        >
          <div class="w-12 h-12 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center text-xl">
            🎯
          </div>
          <div class="flex-1">
            <h3 class="font-bold text-slate-800">{{ program.name }}</h3>
            <p class="text-xs text-slate-400">ID: {{ program.id }}</p>
          </div>
        </div>
      </div>

      <!-- Create Modal -->
      <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-6 w-full max-w-md shadow-2xl">
          <h2 class="text-lg font-bold text-slate-800 mb-4">Nuevo Proyecto</h2>
          <form @submit.prevent="createProgram">
            <div class="mb-4">
              <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nombre del Proyecto</label>
              <input 
                v-model="newProgram.name"
                type="text"
                required
                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:outline-none"
                placeholder="Ej: Proyecto de Investigación..."
              />
            </div>
            <div class="flex gap-3">
              <button 
                type="button"
                @click="showModal = false"
                class="flex-1 py-3 rounded-xl font-medium text-slate-600 bg-slate-100"
              >
                Cancelar
              </button>
              <button 
                type="submit"
                :disabled="creating"
                class="flex-1 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-500 to-purple-600 disabled:opacity-50"
              >
                {{ creating ? 'Creando...' : 'Crear' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import AppLayout from '../layouts/AppLayout.vue';
import { programasService } from '../services/api';

const loading = ref(true);
const creating = ref(false);
const showModal = ref(false);
const programs = ref([]);
const newProgram = reactive({ name: '' });

onMounted(async () => {
  await loadPrograms();
});

async function loadPrograms() {
  try {
    const data = await programasService.getAll();
    programs.value = data.programs || data;
  } catch (error) {
    console.error('Error loading programs:', error);
  } finally {
    loading.value = false;
  }
}

async function createProgram() {
  creating.value = true;
  try {
    await programasService.create(newProgram);
    showModal.value = false;
    newProgram.name = '';
    await loadPrograms();
  } catch (error) {
    console.error('Error creating program:', error);
    alert('Error al crear el proyecto');
  } finally {
    creating.value = false;
  }
}
</script>
