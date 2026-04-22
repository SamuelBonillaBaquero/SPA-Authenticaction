
<script setup>
import axios from 'axios';
import { ref } from 'vue';
import router from '../../js/router';


const email = ref('')
const password = ref('')
const errors = ref({})
const enviando = ref(false)

const submit = async () => {
    errors.value = {}
    enviando.value = true
    try {

        await axios.get('/sanctum/csrf-cookie');
        const response = await axios.post('/api/iniciarSesion', {
            email: email.value,
            password: password.value
        });

        console.log('¡Login OK!', response.data);

        router.push({ name: 'dashboard'});
    }  catch(error) {
       if (error.response) {
        if (error.response.status === 401 || error.response.status === 422) {
            errors.value = error.response.data.errors;
        }
    } else {
        // Si ni siquiera hubo respuesta del servidor (error de red)
        console.error("Error de red o servidor no disponible", error);
    }
    } finally {
        enviando.value=false
    }

}

</script>

<template>
    <div class="min-h-screen bg-gray-100 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Inicia sesión en tu cuenta
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <form @submit.prevent="submit" class="space-y-6">

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                            <input v-model="email" id="email" type="email" required
                                class="appearance-none block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                :class="errors.email ? 'border-red-300' : 'border-gray-300'">
                        </div>
                        <p v-if="errors.email" class="mt-2 text-sm text-red-600">{{ errors.email[0] }}</p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                        <div class="mt-1">
                            <input v-model="password" id="password" type="password" required
                                class="appearance-none block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                :class="errors.password ? 'border-red-300' : 'border-gray-300'">
                        </div>
                        <p v-if="errors.password" class="mt-2 text-sm text-red-600">{{ errors.password[0] }}</p>
                    </div>

                    <div>
                        <button type="submit" :disabled="enviando"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50">
                            {{ enviando ? 'Iniciando sesión...' : 'Entrar' }}
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <router-link to="/register" class="text-sm text-indigo-600 hover:text-indigo-500">
                            ¿No tienes cuenta? Regístrate aquí
                        </router-link>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
