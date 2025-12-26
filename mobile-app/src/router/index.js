import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

// Lazy load pages
const Login = () => import('../pages/Auth/Login.vue');
const Register = () => import('../pages/Auth/Register.vue');
const Dashboard = () => import('../pages/Dashboard.vue');
const Protocolos = () => import('../pages/Protocolos.vue');
const NuevoProtocolo = () => import('../pages/NuevoProtocolo.vue');
const Programas = () => import('../pages/Programas.vue');

const routes = [
    {
        path: '/',
        redirect: '/dashboard',
    },
    {
        path: '/login',
        name: 'login',
        component: Login,
        meta: { guest: true },
    },
    {
        path: '/register',
        name: 'register',
        component: Register,
        meta: { guest: true },
    },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: Dashboard,
        meta: { requiresAuth: true },
    },
    {
        path: '/protocolos',
        name: 'protocolos',
        component: Protocolos,
        meta: { requiresAuth: true },
    },
    {
        path: '/protocolos/nuevo',
        name: 'nuevo-protocolo',
        component: NuevoProtocolo,
        meta: { requiresAuth: true },
    },
    {
        path: '/proyectos',
        name: 'programas',
        component: Programas,
        meta: { requiresAuth: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guards
router.beforeEach((to, from, next) => {
    const authStore = useAuthStore();

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next({ name: 'login' });
    } else if (to.meta.guest && authStore.isAuthenticated) {
        next({ name: 'dashboard' });
    } else {
        next();
    }
});

export default router;
