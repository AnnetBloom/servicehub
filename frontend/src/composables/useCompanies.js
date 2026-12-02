import { ref, onMounted } from 'vue'
import { getCompanies } from '../api/companyApi'



export function useCompanies() {

    const companies = ref([])
    const loading = ref(true)
    const error = ref('')

    async function loadCompanies() {
        loading.value = true
        error.value = ''

        try {
           companies.value = await getCompanies()
        } catch (err) {
            error.value = err.message || 'Не удалось загрузить компании'
        } finally {
            loading.value = false
        }
    }

    onMounted(loadCompanies)

    return {
        companies,
        loading,
        error,
        loadCompanies,
    }
    //Здесь работает механизм возврата объекта и деструктуризации.

}