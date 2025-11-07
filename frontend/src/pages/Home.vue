<template>
      <Banner></Banner>
      <NewArrival title="New Arrivals" className2="hidden" :items="new_products"></NewArrival>
      <section class="pt-20">
        <div class="container">
            <div class="pb-15">
                <h2 class="text-[36px] text-[#000] font-int font-semibold leading-12">Browse By Category</h2>
            </div>
            <div class="flex pb-[130px] gap-x-7">
                <div class="w-1/6" v-for="cat in categories" :key="cat.id">
                    <div class="border-1 border-[rgba(0,0,0,0.3)] py-6 rounded-[4px] text-center">
                        <img :src="`http://127.0.0.1:8000/uploads/category/${cat.category_image}`" width="80" alt="" class="m-auto">
                        <h3 class="text-[16px] font-popo text-[#000] leading-6 font-normal pt-4">{{cat.category_name}}</h3>
                    </div>
                </div>
            </div>
        </div>  
      </section>
      <NewArrival ClassName3="!border-b-0" :items="bestSellings" title="Best Sellings" className1="hidden"></NewArrival>
      <ExploreProduct></ExploreProduct>
</template>

<script setup>
import Nav from '@/components/Nav.vue';
import Footer from '@/components/Footer.vue';
import Banner from '@/components/Banner.vue';
import NewArrival from '@/components/NewArrival.vue';
import cate1 from '@/assets/images/cate1.png';
import ExploreProduct from '@/components/ExploreProduct.vue'

import store from '@/store';
import { computed } from 'vue';

const categories = computed(()=> store.getters.categories)
const new_products = computed(()=> store.getters.new_products)

const newArrivals = [
    {
        id:1,
        name:'Iphone 16',
        price:160,
        discount_price:120,
        image:'https://placehold.co/150'
    },
    {
        id:2,
        name:'HP Laptop',
        price:200,
        discount_price:180,
        image:'https://placehold.co/150'
    },
    {
        id:3,
        name:'H&M Tshirt',
        price:50,
        discount_price:40,
        image:'https://placehold.co/150'
    },
    {
        id:4,
        name:'Samsung S23',
        price:120,
        discount_price:110,
        image:'https://placehold.co/150'
    }
]

const bestSellings = [
    {
        id:1,
        name:'Iphone 14',
        price:140,
        discount_price:130,
        image:'https://placehold.co/150'
    },
    {
        id:2,
        name:'Acer Laptop',
        price:150,
        discount_price:140,
        image:'https://placehold.co/150'
    },
    {
        id:3,
        name:'H&M Saree',
        price:100,
        discount_price:80,
        image:'https://placehold.co/150'
    },
    {
        id:4,
        name:'Samsung S25',
        price:150,
        discount_price:140,
        image:'https://placehold.co/150'
    }
]
</script>