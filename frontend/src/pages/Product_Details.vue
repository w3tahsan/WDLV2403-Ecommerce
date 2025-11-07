<template>
    <section class="pt-[109px] pb-[58px]">
       <form @submit.prevent="cart">
         <div class="container">
            <div v-if="loading" class="animate-pulse space-y-4">
                <div class="h-6 bg-gray-200 rounded w-3/4"></div>
                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                <div class="h-4 bg-gray-300 rounded w-1/3"></div>
                <div class="h-20 bg-gray-100 rounded w-full"></div>
            </div>
            <div v-else>
                <div class="flex gap-x-17">
                    <div class="w-[60%]">
                        <div class="flex gap-x-7">
                            <div class="w-[25%] flex flex-col gap-y-4 justify-center items-center">
                                <div v-for="gallery in product_details.rel_to_gal" :key="gallery.id"
                                    class="bg-[#f5f5f5] px-6 py-3 rounded-[4px]"
                                    @click="selectedImage = gallery.gallery">
                                    <img :src="gallery.gallery" alt="">
                                </div>
                            </div>
                            <div class="w-[71%]">
                                <div class="bg-[#f5f5f5] py-16 px-5 flex justify-center items-center rounded-[4px]">
                                    <img :src="selectedImage" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-[40%]">
                        <h2 class="text-[24px] font-semibold font-int text-[#000000] leading-6">
                            {{ product_details.product_name }}</h2>
                        <div class="flex pt-2 items-center space-x-2 py-4">
                            <p class="space-x-1">
                                <i v-for="star in 5" :key="star.id"
                                    class="fa-solid fa-star text-[#FFAD33] text-[14px] font-medium"></i>
                            </p>
                            <p class="text-[14px] text-[rgba(0,0,0,0.5)] font-popo font-medium">
                                (150 Reviews)
                            </p>
                        </div>
                        <h3 class="text-[24px] font-normal font-int text-[#000000] leading-6 pb-6">
                            ${{ selectedInventory && selectedInventory.discount_price? + selectedInventory.discount_price : product_details.rel_to_inventory[0].discount_price }}
                        </h3>
                        <p class="text-[14px] text-[#000] font-popo leading-5 font-normal pr-23 pb-6">{{
                            product_details.short_desp }}</p>
                        <hr>
                        <div class="colors pt-6 flex gap-x-6 items-center">
                            <div class="text-[20px] text-[#000] font-int leading-5 font-normal">Colors: </div>
                            <div v-for="color in uniqueColors" :key="color.rel_to_color.id" class="flex space-x-2">
                                <input v-if="color.rel_to_color.color_name != 'NA'" v-model="selectedColor" :value="color.rel_to_color.id" type="radio" name="colors" :style="{ background: color.rel_to_color.color_code}">
                                <span v-else>NA</span>
                            </div>
                        </div>
                        <strong v-if="errors.color_id" class="text-red-500">{{errors.color_id[0]}}</strong>
                        <div class="sizes pt-6 flex gap-x-6 items-center">
                            <div class="text-[20px] text-[#000] font-int leading-5 font-normal">Size: </div>
                            <div class="flex space-x-2">
                                <div v-for="size in uniqueSizes" :key="size.rel_to_size.id" class="relative z-10">
                                    <input v-model="selectedSize" :value="size.rel_to_size.id" for="size1" type="radio" name="sizes">
                                    <label id="size1"
                                        class="absolute top-[50%] left-[50%] -translate-[50%] -z-10">{{ size.rel_to_size.size_name}}</label>
                                </div>
                            </div>
                        </div>
                         <strong v-if="errors.size_id" class="text-red-500">{{errors.size_id[0]}}</strong>
                        <div class="flex pt-6 gap-x-4">
                            <div class="flex items-center quantity w-[160px] rounded-[4px]">
                                <i @click="decrement"
                                    class="fa-solid fa-minus px-2 py-2 border-1 border-[rgba(0,0,0,0.5)] rounded-l-sm"></i>
                                <input type="text" class="w-full text-center border-y-1 border-[#000] py-1 outline-0"
                                    :value="count">
                                <i @click="increment"
                                    class="fa-solid fa-plus px-2 py-2 border-1 border-[rgba(0,0,0,0.5)] rounded-r-sm"></i>
                            </div>
                            <button type="submit"
                                class="text-[16px] font-popo text-[#fff] font-medium leading-6 bg-[#DB4444] rounded-[4px] px-12 py-[6px]">Add
                                Cart</button>
                            <button type="submit"
                                class="text-[16px] font-popo text-[#000] font-medium leading-6 border-1 border-[rgba(0,0,0,0.5)] rounded-[4px] px-3 py-[6px] hover:bg-[#DB4444] hover:text-[#ffff] hover:border-[#DB4444]">
                                <i class="fa-regular fa-heart "></i>
                            </button>
                        </div>
                        <div class="my-2" v-if="stock">
                            <strong class="text-red-500">{{stock}}</strong>
                        </div> 
                    </div>
                </div>
                <div class="details w-[60%] pt-23">
                    <div v-html="product_details.long_desp"></div>
                    <h3 class="text-[24px] text-[#111827] font-popo font-semibold leading-8 pb-7 pt-6">Keywords</h3>
                    <div class="flex space-x-2">
                        <a v-for="tag in tags" :key="tag.id" href=""
                            class="flex space-x-1 items-center border-1 border-[#E5E7EB] rounded-[20px] px-3 py-2">
                            <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82722 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76472 8.45739 5.53432 8.8485 5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42145 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                    stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <span>{{ tag.tag_name }}</span>
                        </a>
                    </div>
                </div>
                <div class="pt-[58px]">
                    <div class="flex pb-[118px] gap-x-[30px]">
                        <div v-for="product in related_products" :key="product.id" class="w-1/4">
                            <div class="bg-[#F5F5F5] px-10 py-9 flex  justify-center relative rounded-[4px]">
                                <img :src="product.preview" alt="">
                                <span v-if="product.rel_to_inventory[0].discount"
                                    class="bg-[#DB4444] px-3 py-1 absolute top-3 left-3 rounded-[4px] text-[#FAFAFA] text-[12px] leading-[18px] ">-{{
                                    product.rel_to_inventory[0].discount }}%</span>
                            </div>
                            <div class="pt-4">
                                <h3 class="pb-2 text-[16px] font-popo leading-6 text-[#000] font-medium">
                                    <router-link :to="`/product/details/${product.id}`">{{ product.product_name
                                        }}</router-link>
                                </h3>
                                <p v-if="product.rel_to_inventory"
                                    class="text-[16px] font-popo leading-6 font-medium space-x-3">
                                    <span class="text-[#DB4444]">${{ product.rel_to_inventory[0].discount_price
                                        }}</span>
                                    <del class="text-[rgba(0,0,0,0.5)]">${{ product.rel_to_inventory[0].price }}</del>
                                </p>
                                <div class="flex pt-2 items-center space-x-2">
                                    <p class="space-x-1">
                                        <i v-for="star in 5" :key="star.id"
                                            class="fa-solid fa-star text-[#FFAD33] text-[14px] font-medium"></i>
                                    </p>
                                    <p class="text-[14px] text-[rgba(0,0,0,0. 5)] font-popo font-medium">
                                        (88)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
       </form>
    </section>
