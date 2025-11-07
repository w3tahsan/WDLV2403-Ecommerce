<template>
    <section class="py-[180px]">
        <form @submit.prevent="checkout" class="pt-12">
        <div class="container">
            <div class="flex gap-[173px]">
                <div class="w-[46%]">
                    <h2 class="text-[36px] text-[#000] font-int font-medium leading-[30px] pb-3">Billing Details</h2>

                    
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">First Name<span class="text-[rgba(219,68,68,0.4)]">*</span></label>
                            <input v-model="user.name" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">Company Name</label>
                            <input v-model="company" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">Street Address<span class="text-[rgba(219,68,68,0.4)]">*</span></label>
                            <input v-model="street" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">Apartment, floor, etc. (optional)</label>
                            <input v-model="apartment" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">Town/City<span class="text-[rgba(219,68,68,0.4)]">*</span></label>
                            <input v-model="city" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">Phone Number<span class="text-[rgba(219,68,68,0.4)]">*</span></label>
                            <input v-model="phone" type="text" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                        <div class="flex flex-col pb-8">
                            <label for="" class="text-[16px] text-[rgba(0,0,0,0.4)] font-popo leading-6 font-normal pb-2 ">Email Address<span class="text-[rgba(219,68,68,0.4)]">*</span></label>
                            <input v-model="user.email"  type="email" class="bg-[#F5F5F5] py-3 px-4 rounded-[4px]">
                        </div>
                 
                </div>
                <div class="w-[54%]">
                    <div class="px-6 pb-8 pt-21">
                        <div class="w-[85%]">
                            <div v-for="cart in carts" class="flex justify-between pt-6 pb-4 mb-4">
                                <p class="flex space-x-6 items-center">
                                    <img width="50" :src="cart.rel_to_product.preview" alt="">
                                    <span>{{ cart.rel_to_product.product_name }}</span>
                                </p>
                                <span>{{cart.quantity}} X &#2547;{{ cart.quantity * cart.inventory.discount_price }}</span>
                            </div>
                            <div class="flex justify-between pt-6 border-b border-[#000] pb-4 mb-4">
                                <span>Subtotal:</span>
                                <span>&#2547;{{ subtotal }}</span>
                            </div>
                            <div class="flex justify-between border-b border-[#000] pb-4 mb-4">
                                <span>Shipping:</span>
                                <span>Free</span>
                            </div>
                            <div v-if="discount" class="flex justify-between border-b border-[#000] pb-4 mb-4">
                                <span>Discount:</span>
                                <span>&#2547;{{ subtotal*discount /100 }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total:</span>
                                <span>&#2547;{{ subtotal - (subtotal*discount /100) }}</span>
                            </div>
                            
                            <div class="flex items-center space-x-4 pt-8">
                                <input v-model="payment_method" type="radio" id="payment2" name="payment_method" value="1">
                                <label for="payment2">Cash on delivery</label>
                            </div>
                            <div class="flex items-center space-x-4 pt-8">
                                <input v-model="payment_method" type="radio" id="payment1" name="payment_method" value="2">
                                <label for="payment1">Stripe Payment</label>
                            </div>
                        </div>
                        <div class="flex mt-8 gap-4">
                            <form @submit.prevent="couponApply">
                                <input v-model="coupon" type="text" class="px-6 py-4 border-1 border-[#000] rounded-[4px] flex-1/2" placeholder="Coupon Code">
                                <button type="submit" class="text-[16px] font-popo text-[#fff] font-medium leading-6 bg-[#DB4444] rounded-[4px] px-12 py-4">Apply Coupon</button>
                            </form>
                        </div>
                        <div>
                            <strong v-if="notexist" class="text-red-500">{{ notexist }}</strong>
                        </div>
                        <div class="pt-8">
                            <button type="submit" class="text-[16px] font-popo text-[#fff] font-medium leading-6 bg-[#DB4444] rounded-[4px] px-12 py-4">Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </section>
</template>

<style scoped>
    input[type='radio'] {
        appearance: none;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid #000;
        display: grid;
        place-content: center;
    }
    input[type='radio']::before {
        content: '';
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background-color: #000;
        transform: scale(0);
    }
    input[type='radio']:checked::before {
        transform: scale(1);
    }
</style>

<script setup>
import Swal from 'sweetalert2'
import useAuth from '@/composables/useAuth';
import cartp from '@/assets/images/cart-p.png'
import {ref} from 'vue'
import { useStore } from 'vuex';
import axios from 'axios';
const {user, isAuthenticated, handleLogout } = useAuth()
import {watch, computed} from 'vue'
const store = useStore()
import { useRouter } from 'vue-router'

const router = useRouter()

watch(user, (newUser)=> {
    if(newUser){
        store.dispatch('get_carts', newUser.id)
    }
}, {immediate:true})

const carts = computed(()=> store.getters.carts)


const subtotal = computed(() => 
    carts.value.reduce((acc, cart) => acc + cart.inventory.discount_price * cart.quantity, 0) 
)

const coupon = ref('');
const notexist = ref('')
const discount = ref('')
const couponApply = () => {
    axios.post('http://127.0.0.1:8000/api/apply/coupon', {
        coupon:coupon.value
    })
    .then(response => {
        if(response.data.notexist){
            notexist.value = response.data.notexist
        }
        else{
            discount.value = response.data.discount
        }
    })
    .catch(error => {
        console.log(error)
    })
}
watch(coupon, () => {
    if (coupon.value) {
        notexist.value = '';
    }
});

const payment_method = ref('')

const name = ref('')
const company = ref('')
const street = ref('')
const apartment = ref('')
const city = ref('')
const phone = ref('')
const checkout = () => {
     axios.post('http://127.0.0.1:8000/api/checkout', {
        customer_id: user.value.id,
        sub_total: subtotal.value,
        total: subtotal.value - (subtotal.value*discount.value /100),
        discount: subtotal.value*discount.value /100,
        payment_method:payment_method.value,
        coupon:coupon.value,
        name: user.value.name,
        company: company.value,
        street: street.value,
        apartment: apartment.value,
        city: city.value,
        phone: phone.value,
        email: user.value.email,

    })
    .then(response => {

        if (response.data.order_id) {
            // store.dispatch('get_carts', user.value.id)
            const order_id = response.data.order_id;
            router.push({ name: 'ordersuccess', params: { order_id } });
        }
        else if (response.data.redirect) {
            window.location.href = response.data.redirect
        }
        else {
            alert('something went wrong')
        }
        
        
    })
    .catch(error => {
        console.log(error)
    })
}
</script>