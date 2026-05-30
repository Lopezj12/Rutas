import { createRouter, createWebHistory } from 'vue-router'
import Rutas from '@/Pages/Rutas/Index.vue'

const routes = [
  { path: '/', component: Rutas },
]

export default createRouter({
  history: createWebHistory(),
  routes,
})