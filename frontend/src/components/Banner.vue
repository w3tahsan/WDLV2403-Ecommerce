<template>
    <section class="pb-24">
        <div class="container">
            <div class="flex gap-x-11">
                <div class="w-[20%] border-r-1 border-[rgba(0,0,0,0.3)] pt-10">
                    <ul class="flex flex-col space-y-4">
                        <li v-for="category in categories" :key="category.id"><a class="text-[16px] text-[#000] font-popo leading-6 font-normal" href="">{{ category.category_name }}</a></li>
                    </ul>
                </div>
                <div class="w-[80%]">
                    <div class="pt-10">
                        <a href="">
                            <img :src="banner" alt="" class="w-full">
                        </a>
                    </div>
                </div>
            </div>
        </div>
      </section>
</template>

<script setup>
    import {ref} from 'vue'
    import banner from '@/assets/images/banner.png'

    import store from '@/store';
    import { computed } from 'vue';

    const categories = computed(()=> store.getters.categories)
</script>