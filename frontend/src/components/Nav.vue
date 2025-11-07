<template>
    <header class="bg-[#000000] py-3">
        <div class="container">
            <div class="flex">
                <div class="w-[75%] text-right">
                    <p class="text-[14px] text-[#FAFAFA] leading-5 font-normal font-popo">Summer Sale For All Swim Suits And Free Express Delivery - OFF 50%! <a href="" class="font-semibold leading-6 pl-2 underline">ShopNow</a></p>
                </div>
                <div class="w-[25%] text-right">
                    <select class="text-[14px] text-[#FAFAFA] leading-5 font-normal font-popo outline-0">
                        <option value="" class="text-[14px] text-[#FAFAFA] leading-5 font-normal font-popo bg-black">English</option>
                        <option value="" class="text-[14px] text-[#FAFAFA] leading-5 font-normal font-popo bg-black">Bangla</option>
                    </select>
                </div>
            </div>
        </div>
    </header>
    <nav class="pt-10 pb-4 border-b-1 border-[rgba(0,0,0,0.31)]">
        <div class="container">
            <div class="flex items-center">
                <div class="w-[20%]">
                    <img :src="logo" alt="">
                </div>
                <div class="w-[42%] pl-10">
                    <ul class="flex space-x-12">
                        <li><router-link to="/"  class="text-[16px] text-[#000] leading-5 font-normal font-popo hover:border-b-1 pb-1 hover:border-[rgba(0,0,0,0.5)]">Home</router-link></li>
                        <li><router-link to="/shop" class="text-[16px] text-[#000] leading-5 font-normal font-popo hover:border-b-1 hover:border-[rgba(0,0,0,0.5)] pb-1">Shop</router-link></li>
                        <li><a href="" class="text-[16px] text-[#000] leading-5 font-normal font-popo hover:border-b-1 hover:border-[rgba(0,0,0,0.5)] pb-1">Contact</a></li>
                        <li><a href="" class="text-[16px] text-[#000] leading-5 font-normal font-popo pb-1 hover:border-b-1 hover:border-[rgba(0,0,0,0.5)]">About</a></li>
                        <li><a href="" class="text-[16px] text-[#000] leading-5 font-normal font-popo pb-1 hover:border-b-1 hover:border-[rgba(0,0,0,0.5)]">Sign Up</a></li>
                    </ul>
                </div>
                <div class="w-[25%]">
                    <form action="" class="relative">
                        <input v-model="search" type="text" class="w-full bg-[#F5F5F5] py-[10px] px-5 outline-0 rounded-[4px]" placeholder="What are you looking for?">
                        <button class="absolute right-[0px] top-[50%] -translate-[50%]" type="submit">
                            <i class="fa-classic fa-solid fa-magnifying-glass fa-fw"></i>
                        </button>

                        <ul v-if="search.trim() && searchList.length > 0" class="absolute z-10 w-full bg-white border border-gray-200 rounded shadow mt-1 max-h-[300px]">
                            <li v-for="product in searchList" :key="product.id" class="flex gap-3 bg-gray-300">
                                <img :src="product.preview" width="50" height="50" alt="">
                                <router-link @click="search = ''" :to="`/product/details/${product.id}`" class="block p-2 bg-gray-200 rounded text-black flex-grow-1">
                                    {{ product.product_name }}
                                </router-link>
                            </li>
                        </ul>

                        <div v-else-if="search.trim()" class="absolute z-10 w-full bg-white border border-gray-200 rounded shadow mt-1 max-h-[300px] py-2 px-3">
                            No Match Found
                        </div>
                    </form>
                </div>
                <div class="w-[10%]">
                    <div class="flex space-x-4 pl-6">
                        <p>
                            <RouterLink to="/wishlist"><i class="fa-regular fa-heart text-[18px] text-[#000] hover:bg-[#DB4444] hover:text-white w-[32px] h-[32px] rounded-full text-center !leading-[32px]"></i></RouterLink>
                        </p>
                        <p class="relative">
                            <RouterLink to="/cart"><i class="fa-solid fa-cart-shopping text-[18px] text-[#000] hover:bg-[#DB4444] hover:text-white w-[32px] h-[32px] rounded-full text-center !leading-[32px]"></i>
                                <span v-if="cartCount > 0" class="bg-[#DB4444] text-white w-[16px] h-[16px] rounded-full text-center !leading-[16px] inline-block text-[12px] font-popo absolute top-0 right-0">{{cartCount}}</span></RouterLink>
                        </p>
                        <p>
                            <router-link to="/profile"><i class="fa-regular fa-user text-[18px] text-[#000] hover:bg-[#DB4444] hover:text-white w-[32px] h-[32px] rounded-full text-center !leading-[32px]"></i></router-link>
                        </p>
                        <p v-if="user">
                            <i @click="handleLogout" class="fa-solid fa-right-from-bracket !leading-[32px] cursor-pointer"></i>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
    import useAuth from '@/composables/useAuth';
    import logo from '../assets/images/logo.png';
    const {user, isAuthenticated, handleLogout } = useAuth()
    import {watch, computed, ref} from 'vue'
    import { useStore } from 'vuex';
    const store = useStore()

    watch(user, (newUser)=> {
        if(newUser){
            store.dispatch('get_carts', newUser.id)
        }
    }, {immediate:true})

    const carts = computed(()=> store.getters.carts)

    const cartCount = computed(()=>{
        return carts.value?.length
    })

    const all_products = computed(()=> store.getters.all_products)

    const search = ref('')
     const searchList = computed(()=> {
        const searchText = search.value.toLowerCase().trim();
        return all_products.value.filter((product)=>
            product.product_name.toLowerCase().includes(searchText) 
        )
    })

</script>