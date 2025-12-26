<template>
  <AppLayout>
    <div class="px-4 py-6">
      <!-- Hero Section -->
      <div class="text-center mb-8">
        <div class="inline-block bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-lg mb-4">
          Bienvenido
        </div>
        <h1 class="text-2xl font-bold text-slate-800">
          Protocolo de Difusión para<br/>
          <span class="text-amber-500">Proyectos de Investigación</span>
        </h1>
        <p class="text-slate-500 text-sm mt-3 max-w-sm mx-auto">
          Este protocolo evalúa proyectos en seis dimensiones principales, 
          analizando su nivel de innovación, viabilidad técnica y sostenibilidad.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="grid grid-cols-2 gap-4 mb-8">
        <router-link 
          to="/protocolos/nuevo" 
          class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-5 rounded-2xl shadow-lg hover:shadow-xl transition-all"
        >
          <div class="text-2xl mb-2">📋</div>
          <div class="font-bold text-sm">Nueva Evaluación</div>
          <div class="text-xs opacity-80">Iniciar protocolo</div>
        </router-link>

        <router-link 
          to="/protocolos" 
          class="bg-white border-2 border-slate-200 p-5 rounded-2xl shadow hover:shadow-lg transition-all"
        >
          <div class="text-2xl mb-2">📊</div>
          <div class="font-bold text-sm text-slate-700">Mis Protocolos</div>
          <div class="text-xs text-slate-500">Ver evaluaciones</div>
        </router-link>

        <router-link 
          to="/proyectos" 
          class="bg-white border-2 border-slate-200 p-5 rounded-2xl shadow hover:shadow-lg transition-all"
        >
          <div class="text-2xl mb-2">🎯</div>
          <div class="font-bold text-sm text-slate-700">Proyectos</div>
          <div class="text-xs text-slate-500">Gestionar proyectos</div>
        </router-link>

        <div 
          class="bg-slate-100 p-5 rounded-2xl opacity-60"
        >
          <div class="text-2xl mb-2">📖</div>
          <div class="font-bold text-sm text-slate-700">Interpretación</div>
          <div class="text-xs text-slate-500">Próximamente</div>
        </div>
      </div>

      <!-- User Info Card -->
      <div class="bg-gradient-to-br from-slate-800 to-slate-900 text-white p-6 rounded-2xl shadow-xl">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center text-xl font-bold">
            {{ userInitial }}
          </div>
          <div>
            <div class="font-bold">{{ authStore.userName }}</div>
            <div class="text-sm text-slate-400">{{ userRole }}</div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import AppLayout from '../layouts/AppLayout.vue';

const authStore = useAuthStore();

const userInitial = computed(() => {
  return authStore.userName?.charAt(0)?.toUpperCase() || 'U';
});

const userRole = computed(() => {
  return authStore.isAdmin ? 'Administrador' : 'Evaluador';
});
</script>
