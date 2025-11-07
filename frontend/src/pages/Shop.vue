<template>
    <section class="pt-20">
        <div class="container border-b-1 border-[rgba(0,0,0,0.3)]">
            <div class="flex pb-[118px] gap-x-[30px]">
                <div class="w-1/5">
                    <div class="bg-[#dddddda9] rounded pb-5">
                        <h2 class="text-[20px] bg-[#DB4444] py-2 px-3 text-white rounded">Categories</h2>
                        <div class="pt-3 flex flex-col gap-[15px]">
                            <div v-for="category in categories" :key="category.id">
                                <label :for="`cat ${category.id}`" class="py-1 px-4 w-full">
                                    <input type="checkbox" :id="`cat ${category.id}`" :value="category.id" v-model="selectedCategories" @change="onFilterChange">
                                    {{ category.category_name }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="bg-[#dddddda9] rounded pb-5">
                        <h2 class="text-[20px] bg-[#DB4444] py-2 px-3 text-white rounded">Colors</h2>
                        <div class="pt-3 flex flex-col gap-[15px]">
                            <div v-for="color in colors" :key="color.id">
                                <label :for="`color ${color.id}`" class="py-1 px-4 w-full">
                                    <input type="checkbox" :id="`color ${color.id}`" :value="color.id" v-model="selectedColors" @change="onFilterChange">
                                    {{ color.color_name }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="rounded pb-5 mt-3">
                        <h2 class="text-[20px] bg-[#DB4444] py-2 px-3 text-white rounded">Price</h2>
                              <!-- Labels -->
                            <div class="flex justify-between mb-4 mt-3">
                                <span class="text-gray-700">Min: {{ minVal }}</span>
                                <span class="text-gray-700">Max: {{ maxVal }}</span>
                            </div>

                            <!-- Slider -->
                            <div class="relative h-2">
                                <!-- Background Track -->
                                <div class="absolute top-1/2 -translate-y-1/2 w-full h-2 bg-gray-200 rounded"></div>

                                <!-- Selected Range Highlight -->
                                <div class="absolute top-1/2 -translate-y-1/2 h-2 bg-[#DB4444] rounded" :style="trackStyle"></div>

                                <!-- Min Thumb -->
                                <input type="range" :min="min" :max="max" v-model.number="minVal" @change="onFilterChange" class="absolute w-full h-2 bg-transparent appearance-none pointer-events-none z-20" />

                                <!-- Max Thumb -->
                                <input type="range" :min="min" :max="max" v-model.number="maxVal" @change="onFilterChange"  class="absolute w-full h-2 bg-transparent appearance-none pointer-events-none z-20" />
                            </div>
                        </div>
                    
                </div>
                <div class="w-4/5">
                    <div class="flex flex-wrap gap-x-[10px]">
                        <div v-for="product in all_products" :key="product" class="w-[24%]">
                            <div class="bg-[#F5F5F5] px-10 py-9 flex  justify-center relative rounded-[4px]">
                                <img :src="product.preview" alt="">
                                <span class="bg-[#DB4444] px-3 py-1 absolute top-3 left-3 rounded-[4px] text-[#FAFAFA] text-[12px] leading-[18px] ">-40%</span>
                            </div>
                            <div class="pt-4">
                                <h3 class="pb-2 text-[16px] font-popo leading-6 text-[#000] font-medium">{{ product.product_name }}</h3>
                                <p class="text-[16px] font-popo leading-6 font-medium space-x-3">
                                    <span class="text-[#DB4444]">BDT {{ Math.round(product.rel_to_inventory[0].discount_price)}}</span> 
                                    <del class="text-[rgba(0,0,0,0.5)]">BDT {{ Math.round(product.rel_to_inventory[0].price)}}</del>
                                </p>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
    import image from '@/assets/images/newproduct.png'
    import store from '@/store';
    import axios from 'axios';
    import { computed,ref, onMounted } from 'vue';
    const categories = computed(()=> store.getters.categories)
    const colors = computed(()=> store.getters.colors)

    const min = 0
    const max = 500000
    const minVal = ref(0)
    const maxVal = ref(500000)

    const trackStyle = computed(() => {
    const left = ((minVal.value - min) / (max - min)) * 100
    const right = ((maxVal.value - min) / (max - min)) * 100
    return {
        left: `${left}%`,
        width: `${right - left}%`,
    }
    })

    onMounted(()=> {
        fetchAllProducts()
    })

    const all_products =  ref([])
    const selectedCategories =  ref([])
    const selectedColors =  ref([])

    const fetchAllProducts = () => {
        axios.post('http://127.0.0.1:8000/api/search', {
            category_ids: []
        })
        .then(response => {
            all_products.value = response.data.products
        })
        .catch(error=> {
            console.log(error);
        })
    }
    const onFilterChange = () => {
        axios.post('http://127.0.0.1:8000/api/search', {
            category_ids: selectedCategories.value,
            color_ids: selectedColors.value,
            min_price: minVal.value,
            max_price: maxVal.value,
        })
        .then(response => {
            all_products.value = response.data.products
        })
        .catch(error=> {
            console.log(error);
        })
    }


</script>


<style>

input[type='range']::-webkit-slider-thumb {
  appearance: none;
  height: 20px;
  width: 20px;
  background: #DB4444;
  border-radius: 50%;
  cursor: pointer;
  pointer-events: auto;
}
input[type='range']::-moz-range-thumb {
  height: 20px;
  width: 20px;
  background: #DB4444;
  border-radius: 50%;
  cursor: pointer;
  pointer-events: auto;
}
</style>