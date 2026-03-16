import './bootstrap';
import { createApp } from 'vue';
import Dashboard from './components/Dashboard.vue';
import OperationsTable from './components/OperationsTable.vue';

const appNode = document.getElementById('app');

if (appNode) {
    const page = appNode.dataset.page;

    if (page === 'dashboard') {
        createApp(Dashboard, {
            pollInterval: Number(appNode.dataset.pollInterval || 5000),
        }).mount(appNode);
    }

    if (page === 'operations') {
        createApp(OperationsTable).mount(appNode);
    }
}
