<script setup>
import { useCompanies } from '../composables/useCompanies'

const {
    companies,
    loading,
    error,
    loadCompanies,
} = useCompanies()
</script>

<template>
    <main>
        <h1>Компании</h1>

        <p v-if="loading">Загружаем компании...</p>

        <p v-else-if="error">{{ error }}</p>

        <ul v-else>
            <li v-for="company in companies" :key="company.id">
                {{ company.name }}
            </li>
        </ul>

        <button @click="loadCompanies">
            Обновить
        </button>
    </main>
</template>