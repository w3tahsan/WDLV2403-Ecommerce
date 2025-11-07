<template>
    <section class="pt-[107px] pb-[246px]">
        <div class="container">
            <div class="flex justify-between items-center">
                <div class="w-[45%]">
                    <img :src="reg" alt="">
                </div>
                <div class="w-[50%]">
                    <h3 class="text-[36px] font-int leading-[30px] text-[#000] font-medium pb-6">Request For Password Reset</h3>

                    <div v-if="error">
                        <div class="flex justify-between py-4 px-8 bg-[#fad2e1] text-[#7c193d]">
                            <p class="font-popo">{{ error }}</p>
                            <button @click="error=''">&#10005;</button>
                        </div>
                    </div>

                    <div v-if="token">
                        <div class="flex justify-between py-4 px-8 bg-[#87eb75] text-[#000]">
                            <p class="font-popo">Password Reset Link sent to your email</p>
                            <button @click="token=''">&#10005;</button>
                        </div>
                    </div>

                    <form @submit.prevent="request" class="pt-12">
                        <div class="pb-10">
                            <input v-model="email" type="email" placeholder="Email" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                        </div>
                        <div class="flex justify-between items-center">
                            <button type="submit" class="py-4 px-[48px] bg-[#DB4444] text-[#FAFAFA] text-[16px] leading-6 font-popo font-medium mb-4 rounded-[4px]">Send Request</button>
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
import {ref} from 'vue'

const email = ref('')
const error = ref('')
const token = ref('')

const request = () => {
    axios.post('http://127.0.0.1:8000/api/forgot/password', {
        email:email.value,
    })
    .then(response =>{
        if (response.data.notexist) {
            error.value = response.data.notexist
        }
        else {
            token.value = response.data.token
        }
    })
    .catch(error=>{
        console.log(error);
    })
}



</script>