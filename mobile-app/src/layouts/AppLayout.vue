<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { Home, Folder, FileText, BarChart2, LogOut, Menu, X } from 'lucide-vue-next';
import iconImg from '../assets/icon.png';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();

const isMobileSidebarOpen = ref(false);
const isDesktop = ref(false);

const user = computed(() => ({
    name: authStore.userName || 'Usuario',
    initial: (authStore.userName || 'U').charAt(0).toUpperCase()
}));

const toggleMobileSidebar = () => {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value;
};

const closeMobileSidebar = () => {
    isMobileSidebarOpen.value = false;
};

const checkScreenSize = () => {
    isDesktop.value = window.innerWidth >= 1024;
};

const handleLogout = async () => {
    await authStore.logout();
    router.push('/login');
};

const isActive = (path) => {
    return route.path === path || route.path.startsWith(path + '/');
};

onMounted(() => {
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
});

onUnmounted(() => {
    window.removeEventListener('resize', checkScreenSize);
});
</script>

<template>
    <div class="flex min-h-screen bg-white">
        <!-- Sidebar -->
        <aside 
            class="fixed inset-y-0 left-0 z-50 bg-[#1e293b] text-white flex flex-col shadow-2xl h-full transition-transform duration-300 ease-in-out"
            :class="{
                'w-64 translate-x-0': isDesktop,
                'w-64 translate-x-0': !isDesktop && isMobileSidebarOpen,
                'w-64 -translate-x-full': !isDesktop && !isMobileSidebarOpen
            }"
        >
            <div class="p-6 flex items-center justify-between gap-3 border-b border-slate-700/50">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-500 p-2 rounded-xl shadow-lg shadow-blue-500/20">
                        <img :src="iconImg" alt="Logo" class="w-6 h-6" />
                    </div>
                    <span class="text-xl font-black tracking-tighter uppercase">Protocolos</span>
                </div>
                <button 
                    v-if="!isDesktop"
                    @click="toggleMobileSidebar"
                    class="p-1 rounded-lg hover:bg-white/10 transition-colors"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
                <router-link 
                    to="/dashboard" 
                    class="nav-link" 
                    :class="{ 'active': isActive('/dashboard') }"
                    @click="closeMobileSidebar"
                >
                    <Home class="w-5 h-5" /> <span>Inicio</span>
                </router-link>
                
                <router-link 
                    to="/proyectos" 
                    class="nav-link" 
                    :class="{ 'active': isActive('/proyectos') }"
                    @click="closeMobileSidebar"
                >
                    <Folder class="w-5 h-5" /> <span>Proyectos</span>
                </router-link>
                
                <router-link 
                    to="/protocolos" 
                    class="nav-link" 
                    :class="{ 'active': isActive('/protocolos') }"
                    @click="closeMobileSidebar"
                >
                    <FileText class="w-5 h-5" /> 
                    <span>Evaluaciones</span>
                </router-link>
            </nav>

            <div class="p-4 border-t border-slate-700/50 bg-[#1e293b]">
                <div class="bg-white rounded-[1.5rem] p-4 text-slate-900 shadow-xl border border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-[#4361ee] to-[#7209b7] rounded-xl flex items-center justify-center text-white font-black shadow-lg">
                            {{ user.initial }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-xs leading-tight text-slate-800 uppercase truncate">
                                {{ user.name }}
                            </p>
                            
                            <button 
                                @click="handleLogout"
                                class="flex items-center gap-1 text-red-500 text-[10px] font-bold hover:text-red-700 transition-colors mt-2 uppercase tracking-tighter"
                            >
                                <LogOut class="w-3 h-3" /> Cerrar sesión
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay solo en móvil cuando el menú está abierto -->
        <div 
            v-if="!isDesktop && isMobileSidebarOpen"
            class="fixed inset-0 bg-black/50 z-40 transition-opacity duration-300"
            @click="closeMobileSidebar"
        ></div>

        <!-- Main content -->
        <main 
            class="flex-1 bg-slate-50/50 min-h-screen transition-all duration-300"
            :class="{
                'ml-64': isDesktop,
                'ml-0': !isDesktop
            }"
        >
            <!-- Botón hamburguesa solo en móvil -->
            <div v-if="!isDesktop" class="bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 sticky top-0 z-30">
                <button 
                    @click="toggleMobileSidebar"
                    class="flex items-center gap-2 p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 transition-all"
                >
                    <Menu class="w-5 h-5" />
                    <span class="font-bold uppercase tracking-wider text-sm">Menú</span>
                </button>
            </div>

            <div class="p-6 md:p-10">
                <slot />
            </div>
        </main>
    </div>
</template>

<style scoped>
.nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: #94a3b8;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    text-decoration: none;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.05);
    color: white;
    padding-left: 20px;
}

.nav-link.active {
    background: #4361ee;
    color: white;
    box-shadow: 0 10px 15px -3px rgba(67, 97, 238, 0.3);
}

.nav-link svg {
    transition: transform 0.3s;
    flex-shrink: 0;
}

.nav-link:hover svg {
    transform: scale(1.1);
}
</style>
