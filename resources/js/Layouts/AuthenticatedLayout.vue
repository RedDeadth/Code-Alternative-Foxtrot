<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { Home, Folder, FileText, BarChart2, LogOut, Menu, X } from 'lucide-vue-next';

const page = usePage();

// Estado para móviles - sidebar cerrado por defecto
const isMobileSidebarOpen = ref(false);
const isDesktop = ref(false);

const user = computed(() => {
    const authUser = page.props.auth?.user || page.props.user;
    return {
        name: authUser?.name || 'Usuario',
        initial: (authUser?.name || 'U').charAt(0).toUpperCase()
    };
});

const toggleMobileSidebar = () => {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value;
};

const closeMobileSidebar = () => {
    isMobileSidebarOpen.value = false;
};

const checkScreenSize = () => {
    // 1. Detección por User Agent
    const userAgent = navigator.userAgent || navigator.vendor || window.opera;
    const isMobileUA = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini|mobile/i.test(userAgent);
    
    // 2. Detección por capacidad táctil (Casi ningún escritorio tiene esto, todos los móviles sí)
    const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
    
    // 3. Detección de Capacitor
    const isCapacitor = window.Capacitor !== undefined;

    // SI ES TÁCTIL O ES MÓVIL POR UA, ES MÓVIL. No importa el ancho que reporte el navegador.
    if (isMobileUA || isTouchDevice || isCapacitor) {
        isDesktop.value = false;
    } else {
        // Solo si NO es táctil (PC real), miramos el ancho
        isDesktop.value = window.innerWidth >= 1024;
    }

    if (isDesktop.value) {
        isMobileSidebarOpen.value = false;
    }
};

// Cerrar sidebar al navegar
watch(() => page.url, () => {
    if (!isDesktop.value) {
        closeMobileSidebar();
    }
});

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
            class="fixed inset-y-0 left-0 z-50 bg-[#1e293b] text-white flex flex-col shadow-2xl h-full transition-transform duration-300 ease-in-out w-64"
            :class="{
                'translate-x-0': isDesktop || isMobileSidebarOpen,
                '-translate-x-full': !isDesktop && !isMobileSidebarOpen
            }"
        >
            <div class="p-6 flex items-center justify-between gap-3 border-b border-slate-700/50">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-500 p-2 rounded-xl shadow-lg shadow-blue-500/20">
                        <img src="../img/icon.png" alt="Logo" class="w-6 h-6" />
                    </div>
                    <span class="text-xl font-black tracking-tighter uppercase">Protocolos</span>
                </div>
                <!-- Botón cerrar solo en móvil -->
                <button 
                    v-if="!isDesktop"
                    @click="closeMobileSidebar"
                    class="p-1 rounded-lg hover:bg-white/10 transition-colors"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
                <Link 
                    :href="route('dashboard')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Dashboard' }"
                    @click="closeMobileSidebar"
                >
                    <Home class="w-5 h-5" /> <span>Inicio</span>
                </Link>
                
                <Link 
                    :href="route('programs.index')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Programs' }"
                    @click="closeMobileSidebar"
                >
                    <Folder class="w-5 h-5" /> <span>Proyectos</span>
                </Link>
                
                <Link 
                    :href="route('protocolos.index')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Protocolos' || $page.component === 'NuevoProtocolo' }"
                    @click="closeMobileSidebar"
                >
                    <FileText class="w-5 h-5" /> 
                    <span>Evaluaciones</span>
                </Link>
                
                <Link 
                    :href="route('interpretacion.index')" 
                    class="nav-link" 
                    :class="{ 'active': $page.component === 'Interpretacion' }"
                    @click="closeMobileSidebar"
                >
                    <BarChart2 class="w-5 h-5" /> 
                    <span>Interpretación</span>
                </Link>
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
                            
                            <Link 
                                :href="route('logout')" 
                                method="post" 
                                as="button" 
                                class="flex items-center gap-1 text-red-500 text-[10px] font-bold hover:text-red-700 transition-colors mt-2 uppercase tracking-tighter"
                                @click="closeMobileSidebar"
                            >
                                <LogOut class="w-3 h-3" /> Cerrar sesión
                            </Link>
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
        <!-- Margen controlado por CSS puro en app.css, NO por JS -->
        <main class="main-content flex-1 bg-slate-50/50 min-h-screen transition-all duration-300">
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

            <div class="p-4 sm:p-10">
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