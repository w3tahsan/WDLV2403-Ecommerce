import { createWebHistory, createRouter } from 'vue-router'

import Home from '@/pages/Home.vue';
import Wishlist from '@/pages/Wishlist.vue';
import Cart from '@/pages/Cart.vue';
import Checkout from '@/pages/Checkout.vue';
import Profile from '@/pages/Profile.vue';
import Product_Details from '@/pages/Product_Details.vue';
import Register from '@/pages/Register.vue';
import Login from '@/pages/Login.vue';
import Error from '@/pages/404.vue'
import store from '@/store';
import Order_Success from '@/pages/order_success.vue'
import Myorder from '@/pages/Myorder.vue';
import ForgotPassword from '@/pages/ForgotPassword.vue';
import PasswordReset from '@/pages/PasswordReset.vue';
import Shop from '@/pages/Shop.vue';

const routes = [
  { path: '/', name:'home', component: Home },
  { path: '/wishlist', name:'wishlist', component: Wishlist },
  { path: '/cart', name:'cart', component: Cart },
  { path: '/checkout', name:'checkout', component: Checkout },
  { path: '/myorder/:id', name:'myorder', component: Myorder },
  { path: '/forgot/password', name:'forgotpassword', component: ForgotPassword },
  { path: '/password/reset/:token', name:'passwordreset', component: PasswordReset },
  { path: '/shop', name:'shop', component: Shop },
  { 
    path: '/profile', 
    name:'profile', 
    component: Profile,
    meta: { requiresAuth: true }, 
  },
  { path: '/product/details/:id', name:'product_details', component: Product_Details },
  { path: '/register', name:'register', component: Register },
  { path: '/login', name:'login', component: Login },
  { path: '/404', name:'404', component: Error },
  {
    path: '/order/success/:order_id',
    name: 'ordersuccess',
    component: Order_Success,
    props: true
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, from, next) => {
  if (to.meta.requiresAuth && !store.getters.authStatus) {
    next("/login");
  } else {
    next();
  }
});

export default router;

