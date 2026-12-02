import { createRouter, createWebHistory } from 'vue-router'
import DashboardView from '../views/DashboardView.vue'
import CompaniesView from '../views/CompaniesView.vue'
import ContactsView from '../views/ContactsView.vue'
import ContractsView from '../views/ContractsView.vue'
import DevicesView from '../views/DevicesView.vue'
import TicketsView from '../views/TicketsView.vue'
import SitesView from '../views/SitesView.vue'

const routes = [
    {
        path: '/dashboard',
        component: DashboardView
    },
    {
        path: '/',
        redirect: '/dashboard'
    },
    { 
        path: '/companies',
        component: CompaniesView
    },
    { 
        path: '/sites',
        component: SitesView
    },
    { 
        path: '/contacts',
        component: ContactsView
    },
    { 
        path: '/contracts',
        component: ContractsView
    },
    { 
        path: '/devices',
        component: DevicesView
    },
    { 
        path: '/tickets',
        component: TicketsView
    },
]

export const router = createRouter({ // создаёт экземпляр маршрутизатора
    history: createWebHistory(import.meta.env.BASE_URL),  // механизм работы с историей браузера. Используем createWebHistory().включает обычные URL без #. 
    routes // наш массив маршрутов.
})

//export позволяет использовать Router в другом файле.
// import.meta.env.BASE_URL берёт базовый путь приложения из конфигурации Vite.