</template>

<script setup>
import {ref, computed, onMounted, watch} from 'vue'
import newproduct from '@/assets/images/newproduct.png'
import { useStore } from 'vuex';
import { useRoute } from 'vue-router';
import axios from 'axios';
import Swal from 'sweetalert2'
const store = useStore();
const route = useRoute();

const user = computed(()=> store.getters.user)
const product_details = computed(()=> store.getters.product_details)
const tags = computed(() => store.getters.tags)
const related_products = computed(() => store.getters.related_products)

const count = ref(1)
const limit = ref(50)

const increment = () => {
    if(count.value < limit.value){
        count.value++
    }
}
const decrement = () => {
   if( count.value > 1){
    count.value--
   }
}

const loading = ref(true)
const selectedImage = ref('')
onMounted(async()=>{
    const productId = route.params.id
    const savedProduct = JSON.parse(localStorage.getItem('product_details'));

    if (savedProduct && savedProduct.id == productId) {
        // if same product in localstorage, use it
        store.commit('get_product_details', savedProduct);
    }
    else{
        const response = await store.dispatch('get_product_details', productId);
        if (response) {
            localStorage.setItem('product_details', JSON.stringify(response));
        }

        const previewImage = store.getters.product_details.preview
        selectedImage.value = previewImage

        if(product_details.value.rel_to_inventory){
            const defaultSize = product_details.value.rel_to_inventory.find(
                (item)=> item.rel_to_size?.size_name === 'NA'
            )
            if(defaultSize){
                selectedSize.value = defaultSize.rel_to_size.id
            }

        }
        if(product_details.value.rel_to_inventory){
            const defaultColor = product_details.value.rel_to_inventory.find(
                (item)=> item.rel_to_color?.color_name === 'NA'
            )
            if(defaultColor){
                selectedColor.value = defaultColor.rel_to_color.id
            }

        }


    }
    loading.value = false
})

