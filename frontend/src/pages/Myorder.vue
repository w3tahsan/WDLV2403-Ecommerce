<template>
    <section class="pb-[140px]">
        <div class="container">
        <div class="flex py-10 justify-end">
            <p class="text-[14px] text-[#000] font-popo leading-5 font-normal">Welcome! <span v-if="user" class="text-[#DB4444]">{{user.name}}</span></p>
        </div>
            <div class="flex">
                <div class="w-1/4">
                    <ul class="text-[16px] text-[#000] font-medium leading-6 flex space-y-3 flex-col">
                        <li><a href="">My Account</a></li>
                        <li><router-link to="/myorder">My Orders</router-link></li>
                        <li><a href="">My Wishlist</a></li>
                        <li v-if="user" class="cursor-pointer"><a @click="handleLogout">Logout</a></li>
                    </ul>
                </div>
                <div class="w-3/4 shadow-custom py-10 px-5 rounded-[4px]">
                    
                    <div class="container mx-auto px-4 sm:px-8">
                    <div class="py-8">
                        <div>
                        <h2 class="text-2xl font-semibold leading-tight">My Orders</h2>
                        </div>
                        <div class="-mx-4 sm:-mx-8 px-4 sm:px-8 py-4 overflow-x-auto">
                        <div
                            class="inline-block min-w-full shadow-md rounded-lg overflow-hidden"
                        >
                            <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Order ID
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Total
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Order Date
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Status
                                </th>
                                 <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider"
                                >
                                    Invoice
                                </th>
                               
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="order in myorders" :key="order.id">
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    {{ order.order_id }}
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <p class="text-gray-900 whitespace-no-wrap">BDT {{ order.total }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <p class="text-gray-900 whitespace-no-wrap">{{ formatDate(order.created_at) }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <span v-if="order.status == 0" class="relative bg-indigo-100 px-2 py-1 rounded-lg">Placed</span>
                                    <span v-else-if="order.status == 1" class="relative bg-[#6b67ea] text-white px-2 py-1 rounded-lg">Processing</span>
                                    <span v-else-if="order.status == 2" class="relative bg-[#2aa7b5] text-white px-2 py-1 rounded-lg">Shipped</span>
                                    <span v-else-if="order.status == 3" class="relative bg-[#3ac328] text-white px-2 py-1 rounded-lg">Delivered</span>
                                    <span v-else-if="order.status == 4" class="relative bg-[#e22f2f] text-white px-2 py-1 rounded-lg">Cancel</span>
                                </td>
                                <td
                                    class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right"
                                >
                                    <button  @click="invoice(order.id)">Download</button>
                                </td>
                                </tr>

                            </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import moment from 'moment';
import store from "@/store";
import useAuth from '../composables/useAuth'
import {ref, computed, watchEffect, watch, onMounted} from 'vue'
import axios from "axios";
const {user, isAuthenticated, handleLogout } = useAuth()

watch(user, (newUser)=> {
    if(newUser){
        store.dispatch('get_orders', newUser.id)
    }
}, {immediate:true})

const myorders = computed(()=> store.getters.orders)


const formatDate = ((value) => {
  if (value) {
    return moment(String(value)).fromNow()
  }
  return ''
})


const invoice = async (orderId) => {
  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/invoice/${orderId}`, {
      responseType: 'blob',
    });

    // Create a download link
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `invoice-${orderId}.pdf`); 
    document.body.appendChild(link);
    link.click();
    link.remove();
  } catch (error) {
    console.error('Error downloading invoice:', error);
  }
};

</script>