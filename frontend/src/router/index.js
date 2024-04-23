import { createRouter, createWebHistory } from 'vue-router'


export const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('@pages/HomePage.vue'),
    },
    {
      path: '/Repair',
      name: 'repair',
      component: () => import('@pages/PhoneRepair.vue'),
    },
    {
      path: '/Shop',
      name: 'shop',
      component: () => import('@pages/PhoneShop.vue'),
    },
    {
      path: '/Login',
      name: 'login',
      component: () => import('@pages/LoginPage.vue'),
    },
    {
      path: '/Register',
      name: 'register',
      component: () => import('@pages/RegisterPage.vue'),
    },
    {
      path: '/Phone/:id',
      name: 'phone',
      component: () => import('@pages/PhonePage.vue'),
    }
  ]
})

