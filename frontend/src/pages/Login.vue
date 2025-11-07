<template>
    <section class="pt-[107px] pb-[246px]">
        <div class="container">
            <div class="flex justify-between items-center">
                <div class="w-[55%]">
                    <img :src="reg" alt="">
                </div>
                <div class="w-[32%]">
                    <h3 class="text-[36px] font-int leading-[30px] text-[#000] font-medium pb-6">Log in to Exclusive</h3>
                    <p class="text-[16px] font-popo leading-6 text-[#000] font-normal">Enter your details below</p>

                    <form @submit.prevent="login" class="pt-12">
                        <div class="pb-10">
                            <input v-model="email" type="email" placeholder="Email" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                        </div>
                        <div class="pb-10">
                            <input v-model="password" type="password" placeholder="Password" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                        </div>
                        <div class="flex justify-between items-center">
                            <button type="submit" class="py-4 px-[48px] bg-[#DB4444] text-[#FAFAFA] text-[16px] leading-6 font-popo font-medium mb-4 rounded-[4px]">Log In</button>
                            <router-link to="/forgot/password" class="text-[#DB4444] text-[16px] leading-6 font-popo font-normal">Forgot Password?</router-link>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
<script setup>
import axios from 'axios'
import store from '@/store'
import reg from '@/assets/images/reg.png'
import g from '@/assets/images/g.png'
import { useRouter } from 'vue-router'

import {ref} from 'vue'

const router = useRouter()

const email = ref('')
const password = ref('')

const login = ()=> {
    axios.post('http://127.0.0.1:8000/api/customer/login', {
        email:email.value,
        password:password.value,
    })
    .then(response =>{
        const token = response.data.token
        store.dispatch('setToken', token)
        .then(()=>{
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            store.dispatch('getUser')
        })
        router.push('/profile')
    })
    .catch(error=>{
        console.log(error);
    })
}


</script>