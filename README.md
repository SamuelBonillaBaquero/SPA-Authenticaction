# 🛡️ Implementación de Autenticación SPA: Laravel Sanctum + Vue 3

Esta sección documenta el sistema de autenticación de la aplicación, basado en una arquitectura **Stateful** (con estado) que prioriza la seguridad mediante el uso de cookies `HttpOnly` y protección contra ataques CSRF.

## 1. Arquitectura de Seguridad
A diferencia de las SPAs tradicionales que almacenan tokens (JWT) en el `localStorage` (vulnerables a XSS), este proyecto utiliza **Laravel Sanctum**. 

* **Persistencia:** Basada en cookies de sesión de Laravel.
* **Seguridad:** Protección CSRF integrada mediante un intercambio de tokens inicial.
* **Desacoplamiento:** El frontend (Vue) y el backend (Laravel) se comunican mediante peticiones asíncronas, manteniendo la sesión de forma transparente para el usuario.

## 2. Configuración del Cliente (Axios)
Para que el navegador gestione las cookies de forma automática en cada petición, se ha configurado el cliente HTTP globalmente:

```javascript
import axios from 'axios';

window.axios = axios;
window.axios.defaults.withCredentials = true; // Permite el envío de cookies
window.axios.defaults.withXSRFToken = true;    // Requerido para Laravel 10/11
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';


Se ha implementado un guardia de navegación en el router de Vue (router.beforeEach). Su función es interceptar cada cambio de ruta y validar la identidad del usuario con el servidor antes de renderizar componentes privados.


Flujo de Verificación:
Detecta si la ruta destino requiere autenticación (meta: { requiresAuth: true }).

Realiza una petición GET a /api/user.

Si el servidor responde con un 200 OK, permite el acceso.

Si el servidor responde con un 401 Unauthorized, redirige al usuario a /login.

router.beforeEach(async (to, from) => {
    const requiereAuth = to.matched.some(record => record.meta.requiresAuth);

    if (requiereAuth) {
        try {
            await axios.get('/api/user');
            return true; 
        } catch (error) {
            // Reintento de cortesía por latencia de cookies tras login
            if (from.path === '/login') {
                await new Promise(resolve => setTimeout(resolve, 100));
                try {
                    await axios.get('/api/user');
                    return true;
                } catch (e) {
                    return { name: 'login' };
                }
            }
            return { name: 'login' };
        }
    }
});
