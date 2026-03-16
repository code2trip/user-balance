<template>
    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4 mb-2">Текущий баланс</h1>
                    <div class="display-6">{{ money(balance) }}</div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Последние 5 операций</h2>
                        <a class="btn btn-sm btn-outline-primary" href="/operations">Вся история</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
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
                            <tr v-for="item in operations" :key="item.id">
                                <td>{{ formatDate(item.created_at) }}</td>
                                <td>{{ item.type }}</td>
                                <td>{{ money(item.amount) }}</td>
                                <td>{{ item.description }}</td>
                                <td>{{ item.status }}</td>
                            </tr>
                            <tr v-if="operations.length === 0">
                                <td class="text-muted" colspan="5">Нет операций</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-if="error" class="alert alert-danger">{{ error }}</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from 'axios';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    pollInterval: {
        type: Number,
        default: 5000,
    },
});

const balance = ref(0);
const operations = ref([]);
let timerId = null;

const error = ref(null);
const loadData = async () => {
    try {
        const response = await axios.get('/dashboard/data');
        balance.value = Number(response.data.balance ?? 0);
        operations.value = response.data.operations ?? [];
        error.value = null;
    } catch (e) {
        error.value = 'Не удалось загрузить данные';
    }
};

const money = (value) => `${Number(value).toFixed(2)} ₽`;
const formatDate = (value) => new Date(value).toLocaleString('ru-RU');

onMounted(async () => {
    await loadData();
    timerId = window.setInterval(loadData, props.pollInterval);
});

onBeforeUnmount(() => {
    if (timerId !== null) {
        window.clearInterval(timerId);
    }
});
</script>
