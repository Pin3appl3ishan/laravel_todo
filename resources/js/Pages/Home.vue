<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';

defineProps({
    stats: Object,
    recentTasks: Array,
});

function statusBadgeClass(status) {
    return {
        pending: 'bg-gray-100 text-gray-800',
        in_progress: 'bg-yellow-100 text-yellow-800',
        completed: 'bg-green-100 text-green-800',
    }[status] || 'bg-gray-100 text-gray-800';
}
</script>

<template>
    <AppLayout>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2>

        <!-- Stats Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-sm font-medium text-gray-500">Total Tasks</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">{{ stats.total }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-sm font-medium text-gray-500">Pending</div>
                <div class="text-3xl font-bold text-gray-600 mt-1">{{ stats.pending }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-sm font-medium text-gray-500">In Progress</div>
                <div class="text-3xl font-bold text-yellow-600 mt-1">{{ stats.in_progress }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-sm font-medium text-gray-500">Completed</div>
                <div class="text-3xl font-bold text-green-600 mt-1">{{ stats.completed }}</div>
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="bg-white rounded-lg shadow">
            <div class="flex justify-between items-center p-6 pb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Tasks</h3>
                <Link href="/tasks" class="text-blue-600 hover:underline text-sm">View all</Link>
            </div>

            <div v-if="recentTasks.length === 0" class="px-6 pb-6 text-gray-500">
                No tasks yet.
                <Link href="/tasks/create" class="text-blue-600 hover:underline">Create your first task</Link>
            </div>

            <table v-else class="min-w-full divide-y divide-gray-200">
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="task in recentTasks" :key="task.id">
                        <td class="px-6 py-3">
                            <Link :href="`/tasks/${task.id}/edit`" class="text-gray-900 hover:text-blue-600">
                                {{ task.title }}
                            </Link>
                        </td>
                        <td class="px-6 py-3">
                            <span :class="statusBadgeClass(task.status)"
                                  class="px-2 py-1 rounded-full text-xs font-medium">
                                {{ task.status.replace('_', ' ') }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-gray-500 text-sm">{{ task.due_date ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
