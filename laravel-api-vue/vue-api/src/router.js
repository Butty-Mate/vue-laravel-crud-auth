import { createRouter, createWebHistory } from 'vue-router'
import HomeVue from './view/HomeVue.vue'
import RegisterView from './view/Auth/RegisterView.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomeVue
  },
  {
    path: '/register',
      name: 'register',
    component: RegisterView
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
