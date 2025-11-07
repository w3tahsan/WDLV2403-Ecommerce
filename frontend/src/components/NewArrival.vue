<template>
    <section>
        <div class="container border-b-1 border-[rgba(0,0,0,0.3)]" :class="ClassName3">
            <div class="pb-10 flex justify-between">
                <h2 class="text-[36px] text-[#000] font-int font-semibold leading-12">{{ title }}</h2>
                <a :class="className2" href="" class="px-12 py-4 bg-[#DB4444] text-[16px] text-[#FAFAFA] font-popo font-medium leading-6 rounded-[4px]">View All Products</a>
            </div>
            <div class="flex pb-[118px] gap-x-[30px]">
                <div v-for="product in items" :key="product" class="w-1/4">
                    <div class="bg-[#F5F5F5] px-10 py-9 flex  justify-center relative rounded-[4px]">
                        <img :src="product.preview" alt="">
                        <span v-if="product.rel_to_inventory" class="bg-[#DB4444] px-3 py-1 absolute top-3 left-3 rounded-[4px] text-[#FAFAFA] text-[12px] leading-[18px] ">-{{product.rel_to_inventory[0].discount}}%</span>
                    </div>
                    <div class="pt-4">
                        <h3 class="pb-2 text-[16px] font-popo leading-6 text-[#000] font-medium">{{ product.product_name }}</h3>
                        <p v-if="product.rel_to_inventory" class="text-[16px] font-popo leading-6 font-medium space-x-3">
                            <span class="text-[#DB4444]">${{ product.rel_to_inventory[0].discount_price }}</span> 
                            <del class="text-[rgba(0,0,0,0.5)]">${{ product.rel_to_inventory[0].price }}</del>
                        </p>
                        <div class="flex pt-2 items-center space-x-2">
                            <p class="space-x-1">
                                <i v-for="star in 5" :key="star.id" class="fa-solid fa-star text-[#FFAD33] text-[14px] font-medium"></i>
                            </p>
                            <p class="text-[14px] text-[rgba(0,0,0,0.5)] font-popo font-medium">
                                (88)
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center pb-[118px]" :class="className1">
                <a href="" class="px-12 py-4 bg-[#DB4444] text-[16px] text-[#FAFAFA] font-popo font-medium leading-6 rounded-[4px]">View All Products</a>
            </div>
        </div>
    </section>
</template>

<script setup>
    import newproduct from '@/assets/images/newproduct.png'

    defineProps({
        title: String,
        items: Array,
        className1:String,
        className2:String,
        ClassName3:String,
    })
</script>