const selectedColor = ref('')
const selectedSize = ref('')

const uniqueColors = computed(() => {
    const seen = new Set()
    return product_details.value.rel_to_inventory.filter(item => {
        const id = item.rel_to_color.id
        if (seen.has(id)) return false
        seen.add(id)
        return true
    })
})

const defaultSizes = computed(() => {
    const seen = new Set()
    return product_details.value.rel_to_inventory.filter(item => {
        const sizeId = item.rel_to_size?.id
        if (!sizeId || seen.has(sizeId)) return false;
        seen.add(sizeId)
        return true
    })
})

const uniqueSizes = computed(() => {
    if (!selectedColor.value) {
        return defaultSizes.value
    }
    const seen = new Set()
    return product_details.value.rel_to_inventory.filter(item => {
        if (item.color_id !== selectedColor.value) return false
        const sizeId = item.rel_to_size?.id
        if (seen.has(sizeId)) return false
        seen.add(sizeId)

        return true
    })
})

const selectedInventory = computed(() => {
    const invetories = product_details.value.rel_to_inventory
    if (!invetories) return null

    const hasColors = invetories.some(inv => inv.color_id != null)
    const hasSizes = invetories.some(inv => inv.size_id != null)

    if (hasColors && hasSizes && selectedColor.value && selectedSize.value) {
        return invetories.find(inv =>
            inv.color_id === selectedColor.value &&
            inv.size_id === selectedSize.value
        )
    }

    if (hasColors && selectedColor.value) {
        return invetories.find(inv => 
            inv.color_id === selectedColor.value
        )
    }
    if (hasSizes && selectedSize.value) {
        return invetories.find(inv => 
            inv.size_id === selectedSize.value
        )
    }

    return invetories[0] || null
})

watch([selectedColor, selectedSize], () => {
    console.log('selected color:', selectedColor.value);
    console.log('selected size:', selectedSize.value);
    console.log('Inventory:', selectedInventory.value);
    limit.value = selectedInventory.value.quantity
})

const customer_id = ref('')
const product_id = ref('')
const color_id = ref('')
const size_id = ref('')
const quantity = ref('')
const errors = ref({})
const stock = ref('')

const cart = () => {
    axios.post('http://127.0.0.1:8000/api/add/cart', {
        customer_id:user.value.id,
        product_id:product_details.value.id,
        color_id:selectedColor.value,
        size_id:selectedSize.value,
        quantity:count.value,
    })
    .then(response => {
        if(response.data.success){
            Swal.fire({
                position: "bottom-end",
                icon: "success",
                title: response.data.success,
                showConfirmButton: false,
                timer: 1500
            });
            store.dispatch('get_carts', user.value.id)
        }
        else{
            stock.value = response.data.stock
        }
        
    })
    .catch(error => {
        errors.value = error.response.data.errors
    })
}

watch(selectedColor, ()=>{
    if(selectedColor.value) delete errors.value.color_id;
})
watch(selectedSize, ()=>{
    if(selectedSize.value) delete errors.value.size_id;
})



watch(product_details, (newproduct) => {
    if(newproduct){
        selectedImage.value = newproduct.preview
    }
}, {immediate: true})

const fetchProduct = (id)=> {
    store.dispatch('get_product_details', id)
}

onMounted(()=>{
    fetchProduct(route.params.id)
})

watch(()=> route.params.id, (newId)=> {
    fetchProduct(newId)
})

</script>

<style scoped>
    .colors input[type='radio'] {
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: grid;
        place-content: center;
    }
    .colors input[type='radio']::before {
        content: '';
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #A0BCE0;
        transform: scale(0);
        border:3px solid #fff;
    }
    .colors input[type='radio']:checked::before {
        transform: scale(1);
    }
    .colors input[type='radio']:checked {
        border: 2px solid #000;
        background-color: #fff;
    }

    .sizes input[type='radio'] {
        appearance: none;
        width: 32px;
        height: 32px;
        border-radius:5px;
        display: grid;
        place-content: center;
        border:1px solid rgba(0, 0, 0, 0.5)
    }
    .sizes input[type='radio']:checked {
        background-color: #DB4444;
        border: transparent;
    }
    .sizes input[type='radio']:checked + label{
        z-index: 999;
        color: #fff;
    }
    .quantity i:hover {
        background-color:#DB4444;
        border-color: #DB4444;
        color: #fff;
    }

</style>