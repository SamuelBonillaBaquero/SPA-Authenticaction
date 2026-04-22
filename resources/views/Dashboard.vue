<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';

const name = ref('');
const email = ref('');
const user = ref({
    name: '',
    email:''
})

const datos = async () => {
    try {
        const crudo = await axios.get('/api/user');

            user.value.name = crudo.data.name, //response soloe ciste en errores si no hay error directo de data
            user.value.email = crudo.data.email

    } catch(error) {
        console.log('salio por aqui', error)
    }
}

onMounted(() => {
    datos();
})



</script>


<template>
    <div>
        <p>DashBoard</p>
        <p>{{ user.name }}</p>
        <p>{{ user.email }}</p>
    </div>
</template>
