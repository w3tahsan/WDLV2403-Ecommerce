<template>
    <section class="pt-[107px] pb-[246px]">
        <div class="container">
            <div class="flex justify-between items-center">
                <div class="w-[55%]">
                    <img :src="reg" alt="">
                </div>
                <div class="w-[32%]">
                    <h3 class="text-[36px] font-int leading-[30px] text-[#000] font-medium pb-6">Create an account</h3>
                    <p class="text-[16px] font-popo leading-6 text-[#000] font-normal">Enter your details below</p>
                    <div v-if="successMsg" class="bg-green-200 text-green-600 py-3 px-4 mt-4">{{ successMsg }}</div>
                    <form @submit.prevent="register" class="pt-12"> 
                        <div class="pb-10">
                            <input v-model="name" type="text" placeholder="Name" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                            <strong v-if="errors.name" class="text-red-500">{{ errors.name[0] }}</strong>
                        </div>
                        <div class="pb-10">
                            <input v-model="email" type="email" placeholder="Email" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                            <strong v-if="errors.email" class="text-red-500">{{ errors.email[0] }}</strong>
                        </div>
                        <div class="pb-10">
                            <input v-model="password" type="password" placeholder="Password" class="placeholder:text-[16px] placeholder:font-popo placeholder:leading-6 placeholder:text-[rgba(0,0,0,0.4)] placeholder:font-normal outline-0 border-b-1 border-[rgba(0,0,0,0.4)] w-full pb-2">
                            <strong v-if="errors.password" class="text-red-500">{{ errors.password[0] }}</strong>
                        </div>
                        <div>
                            <button type="submit" class="w-full rounded-[4px] py-4 px-[122px] bg-[#DB4444] text-[#FAFAFA] text-[16px] leading-6 font-popo font-medium mb-4">Create Account</button>
                            <a class="w-full rounded-[4px]  flex justify-center items-center py-4 space-x-4 border-[rgba(0,0,0,0.4)] border-1 text-[#000] text-[16px] leading-6 font-popo font-medium">
                                <img :src="g" alt="">
                                <span>Sign up with Google</span>
                            </a>
                        </div>
                        <div class="flex space-x-4 pt-8 justify-center">
                            <p class="text-[16px] font-popo leading-6 text-[rgba(0,0,0,0.71)] font-normal">Already have account? </p>
                            <router-link to="/login" class="text-[16px] font-popo leading-6 text-[rgba(0,0,0,0.71)] font-semibold border-b-1 border-[#000] pb-[2px]">Log in</router-link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
<script setup>
    import reg from '@/assets/images/reg.png'
    import g from '@/assets/images/g.png'

    import axios from 'axios';

    import { ref } from 'vue';

    const name = ref('')
    const email = ref('')
    const password = ref('')
    const errors = ref({})
    const successMsg = ref('')

    const register = () => {
        axios.post('http://127.0.0.1:8000/api/customer/register', {
            name:name.value,
            email:email.value,
            password:password.value,
        })
        .then(response => {
            successMsg.value = response.data.success
        })
        .catch(error => {
            errors.value = error.response.data.errors
        })
    }


</script>