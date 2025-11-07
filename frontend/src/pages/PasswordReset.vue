<template>
    <section class="pt-[107px] pb-[246px]">
        <div class="container">
            <div class="flex justify-between items-center">
                <div class="w-[45%]">
                    <img :src="reg" alt="">
                </div>
                <div class="w-[50%]">
                    <h3 class="text-[36px] font-int leading-[30px] text-[#000] font-medium pb-6">Password Reset Form</h3>
                    <div v-if="not_exist">
                        <div class="flex justify-between py-4 px-8 bg-[#fad2e1] text-[#7c193d]">
                            <p class="font-popo">{{ not_exist }}</p>
                            <button @click="not_exist=''">&#10005;</button>
                        </div>
                    </div>
                    <form @submit.prevent="request" class="pt-12">
                        <div class="pb-10">
                            <input v-model="password" type="password" placeholder="New Password" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                        </div>
                        <div class="pb-10">
                            <input v-model="password_confirmation" type="password" placeholder="Confirm Password" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                        </div>
                        <div class="flex justify-between items-center">
                            <button type="submit" class="py-4 px-[48px] bg-[#DB4444] text-[#FAFAFA] text-[16px] leading-6 font-popo font-medium mb-4 rounded-[4px]">Reset Password</button>
                            <router-link to="/login" class="text-[#DB4444] text-[16px] leading-6 font-popo font-normal">Login</router-link>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </section>
</template>
<script setup>
import axios from 'axios'
import reg from '@/assets/images/reg.png'
import { ref } from 'vue'
import { useRoute } from 'vue-router'
import Swal from 'sweetalert2'
import { useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const token = route.params.token
const password = ref('')
const password_confirmation = ref('')
const not_exist = ref('')

const request = () => {
    axios.post('http://127.0.0.1:8000/api/password/reset', {
        token: token,
        password:password.value,
        password_confirmation:password_confirmation.value,
    })
    .then(response => {
        if (response.data.not_exist) {
            not_exist.value = response.data.not_exist
        }   
        else {
            Swal.fire({
                position: "bottom-end",
                icon: "success",
                title: response.data.success,
                showConfirmButton: false,
                timer: 1500
            });
        } 
        
    })
    .catch(error=>{
        console.log(error);
    })
}






</script>