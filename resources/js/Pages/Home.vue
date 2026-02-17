<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';

const props = defineProps({
    title: String,
    description: String,
});

const apiItems = ref([]);
const loading = ref(false);

onMounted(async () => {
    loading.value = true;
    try {
        const response = await fetch('/api/items');
        const json = await response.json();
        apiItems.value = json.data;
    } catch (error) {
        console.error('Failed to fetch items:', error);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <AppLayout>
        <!-- Inertia Props Section -->
        <section class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ title }}</h2>
            <p class="text-gray-600">{{ description }}</p>
            <div class="mt-4 p-4 bg-blue-50 rounded text-sm text-blue-800">
                The title and description above were passed as <strong>Inertia props</strong> from
                <code>HomeController@index</code>.
            </div>
        </section>

        <!-- API Data Section -->
        <section class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Items from REST API</h2>
            <p class="text-gray-500 text-sm mb-4">
                Fetched from <code>GET /api/items</code> via <code>fetch()</code> on mount.
            </p>

            <div v-if="loading" class="text-gray-500">Loading...</div>

            <div v-else class="grid gap-4 sm:grid-cols-2">
                <div
                    v-for="item in apiItems"
                    :key="item.id"
                    class="border rounded-lg p-4"
                >
                    <h3 class="font-semibold text-gray-800">{{ item.name }}</h3>
                    <p class="text-gray-600 text-sm">{{ item.description }}</p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
