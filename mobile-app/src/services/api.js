import axios from 'axios';

// Base URL - cambiar en producción
const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000';

const api = axios.create({
    baseURL: `${API_URL}/api`,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Interceptor para agregar token de autenticación
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// Interceptor para manejar errores de autenticación
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

// Auth endpoints
export const authService = {
    async login(email, password) {
        const response = await api.post('/login', { email, password });
        return response.data;
    },

    async register(data) {
        const response = await api.post('/register', data);
        return response.data;
    },

    async logout() {
        await api.post('/logout');
    },

    async getUser() {
        const response = await api.get('/user');
        return response.data;
    },
};

// Protocolos endpoints
export const protocolosService = {
    async getEvaluations() {
        const response = await api.get('/protocolos');
        return response.data;
    },

    async getCreateData() {
        const response = await api.get('/protocolos/nuevo');
        return response.data;
    },

    async storeEvaluation(data) {
        const response = await api.post('/evaluations', data);
        return response.data;
    },
};

// Programas endpoints
export const programasService = {
    async getAll() {
        const response = await api.get('/proyectos');
        return response.data;
    },

    async create(data) {
        const response = await api.post('/proyectos', data);
        return response.data;
    },
};

// Reportes endpoints
export const reportesService = {
    async downloadGeneral() {
        const response = await api.get('/reportes-evaluaciones/general', {
            responseType: 'blob',
        });
        return response.data;
    },

    async downloadIndividual(id) {
        const response = await api.get(`/reportes-evaluaciones/individual/${id}`, {
            responseType: 'blob',
        });
        return response.data;
    },
};

export default api;
