# Protocolo de Análisis para Proyectos de Investigación

Sistema web para evaluar proyectos de investigación en seis dimensiones principales, analizando su nivel de innovación, viabilidad técnica y sostenibilidad.

🌐 **Producción:** [protocoloanalisis.protocolosidie.pe](https://protocoloanalisis.protocolosidie.pe)

---

## 🛠️ Stack Tecnológico

### Backend
- **Framework:** Laravel 11
- **PHP:** 8.2+
- **Base de datos:** MySQL/MariaDB
- **Autenticación:** Laravel Breeze + Inertia.js

### Frontend
- **Framework:** Vue.js 3 (Composition API)
- **Build Tool:** Vite
- **Estilos:** Tailwind CSS
- **Ruteo SPA:** Inertia.js

### Infraestructura
- **PDF Generation:** DomPDF
- **Servidor:** Cloudways (productivo)

---

## 📱 Intentos de Porteo Mobile

Este proyecto incluye dos intentos de crear una versión móvil:

### 1. `mobile-app/` - App Vue Nativa (Abandonado)
- Intento de recrear la app como SPA standalone con Vue 3
- Incluía: Login propio, Dashboard, Protocolos, etc.
- **Estado:** ❌ Abandonado - requería duplicar toda la lógica del backend

### 2. `mobile-definitive/` - WebView Wrapper ✅ (Activo)
- Envuelve el sitio web en un WebView de Android usando Capacitor
- Añade funcionalidades nativas: descarga de PDFs, CSS fixes, botón atrás
- **Estado:** ✅ En uso - repositorio separado en [Mobile-port](https://github.com/RedDeadth/Mobile-port)

---

## 📂 Estructura del Proyecto

```
├── app/                    # Lógica Laravel (Controllers, Models, etc.)
├── config/                 # Configuración Laravel
├── database/               # Migraciones y seeders
├── resources/
│   ├── js/                 # Componentes Vue.js
│   ├── views/              # Vistas Blade
│   └── css/                # Estilos
├── routes/                 # Rutas web y API
├── public/                 # Assets públicos
├── mobile-app/             # [Abandonado] Port Vue nativo
└── mobile-definitive/      # [Activo] WebView wrapper
```

---

## 🚀 Instalación Local

### Requisitos
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL/MariaDB

### Pasos

```bash
# 1. Clonar repositorio
git clone git@github.com:RedDeadth/Code-Alternative-Foxtrot.git
cd Code-Alternative-Foxtrot

# 2. Instalar dependencias PHP
composer install

# 3. Instalar dependencias JS
npm install

# 4. Configurar entorno
cp .env.example .env
php artisan key:generate

# 5. Configurar base de datos en .env y migrar
php artisan migrate --seed

# 6. Compilar assets
npm run build

# 7. Iniciar servidor
php artisan serve
```

### Desarrollo

```bash
# Frontend con hot reload
npm run dev

# Backend
php artisan serve
```

---

## 📄 Licencia

Proyecto privado - Todos los derechos reservados.
