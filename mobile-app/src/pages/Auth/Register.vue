<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <!-- Logo/Header -->
      <div class="text-center mb-8">
        <div class="inline-block bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest shadow-lg mb-4">
          Protocolo de Análisis
        </div>
        <h1 class="text-3xl font-bold text-white">Crear Cuenta</h1>
        <p class="text-slate-400 mt-2">Completa el formulario para registrarte</p>
      </div>

      <!-- Form Card -->
      <div class="bg-white rounded-3xl shadow-2xl p-8">
        <form @submit.prevent="handleRegister" class="space-y-5">
          <!-- Name -->
          <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">
              Nombre Completo
            </label>
            <input 
              v-model="form.name"
              type="text" 
              required
              class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:outline-none transition-colors"
              placeholder="Tu nombre"
            />
          </div>

          <!-- Email -->
          <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">
              Correo Electrónico
            </label>
            <input 
              v-model="form.email"
              type="email" 
              required
              class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:outline-none transition-colors"
              placeholder="tu@correo.com"
            />
          </div>

          <!-- Password -->
          <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">
              Contraseña
            </label>
            <input 
              v-model="form.password"
              type="password" 
              required
              minlength="8"
              class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:outline-none transition-colors"
              placeholder="Mínimo 8 caracteres"
            />
          </div>

          <!-- Confirm Password -->
          <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">
              Confirmar Contraseña
            </label>
            <input 
              v-model="form.password_confirmation"
              type="password" 
              required
              class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:outline-none transition-colors"
              placeholder="Repite tu contraseña"
            />
          </div>

          <!-- Error Message -->
          <div v-if="authStore.error" class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ authStore.error }}
          </div>

          <!-- Submit Button -->
          <button 
            type="submit"
            :disabled="authStore.loading"
            class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-4 rounded-xl font-bold uppercase tracking-wide transition-all hover:shadow-lg hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="authStore.loading">Registrando...</span>
            <span v-else>Crear Cuenta</span>
          </button>
        </form>

        <!-- Login Link -->
        <div class="mt-6 text-center">
          <p class="text-slate-500">
            ¿Ya tienes cuenta? 
            <router-link to="/login" class="text-indigo-600 font-bold hover:underline">
              Inicia Sesión
            </router-link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

async function handleRegister() {
  const success = await authStore.register(form);
  if (success) {
    router.push('/dashboard');
  }
}
</script>
