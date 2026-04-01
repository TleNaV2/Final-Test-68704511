import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    redirect: '/show_product'
  },
  {
    path: '/show_data',
    component: () => import('../views/show_data.vue')
  },
  {
    path: '/show_product',
    component: () => import('../views/show_product.vue')
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router