import { createRouter, createWebHistory } from "vue-router";
import Registro from '../views/auth/Register.vue'
import Login from '../views/auth/Login.vue'
import Dashboard from "../views/Dashboard.vue"
import axios from "axios";

const routes = [

    { path: '/', redirect: '/dashboard' }, // Si entras a "/", te manda a dashboard, dashboard llama al portero al estar protejido y envia a login o dashboard dependiendo
    { path: '/register',component: Registro},
    { path: '/login', name: 'login',component: Login},
    { path:'/dashboard', name: 'dashboard',meta: {requiresAuth: true},  component: Dashboard},
];

const router = createRouter({
    history: createWebHistory(), // esto es una funcion tenerlo en cuenta
    routes
});

//Deberemos de crear el portero
// función separada para no repetir código
const checkAuth = async () => {
    try {
        await axios.get('/api/user')  //primero comprobamos si existe el usuario , gracias al middleware de sanctum
        return true //ai existe true
    } catch {
        return false //sino existe false
    }
}

router.beforeEach(async (to) => {
    const isAuthenticated = await checkAuth() //obtenemos el valor de si ya esta autenticado o no

    // si requiere auth y no hay sesión → login
    if (to.meta.requiresAuth && !isAuthenticated) { //si donde quiere ir nececita autentificacion y no lo esta lo mandamos a login
        return { name: 'login' }
    }

    // si ya está logueado e intenta ir al login o registro → dashboard
    if ((to.path === '/login' || to.path === '/register') && isAuthenticated) { //si quiere ir al login o al registro pero esta logueado lo mandamos a la dashboard
        return { name: 'dashboard' }
    }

    //sino retornada a ningun lado dejar pasar a la ruta que ya estara protejida


})
export default router;
