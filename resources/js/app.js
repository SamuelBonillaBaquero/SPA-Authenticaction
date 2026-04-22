import { createApp } from "vue";
import App from "../views/App.vue";
import router from './router';
import axios from 'axios';

axios.defaults.withCredentials = true; // <--- ESTO ES VITAL
axios.defaults.withXSRFToken = true;    // <--- Para versiones modernas de Laravel/Sanctum

createApp(App).use(router).mount('#app');
//creamos la app desde el archivo App.vue, que la aplicaicion use el router con las rutas preestablecidas y montalo
// en el contenedor donde contamos con el id app


