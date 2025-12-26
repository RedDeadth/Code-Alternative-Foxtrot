<script setup>
import { reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import GuestLayout from '../../layouts/GuestLayout.vue';
import { LogIn, Mail, Lock, Sparkles, UserPlus } from 'lucide-vue-next';

const router = useRouter();
const authStore = useAuthStore();

const form = reactive({
    email: '',
    password: '',
    remember: false,
});

const submit = async () => {
    const success = await authStore.login(form.email, form.password);
    if (success) {
        router.push('/dashboard');
    }
};
</script>

<template>
    <GuestLayout>
        <div class="relative">
            <div class="relative z-10">
                <div class="text-center mb-10">
                    <div class="inline-flex p-4 rounded-[2rem] bg-gradient-to-br from-[#4361ee] to-[#7209b7] text-white shadow-xl shadow-blue-200 mb-6">
                        <LogIn class="w-8 h-8" />
                    </div>
                    <h1 class="text-4xl font-black text-slate-800 tracking-tighter uppercase mb-2">Bienvenido</h1>
                    <p class="text-slate-400 font-bold text-xs uppercase tracking-[0.2em]">Protocolo de Difusión e Impacto</p>
                </div>

                <div v-if="authStore.error" class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-sm font-black text-red-600 text-center uppercase tracking-widest">
                    {{ authStore.error }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div class="relative group">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4 mb-2 block">Correo Electrónico</label>
                        <div class="relative">
                            <Mail class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-300 group-focus-within:text-[#4361ee] transition-colors" />
                            <input
                                type="email"
                                v-model="form.email"
                                required
                                autofocus
                                placeholder="usuario@ejemplo.com"
                                class="w-full bg-slate-50 border-2 border-slate-100 focus:border-[#4361ee] focus:bg-white rounded-[1.5rem] pl-14 pr-6 py-4 font-bold text-slate-700 transition-all outline-none shadow-sm"
                            />
                        </div>
                    </div>

                    <div class="relative group">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4 mb-2 block">Contraseña</label>
                        <div class="relative">
                            <Lock class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-300 group-focus-within:text-[#4361ee] transition-colors" />
                            <input
                                type="password"
                                v-model="form.password"
                                required
                                placeholder="••••••••"
                                class="w-full bg-slate-50 border-2 border-slate-100 focus:border-[#4361ee] focus:bg-white rounded-[1.5rem] pl-14 pr-6 py-4 font-bold text-slate-700 transition-all outline-none shadow-sm"
                            />
                        </div>
                    </div>

                    <div class="flex items-center justify-between px-2">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" v-model="form.remember" class="rounded-lg text-[#4361ee] focus:ring-[#4361ee] border-slate-200" />
                            <span class="ms-2 text-xs font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Recordarme</span>
                        </label>
                    </div>

                    <div class="pt-4">
                        <button
                            type="submit"
                            class="w-full bg-slate-900 text-white py-5 rounded-[1.8rem] font-black uppercase text-xs tracking-[0.3em] flex items-center justify-center gap-3 shadow-2xl shadow-slate-200 hover:bg-[#4361ee] hover:shadow-blue-200 transition-all active:scale-95 disabled:opacity-50 overflow-hidden relative group"
                            :disabled="authStore.loading"
                        >
                            <span class="relative z-10 flex items-center gap-2">
                                {{ authStore.loading ? 'Cargando...' : 'Iniciar Sesión' }} <Sparkles class="w-4 h-4" />
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-[#4361ee] to-[#7209b7] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    </div>

                    <div class="pt-6 text-center">
                        <router-link
                            to="/register"
                            class="inline-flex items-center justify-center gap-3 w-full bg-gradient-to-br from-[#52b788] to-[#2d6a4f] text-white py-5 rounded-[1.8rem] font-black uppercase text-xs tracking-[0.3em] shadow-2xl shadow-green-200 hover:shadow-green-300 transition-all active:scale-95 overflow-hidden relative group"
                        >
                            <span class="relative z-10 flex items-center gap-2">
                                <UserPlus class="w-5 h-5" />
                                Crear Nueva Cuenta
                            </span>
                            <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                        </router-link>
                    </div>
                </form>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
form {
    animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 640px) {
    .relative.z-10 {
        padding: 1rem;
    }
}
</style>
