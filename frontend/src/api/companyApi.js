import { apiRequest } from './http'

export async function getCompanies() {
    // Деструктуризация — получение нужных свойств объекта в отдельные переменные.
    const { response, result }  = await apiRequest('/companies')

    if (!response.ok) {
        throw new Error(result.message || `Ошибка сервера: ${response.status}`)
    }

    return result.data
}
// export перед функцией позволяет использовать её в других файлах.