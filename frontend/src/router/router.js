import { createRouter, createWebHistory } from 'vue-router'
import ClientsPage from '../pages/ClientsPage.vue'

export default createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: '/clients' },
        { path: '/clients', component: ClientsPage },
    ],
})
