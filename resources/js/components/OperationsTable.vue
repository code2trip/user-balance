<template>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex gap-2 mb-3">
                <input
                    v-model="search"
                    class="form-control"
                    placeholder="Поиск по описанию"
                    type="text"
                    @keyup.enter="loadData(1)"
                >
                <select v-model="sort" class="form-select sort-select" @change="loadData(1)">
                    <option value="desc">Сначала новые</option>
                    <option value="asc">Сначала старые</option>
                </select>
                <button class="btn btn-primary" @click="loadData(1)">Найти</button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Тип</th>
                        <th>Сумма</th>
                        <th>Описание</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="item in items" :key="item.id">
                        <td>{{ formatDate(item.created_at) }}</td>
                        <td>{{ item.type }}</td>
                        <td>{{ money(item.amount) }}</td>
                        <td>{{ item.description }}</td>
                        <td>{{ item.status }}</td>
                    </tr>
                    <tr v-if="items.length === 0">
                        <td class="text-muted" colspan="5">Ничего не найдено</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <button :disabled="page <= 1" class="btn btn-outline-secondary btn-sm" @click="loadData(page - 1)">
                    Назад
                </button>
                <span>Страница {{ page }} / {{ lastPage }}</span>
                <button :disabled="page >= lastPage" class="btn btn-outline-secondary btn-sm" @click="loadData(page + 1)">
                    Вперед
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';

const items = ref([]);
const search = ref('');
const sort = ref('desc');
const page = ref(1);
const lastPage = ref(1);
const error = ref(null);
const loadData = async (nextPage = 1) => {
    try {
        const response = await axios.get('/operations/list', {
        params: {
            page: nextPage,
            search: search.value,
            sort: sort.value,
        },
    });

        items.value = response.data.data ?? [];
        page.value = response.data.current_page ?? 1;
        lastPage.value = response.data.last_page ?? 1;
    } catch (e) {
        error.value = 'Не удалось загрузить данные';
        console.error(e);
    }
};

const money = (value) => `${Number(value).toFixed(2)} ₽`;
const formatDate = (value) => new Date(value).toLocaleString('ru-RU');

onMounted(() => {
    loadData(1);
});
</script>

<style scoped>
.sort-select {
    max-width: 220px;
}
</style>
