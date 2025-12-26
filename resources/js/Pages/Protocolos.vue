<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { 
    Plus, FileText, Trash2, FileDown, Activity, 
    ClipboardCheck, LayoutGrid, Search, User
} from 'lucide-vue-next';

const props = defineProps({
    evaluations: Array
});


const page = usePage();
const currentUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => currentUser.value?.role === 'admin');

// Función para formatear los promedios a 2 decimales
const formatScore = (score) => {
    return score ? parseFloat(score).toFixed(2) : '0.00';
};

const handleDownload = (url) => {
    if (window.Capacitor && window.Capacitor.Plugins && window.Capacitor.Plugins.Browser) {
        window.Capacitor.Plugins.Browser.open({ url });
    } else {
        window.open(url, '_blank');
    }
};
</script>

<template>
    <Head title="Evaluaciones" />

    <AuthenticatedLayout>
        <div class="mb-6 flex flex-col gap-4">
            <div>
                <div class="flex items-center gap-2 sm:gap-3 mb-2">
                    <div class="bg-[#4361ee] p-1.5 sm:p-2 rounded-lg shadow-lg shadow-blue-200">
                        <Activity class="w-4 h-4 sm:w-5 sm:h-5 text-white" />
                    </div>
                    <h1 class="text-lg sm:text-2xl md:text-3xl font-black text-slate-800 tracking-tight uppercase leading-tight">Protocolos de Evaluación</h1>
                </div>
                <p class="text-slate-500 font-medium italic text-sm">
                    {{ isAdmin ? 'Panel administrativo: Visualizando todos los registros.' : 'Visualizando evaluaciones propias.' }}
                </p>
            </div>
            
            <div class="flex items-center gap-3 flex-wrap">
                <a 
                    v-if="isAdmin"
                    :href="route('reportes.evaluaciones.general')" 
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group bg-red-50 hover:bg-red-500 p-3 sm:p-4 rounded-xl sm:rounded-2xl border-2 border-red-100 transition-all shadow-lg active:scale-90"
                    title="Exportar Consolidado PDF"
                    @click.prevent="handleDownload(route('reportes.evaluaciones.general'))"
                >
                    <FileDown class="w-5 h-5 sm:w-6 sm:h-6 text-red-500 group-hover:text-white transition-colors" />
                </a>

                <Link 
                    :href="route('protocolos.create')" 
                    class="flex-1 bg-slate-900 hover:bg-slate-800 text-white px-4 sm:px-8 py-3 sm:py-4 rounded-xl sm:rounded-2xl flex items-center justify-center gap-2 sm:gap-3 font-black text-[10px] sm:text-xs uppercase tracking-widest transition-all shadow-xl active:scale-95"
                >
                    <Plus class="w-4 h-4 sm:w-5 sm:h-5" /> <span class="whitespace-nowrap">Nueva Evaluación</span>
                </Link>
            </div>
        </div>

        <div class="bg-white rounded-xl sm:rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto -webkit-overflow-scrolling-touch">
                <table class="w-full text-sm text-left min-w-[700px]">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 uppercase text-[9px] sm:text-[10px] font-black tracking-[0.1em] sm:tracking-[0.2em]">
                        <tr>
                            <th class="px-4 sm:px-8 py-4 sm:py-6 min-w-[180px] sm:min-w-[300px]">Proyecto</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center">D1</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center">D2</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center">D3</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center">D4</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center">D5</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center">D6</th>
                            <th class="px-2 sm:px-4 py-4 sm:py-6 text-center bg-blue-50/50 text-blue-600">Prom</th>
                            <th class="px-4 sm:px-8 py-4 sm:py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[10px] sm:text-[11px]">
                        <tr v-for="ev in evaluations" :key="ev.id" class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 sm:px-8 py-4 sm:py-6">
                                <div class="font-black text-slate-800 leading-snug uppercase mb-1 text-[11px] sm:text-xs">{{ ev.project_name }}</div>
                                <div v-if="isAdmin" class="flex items-center gap-1 sm:gap-2 text-[8px] sm:text-[9px] text-blue-400 font-bold uppercase tracking-wider">
                                    <User class="w-3 h-3" /> {{ ev.user_name || 'Desconocido' }}
                                </div>
                                <div v-else class="flex items-center gap-1 sm:gap-2 text-[8px] sm:text-[9px] text-green-500 font-bold uppercase tracking-wider">
                                    <ClipboardCheck class="w-3 h-3" /> Propio
                                </div>
                            </td>
                            
                            <td v-for="n in 6" :key="n" class="px-2 sm:px-4 py-4 sm:py-6 text-center font-black text-slate-500">
                                <span class="bg-slate-50 px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-md border border-slate-100 text-[9px] sm:text-[11px]">
                                    {{ formatScore(ev['d'+n]) }}
                                </span>
                            </td>

                            <td class="px-2 sm:px-4 py-4 sm:py-6 text-center font-black bg-blue-50/30">
                                <div class="inline-flex items-center justify-center w-10 sm:w-12 h-6 sm:h-8 bg-white border-2 border-blue-100 text-[#4361ee] rounded-lg sm:rounded-xl shadow-sm text-[10px] sm:text-xs">
                                    {{ formatScore(ev.general) }}
                                </div>
                            </td>

                            <td class="px-4 sm:px-8 py-4 sm:py-6 text-right">
                                <div class="flex justify-end items-center gap-2 sm:gap-3">
                                    <a 
                                        :href="route('reportes.evaluaciones.individual', ev.id)" 
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="p-2 sm:p-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg sm:rounded-xl transition-all shadow-sm"
                                        @click.prevent="handleDownload(route('reportes.evaluaciones.individual', ev.id))"
                                    >
                                        <FileDown class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                    </a>
                                    
                                    <button class="p-2 sm:p-2.5 bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white rounded-lg sm:rounded-xl transition-all shadow-sm">
                                        <Trash2 class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="evaluations.length === 0">
                            <td colspan="9" class="px-6 py-20 sm:py-40 text-center text-slate-200 font-black uppercase tracking-[0.3em] sm:tracking-[0.5em] text-xs sm:text-sm italic">
                                <LayoutGrid class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-4 opacity-20" />
                                Sin evaluaciones
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Scroll estilo Programs */
.overflow-x-auto::-webkit-scrollbar { height: 5px; }
.overflow-x-auto::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

/* Animación de filas */
tr { animation: fadeIn 0.5s ease forwards; opacity: 0; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>