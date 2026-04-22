<template> <!--Este es el componente base y debe llevar lo que queremos que todas las paginas contengan-->
  <nav v-if="!$route.meta.hideNavbar">
    <router-link to="/login">Login</router-link> |
    <router-link to="/register">Registro</router-link>
  </nav>

  <router-view></router-view> <!--Donde se van a cagar los componentes en si que usaremos en x ruta-->
  </template>

<style>
/* Estilos globales para toda tu app */
body { font-family: sans-serif; }
</style>
