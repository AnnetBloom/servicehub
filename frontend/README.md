# Vue 3 + Vite

This template should help get you started developing with Vue 3 in Vite. The template uses Vue 3 `<script setup>` SFCs, check out the [script setup docs](https://v3.vuejs.org/api/sfc-script-setup.html#sfc-script-setup) to learn more.

Learn more about IDE Support for Vue in the [Vue Docs Scaling up Guide](https://vuejs.org/guide/scaling-up/tooling.html#ide-support).



src/
├── api/
│   ├── http.js
│   ├── companyApi.js
│   └── contractApi.js
│
├── components/
│   ├── companies/
│   │   ├── CompanyForm.vue
│   │   ├── CompanyList.vue
│   │   ├── CompanyDetails.vue
│   │   └── CompanyEditForm.vue
│   │
│   └── contracts/
│       ├── ContractForm.vue
│       └── ContractList.vue
│
├── composables/
│   ├── useCompanies.js
│   └── useContracts.js
│
├── views/
│   ├── CompaniesView.vue
│   └── ContractsView.vue
│
├── App.vue
└── main.js



За что отвечает каждая часть:
- api/ — HTTP-запросы к Laravel API.
- components/ — отдельные элементы интерфейса и формы.
- composables/ — состояние и логика работы с данными: загрузка, создание, редактирование.
- views/ — собирают компоненты в полноценные страницы.
- App.vue — корневой компонент приложения, без бизнес-логики компаний и контрактов.
Позже, если понадобится переключение между страницами через URL, добавим Vue Router. Сейчас не будем вводить его без необходимости.


Файл	Ответственность
http.js	Выполняет HTTP-запрос
companyApi.js	Знает endpoint /companies
useCompanies.js	Управляет состоянием, загрузкой и ошибками
CompaniesView.vue	Показывает данные и сообщения пользователю

http.js возвращает HTTP-ответ, а решение о том, считать ли его ошибкой, мы принимаем в useCompanies.js (через результат companyApi.js).


# Structure 

src/
│
├── assets/
│   └── styles/
│       ├── variables.css
│       ├── base.css
│       └── main.css
│
├── components/
│   ├── layout/
│   │   ├── AppSidebar.vue
│   │   ├── AppHeader.vue
│   │   └── AppLayout.vue
│   │
│   └── ui/
│       ├── BaseButton.vue
│       ├── BaseInput.vue
│       └── BaseCard.vue
│
├── views/
│   ├── DashboardView.vue
│   ├── CompaniesView.vue
│   ├── ContactsView.vue
│   ├── SitesView.vue
│   ├── ContractsView.vue
│   ├── DevicesView.vue
│   └── TicketsView.vue
│
├── router/
│   └── index.js
│
├── api/
│   └── ... (пока не трогаем)
│
├── composables/
│   └── ... (пока не трогаем)
│
├── App.vue
└── main.js

В какой последовательности будем делать
Этап	Что делаем
1	Устанавливаем Vue Router
2	Настраиваем маршруты
3	Создаём AppLayout
4	Создаём Sidebar
5	Создаём Header
6	Настраиваем глобальные CSS-стили
7	Подключаем CompaniesView
8	Проверяем переходы между страницами


# Выполняла команды :

npm install vue-router
npm list vue-router
