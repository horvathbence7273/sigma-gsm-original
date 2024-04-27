import { createRouter, createWebHistory } from 'vue-router'
import { setTitle } from '@/router/guards/SetTitleGuard.mjs'
import { AuthGuard } from './guards/AuthGuard.mjs'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('@pages/HomePage.vue'),
      meta: {
        requiresAuth: false,
        title: 'Home'
      }
    },
    {
      path: '/Repair',
      name: 'repair',
      component: () => import('@pages/PhoneRepair.vue'),
      meta: {
        requiresAuth: false,
        title: 'Repair'
      }
    },
    {
      path: '/Shop',
      name: 'shop',
      component: () => import('@pages/PhoneShop.vue'),
      meta: {
        requiresAuth: false,
        title: 'Shop'
      }
    },
    {
      path: '/Login',
      name: 'login',
      component: () => import('@pages/LoginPage.vue'),
      meta: {
        requiresAuth: false,
        title: 'Login'
      }
    },
    {
      path: '/Register',
      name: 'register',
      component: () => import('@pages/RegisterPage.vue'),
      meta: {
        requiresAuth: false,
        title: 'Register'
      }
    },
    {
      path: '/Phone/:id',
      name: 'phone',
      component: () => import('@pages/PhonePage.vue'),
      meta: {
        requiresAuth: false,
        title: 'Shop'
      }
    },
    {
      path: '/Profile',
      name: 'profile',
      component: () => import('@pages/MyProfilePage.vue'),
      meta: {
        requiresAuth: false,
        title: 'Profile'
      }
    }
  ]
})

router.beforeEach(AuthGuard)
router.beforeEach(setTitle)