<template>
    <section class="pt-[180px] pb-[107px]">
        <div class="container">
            <div class="flex px-10 py-6 shadow-custom mb-10 items-center font-popo text-[16px] leading-6 font-normal">
                <div class="w-[20%]">
                    <h3>Product</h3>
                </div>
                <div class="w-[30%] flex justify-center">
                    <h3>Price</h3>
                </div>
                <div class="w-[30%] flex justify-center">
                    <h3>Quantity</h3>
                </div>
                <div class="w-[20%] flex justify-end">
                    <h3>Subtotal</h3>
                </div>
            </div>
            <form @submit.prevent="update">
            <div v-for="(cart, index) in carts" :key="cart.id" class="flex px-10 py-6 shadow-custom mb-10 items-center">
                <div class="w-[20%] flex space-x-5 items-center">
                    <img width="70" :src="cart.rel_to_product.preview" alt="">
                    <span>{{ cart.rel_to_product.product_name }}</span>
                </div>
                <div class="w-[30%] flex justify-center">
                    <p>&#2547;{{ cart.inventory.discount_price }}</p>
                </div>
                <div class="w-[30%] flex justify-center">
                    <div class="border-1 border-[rgba(0,0,0,0.4)] rounded-[4px] px-3 py-2 w-[72px] flex items-center">
                        <input type="text" class="w-full outline-0" v-model.number="cart.quantity">
                        <div class="flex flex-col items-center">
                            <i @click="increment(index)" class="fa-solid fa-chevron-up text-[8px] !leading-3"></i>
                            <i @click="decrement(index)" class="fa-solid fa-chevron-down text-[8px] !leading-3"></i>
                        </div>
                    </div>
                </div>
                <div class="w-[20%] flex justify-end">
                   <p>&#2547;{{ cart.inventory.discount_price *  cart.quantity}}</p>
                </div>
            </div>
             
            <div class="flex justify-between">
                <a href="" class="text-[16px] font-popo text-[#000] font-medium leading-6 border-1 border-[rgba(0,0,0,0.5)] rounded-[4px] px-12 py-4">Return To Shop</a>
                <button type="submit" class="text-[16px] font-popo text-[#000] font-medium leading-6 border-1 border-[rgba(0,0,0,0.5)] rounded-[4px] px-12 py-4">Update Cart</button>
            </div>
            </form>
            <div class="flex justify-end pt-[112px]">
                <div class="border-1 border-[#000] rounded-[4px] px-6 py-8 w-[38%]">
                    <h3 class="text-[20px] text-[#000] font-popo font-medium leading-7">Cart Total</h3>
                    <div class="flex justify-between pt-6 border-b border-[#000] pb-4 mb-4">
                        <span>Subtotal:</span>
                        <span>&#2547;{{ subtotal }}</span>
                       
                    </div>
                    <div class="flex justify-between border-b border-[#000] pb-4 mb-4">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Total:</span>
                        <span>&#2547;{{ subtotal }}</span>
                    </div>
                    <div class="flex justify-center mt-4">
                        <router-link to="/checkout" class="text-[16px] font-popo text-[#fff] font-medium leading-6 bg-[#DB4444] rounded-[4px] px-12 py-4">Proceed to checkout</router-link>
                    </div>
                </div>
            </div>

        </div>
    </section>
</template>

<script setup>
import cartp from '@/assets/images/cart-p.png'
import useAuth from '@/composables/useAuth';
import logo from '../assets/images/logo.png';
const {user, isAuthenticated, handleLogout } = useAuth()
import {watch, computed} from 'vue'
import { useStore } from 'vuex';
import axios from 'axios';
const store = useStore()
import Swal from 'sweetalert2'

watch(user, (newUser)=> {
    if(newUser){
        store.dispatch('get_carts', newUser.id)
    }
}, {immediate:true})

const carts = computed(()=> store.getters.carts)


// const increment = (index) => {
//     carts.value[index].count++
// }

const increment = (index)=> {
    if(carts.value[index].quantity < 50){
        carts.value[index].quantity++
    }
}
const decrement = (index)=> {
   if( carts.value[index].quantity > 1){
    carts.value[index].quantity--
   }
}


const subtotal = computed(() => 
    carts.value.reduce((acc, cart) => acc + cart.inventory.discount_price * cart.quantity, 0) 
)

const update = () => {
    const updateCarts = carts.value.map(cart => ({
        id: cart.id,
        quantity: cart.quantity
    }))
    axios.post('http://127.0.0.1:8000/api/update/cart', {
        carts: updateCarts
    })
    .then(response => {
        Swal.fire({
            position: "bottom-end",
            icon: "success",
            title: response.data.success,
            showConfirmButton: false,
            timer: 1500
        });
    })
    .catch(error => {
        console.log(error);
    })
}

</script>