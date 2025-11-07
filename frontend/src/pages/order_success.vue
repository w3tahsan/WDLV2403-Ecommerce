<template>
    <section>
        <div class="container">
            <div class="min-h-screen flex items-center justify-center px-4">
                <div class="bg-white rounded-lg shadow-lg max-w-xl w-full p-8 text-center">
                
                <!-- Success Icon -->
                <div class="mx-auto mb-6 flex items-center justify-center h-16 w-16 rounded-full bg-green-100">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <!-- Heading -->
                <h2 class="text-2xl font-semibold text-gray-800 mb-2">Order Completed</h2>
                <p class="text-gray-600 mb-6">Thank you for your purchase! Your order has been placed successfully.</p>

                <!-- Order Summary -->
                <div class="bg-gray-100 rounded-md p-4 mb-6 text-center">
                    <h3 class="text-[20px]">ORDER CONFIRMATION</h3>
                    <p class="text-gray-800 text-[16px]"><span class="font-semibold text-red-400">Order ID: {{order_id}} </span> has been sucessful!</p>
                    <p class="text-gray-800 text-[16px]">Thank you for choosing Oui Oui fashion. You will shortly receive a confirmation email.</p>
                </div>

                <!-- CTA Button -->
                <router-link to="/" class="inline-block bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-md transition">
                    Return to  Home
                </router-link>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { useRoute } from 'vue-router'

const route = useRoute()
const order_id = route.params.order_id
</script>