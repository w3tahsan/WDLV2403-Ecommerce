<template>
    <section class="pb-[140px]">
        <div class="container">
        <div class="flex py-20 justify-end">
            <p class="text-[14px] text-[#000] font-popo leading-5 font-normal">Welcome! <span v-if="user" class="text-[#DB4444]">{{user.name}}</span></p>
        </div>
            <div class="flex">
                <div class="w-1/4">
                    <ul class="text-[16px] text-[#000] font-medium leading-6 flex space-y-3 flex-col">
                        <li><a href="">My Account</a></li>
                        <li><router-link :to="`/myorder/${user.id}`">My Orders</router-link></li>
                        <li><a href="">My Wishlist</a></li>
                        <li v-if="user" class="cursor-pointer"><a @click="handleLogout">Logout</a></li>
                    </ul>
                </div>
                <div class="w-3/4 shadow-custom py-10 px-20 rounded-[4px]">
                    <h3 class="text-[#DB4444] text-[20px] font-medium font-popo leading-7 pb-4">Edit Your Profile</h3>

                    <form @submit.prevent="update">
                        <div class="flex w-full justify-between gap-[50px]">
                            <div class="flex flex-col pb-8 w-1/2">
                                <label class="text-[16px] text-[#000] font-popo leading-6 font-normal pb-2 ">Full Name</label>
                                <input v-model="name" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]" placeholder="Md">
                            </div>
                            <div class="flex flex-col pb-8 w-1/2">
                                <label class="text-[16px] text-[#000] font-popo leading-6 font-normal pb-2 ">Email</label>
                                <input v-model="email" type="email" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]" placeholder="rimel1111@gmail.com">
                            </div>
                        </div>
                        <div class="flex w-full justify-between gap-[50px]">
                            
                            <div class="flex flex-col pb-8 w-full">
                                <label class="text-[16px] text-[#000] font-popo leading-6 font-normal pb-2 ">Address</label>
                                <input v-model="address" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]" placeholder="Kingston, 5236, United State">
                            </div>
                        </div>
                        <div class="w-full">
                            <div class="pb-8 w-full">
                                <label for="" class="text-[16px] text-[#000] font-popo leading-6 font-normal pb-2 ">Password Changes</label>
                                <div class="w-full flex flex-col gap-y-4 pt-2">
                                    <input v-model="current_password" type="password" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px] w-full" placeholder="Current Password">
                                    <strong v-if="wrongPassword" class="text-red-500">{{wrongPassword}}</strong>
                                    <input v-model="password" type="password" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px] w-full" placeholder="New Password">
                                    <strong v-if="errors.password" class="text-red-500">{{errors.password[0]}}</strong>
                                    <input v-model="password_confirmation" type="password" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px] w-full" placeholder="Confirm New Password">
                                    <strong v-if="errors.password_confirmation" class="text-red-500">{{errors.password_confirmation[0]}}</strong>
                                </div>
                                
                            </div>
                        </div>
                        <div class="flex justify-end items-center space-x-8">
                            <a href="" class="text-[16px] text-[#000] font-popo leading-6 font-normal">Cancel</a>
                            <button type="submit" class="text-[16px] font-popo text-[#fff] font-medium leading-6 bg-[#DB4444] rounded-[4px] px-12 py-4">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import store from "@/store";
import useAuth from '../composables/useAuth'
import {ref, computed, watchEffect, watch} from 'vue'
import axios from "axios";
const {user, isAuthenticated, handleLogout } = useAuth()

import Swal from 'sweetalert2'

const name = ref('')
const email = ref('')
const current_password = ref('')
const password = ref('')
const password_confirmation = ref('')
const address = ref('')
const errors = ref('')
const wrongPassword = ref('')

watchEffect(()=>{
    if(user.value){
        name.value = user.value.name || ''
        email.value = user.value.email || ''
        address.value = user.value.address || ''
    }
})

const update = ()=> {
    axios.post(`http://127.0.0.1:8000/api/customer/profile/update/${user.value.id}`, {
        name:name.value,
        email:email.value,
        address:address.value,
        current_password:current_password.value,
        password:password.value,
        password_confirmation:password_confirmation.value,
    })
    .then(response => {
        if(response.data.wrong){
            wrongPassword.value = response.data.wrong
        }
        else{
            const Toast = Swal.mixin({
            toast: true,
            position: "bottom-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
            });
            Toast.fire({
            icon: "success",
            title: response.data.success
            });
        }
    })
    .catch(error => {
       errors.value = error.response.data.errors
    })
    
}

watch(password, ()=>{
    if(errors.value.password) delete errors.value.password;
})

watch(password_confirmation, ()=>{
    if(errors.value.password_confirmation) delete errors.value.password_confirmation;
})



</script>