<template>
  <AppLayout>
    <div class="px-4 py-6">
      <!-- Header -->
      <div class="flex items-center gap-3 mb-6">
        <router-link to="/protocolos" class="text-slate-400 hover:text-slate-600">
          ← Volver
        </router-link>
      </div>

      <div class="text-center mb-6">
        <div class="inline-block bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-lg mb-3">
          Evaluación de Impacto Social
        </div>
        <h1 class="text-2xl font-bold text-slate-800">Protocolo de Evaluación</h1>
        <p class="text-slate-500 text-sm mt-1">Escala del 1 al 7</p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin w-8 h-8 border-4 border-indigo-200 border-t-indigo-600 rounded-full mx-auto"></div>
      </div>

      <template v-else>
        <!-- Project Selector -->
        <div class="bg-white p-5 rounded-2xl border-2 border-slate-100 shadow-sm mb-6">
          <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">
            Selecciona tu proyecto
          </label>
          <select 
            v-model="selectedProgram"
            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:outline-none text-slate-700 font-medium"
          >
            <option value="">🎯 Seleccionar proyecto...</option>
            <option v-for="p in programs" :key="p.id" :value="p.id">{{ p.name }}</option>
          </select>
        </div>

        <!-- Questions by Section -->
        <div v-if="selectedProgram">
          <!-- Section Tabs -->
          <div class="flex overflow-x-auto gap-2 mb-6 pb-2 hide-scrollbar">
            <button
              v-for="(section, index) in sections"
              :key="section.id"
              @click="currentSection = index"
              class="flex-shrink-0 px-4 py-2 rounded-xl text-sm font-bold transition-all"
              :class="currentSection === index 
                ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg' 
                : 'bg-slate-100 text-slate-600'"
            >
              D{{ index + 1 }}
            </button>
          </div>

          <!-- Section Header -->
          <div class="bg-gradient-to-br from-slate-800 to-slate-900 text-white p-5 rounded-2xl mb-6">
            <div class="text-xs font-bold text-white/50 uppercase tracking-widest mb-1">
              Dimensión {{ currentSection + 1 }} de {{ sections.length }}
            </div>
            <h2 class="text-lg font-bold">{{ sections[currentSection]?.name }}</h2>
          </div>

          <!-- Questions -->
          <div class="space-y-4 mb-8">
            <div 
              v-for="q in currentQuestions"
              :key="q.id"
              class="bg-white p-5 rounded-2xl border-2 shadow-sm transition-all"
              :class="form.answers[q.id] ? 'border-green-300 bg-green-50/30' : 'border-slate-100'"
            >
              <div class="flex gap-3 mb-4">
                <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center font-bold text-slate-600">
                  {{ q.id }}
                </div>
                <p class="text-slate-700 font-medium text-sm leading-relaxed">{{ q.ask }}</p>
              </div>

              <!-- Score Buttons -->
              <div class="grid grid-cols-7 gap-2">
                <button
                  v-for="score in 7"
                  :key="score"
                  @click="form.answers[q.id] = score"
                  class="py-3 rounded-xl font-bold text-sm transition-all"
                  :class="form.answers[q.id] === score 
                    ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg scale-105' 
                    : 'bg-slate-100 text-slate-500 hover:bg-slate-200'"
                >
                  {{ score }}
                </button>
              </div>
            </div>
          </div>

          <!-- Navigation -->
          <div class="flex gap-3 mb-6">
            <button
              v-if="currentSection > 0"
              @click="currentSection--"
              class="flex-1 py-3 rounded-xl font-bold text-slate-600 bg-slate-100"
            >
              ← Anterior
            </button>
            <button
              v-if="currentSection < sections.length - 1"
              @click="currentSection++"
              class="flex-1 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-indigo-500 to-purple-600"
            >
              Siguiente →
            </button>
            <button
              v-else
              @click="submitForm"
              :disabled="submitting || !isComplete"
              class="flex-1 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-green-500 to-emerald-600 disabled:opacity-50"
            >
              {{ submitting ? 'Guardando...' : '✓ Finalizar' }}
            </button>
          </div>

          <!-- Progress -->
          <div class="text-center text-xs text-slate-400">
            {{ answeredCount }}/{{ questions.length }} preguntas respondidas
          </div>
        </div>
      </template>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../layouts/AppLayout.vue';
import { protocolosService } from '../services/api';

const router = useRouter();
const loading = ref(true);
const submitting = ref(false);
const programs = ref([]);
const questions = ref([]);
const sections = ref([]);
const selectedProgram = ref('');
const currentSection = ref(0);

const form = reactive({
  answers: {},
});

onMounted(async () => {
  try {
    const data = await protocolosService.getCreateData();
    programs.value = data.programs || [];
    questions.value = data.questions || [];
    sections.value = data.sections || [];
  } catch (error) {
    console.error('Error loading data:', error);
  } finally {
    loading.value = false;
  }
});

const currentQuestions = computed(() => {
  if (!sections.value[currentSection.value]) return [];
  const sectionId = sections.value[currentSection.value].id;
  return questions.value.filter(q => q.section_id === sectionId);
});

const answeredCount = computed(() => Object.keys(form.answers).length);
const isComplete = computed(() => answeredCount.value === questions.value.length);

async function submitForm() {
  if (!isComplete.value) {
    alert('Por favor responde todas las preguntas');
    return;
  }
  
  submitting.value = true;
  try {
    await protocolosService.storeEvaluation({
      program_id: selectedProgram.value,
      answers: form.answers,
    });
    router.push('/protocolos');
  } catch (error) {
    console.error('Error saving evaluation:', error);
    alert('Error al guardar la evaluación');
  } finally {
    submitting.value = false;
  }
}
</script>

<style scoped>
.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
.hide-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
