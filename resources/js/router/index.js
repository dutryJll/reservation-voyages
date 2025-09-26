// resources/js/router/index.js
import { createRouter, createWebHistory } from 'vue-router'
import Login from '../Pages/Login.vue'
import Reservation from '../Pages/Reservation.vue'
import { ZiggyVue } from '../../vendor/tightenco/ziggy'
app.use(ZiggyVue)


const routes = [
  { path: '/', name: 'Login', component: Login },
  { path: '/register', name: 'Register', component: () => import('../Pages/Register.vue') },
  { path: '/password-request', name: 'PasswordRequest', component: () => import('../Pages/PasswordRequest.vue') },
  { path: '/reservation', name: 'Reservation', component: Reservation }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
