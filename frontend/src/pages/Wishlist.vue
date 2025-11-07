<template>
    <section class="pt-20">
        <div class="container border-b-1 border-[rgba(0,0,0,0.3)]">
            <div class="pb-10 flex justify-between">
                <h2 class="text-[20px] text-[#000] font-popo font-normal leading-6">Wishlist (4)</h2>
            </div>
            <div class="flex pb-[118px] gap-x-[30px]">
                <div v-for="product in 4" :key="product" class="w-1/4">
                    <div class="bg-[#F5F5F5] px-10 py-9 flex  justify-center relative rounded-[4px]">
                        <img :src="image" alt="">
                        <span class="bg-[#DB4444] px-3 py-1 absolute top-3 left-3 rounded-[4px] text-[#FAFAFA] text-[12px] leading-[18px] ">-40%</span>
                        <i class="fa-solid fa-trash-can w-[34px] h-[34px] bg-white rounded-[50%] !leading-[34px] text-center absolute top-3 right-3"></i>
                    </div>
                    <div class="pt-4">
                        <h3 class="pb-2 text-[16px] font-popo leading-6 text-[#000] font-medium">Gucci duffle bag</h3>
                        <p class="text-[16px] font-popo leading-6 font-medium space-x-3">
                            <span class="text-[#DB4444]">$960</span> 
                            <del class="text-[rgba(0,0,0,0.5)]">$1160</del>
                        </p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
    import image from '@/assets/images/newproduct.png'
</script>