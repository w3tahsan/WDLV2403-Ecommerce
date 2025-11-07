<template>
    <footer class="bg-[#000] pt-20 pb-25">
        <div class="container">
            <div class="flex gap-x-[87px]">
                <div class="w-[25%]">
                    <a href="">
                        <img :src="logo" alt="">
                    </a>
                    <h4 class="text-[20px] text-[#fafafa] font-popo leading-7 font-medium pt-6">Subscribe</h4>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-6">Get 10% off your first order</p>
                </div>
                <div class="w-[25%]">
                    <h4 class="text-[20px] text-[#fafafa] font-popo leading-7 font-medium">Support</h4>
                    <p class="text-[16px] pr-2 text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">111 Bijoy sarani, Dhaka,  DH 1515, Bangladesh.</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">exclusive@gmail.com</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">+88015-88888-9999</a></p>
                </div>
                <div class="w-[15%]">
                    <h4 class="text-[20px] text-[#fafafa] font-popo leading-7 font-medium">Account</h4>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">My Account</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">Login / Register</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">Cart</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">Wishlist</a></p>
                </div>
                <div class="w-[15%]">
                    <h4 class="text-[20px] text-[#fafafa] font-popo leading-7 font-medium">Quick Link</h4>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">Privacy Policy</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">Terms Of Use</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">FAQ</a></p>
                    <p class="text-[16px] text-[#fafafa] font-popo leading-6 font-normal pt-4"><a href="">Contact</a></p>
                </div>
                <div class="w-[20%]">
                    <h4 class="text-[20px] text-[#fafafa] font-popo leading-7 font-medium">Downllaod App</h4>
                    <div class="flex pt-6 gap-x-2 items-center">
                        <div>
                            <img :src="scan" alt="">
                        </div>
                        <div class="space-y-[10px] flex flex-col">
                            <a href=""><img :src="playstore" alt=""></a>
                            <a href=""><img :src="appstore" alt=""></a>
                        </div>
                    </div>
                    <div class="space-x-[30px] pt-7">
                        <a href=""><i class="fa-brands fa-facebook-f text-[18px] text-[#fff]"></i></a>
                        <a href=""><i class="fa-brands fa-twitter text-[18px] text-[#fff]"></i></a>
                        <a href=""><i class="fa-brands fa-instagram text-[18px] text-[#fff]"></i></a>
                        <a href=""><i class="fa-brands fa-linkedin-in text-[18px] text-[#fff]"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <section class="bg-[#000] border-t-1 border-[rgba(255,255,255,0.4)] pt-4 pb-6">
        <div>
            <div class="container">
                <p class="text-center text-[16px] text-[rgba(255,255,255,0.4)] font-normal leading-6 font-popo ">&copy; Copyright Rimel 2022. All right reserved</p>
            </div>
        </div>
    </section>
</template>

<script setup>
    import logo from '@/assets/images/logo-f.png'
    import scan from '@/assets/images/scan.png'
    import playstore from '@/assets/images/playstore.png'
    import appstore from '@/assets/images/appstore.png'
</script>