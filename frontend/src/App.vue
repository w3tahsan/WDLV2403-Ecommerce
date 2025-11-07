<template>
  <Nav></Nav>
    <RouterView/>
  <Footer></Footer>
</template>

<script setup>
import Footer from './components/Footer.vue';
import Nav from './components/Nav.vue';
import store from './store';
import axios from 'axios';
import {onMounted, ref} from 'vue'

onMounted(() => {
  const token = localStorage.getItem('token')
  if(token){
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    store.dispatch('getUser')
  }
})

onMounted(()=>{
  store.dispatch('get_categories')
})
onMounted(()=>{
  store.dispatch('get_new_product')
})
onMounted(()=>{
  store.dispatch('get_all_product')
})
onMounted(()=>{
  store.dispatch('get_colors')
})


</script>