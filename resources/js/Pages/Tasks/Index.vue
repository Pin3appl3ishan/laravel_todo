<script setup>
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';

defineProps({
    tasks: Array,
});

function deleteTask(id) {
    if (confirm('Are you sure you want to delete this task?')) {
        router.delete(`/tasks/${id}`);
    }
}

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
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Tasks</h2>
            <Link href="/tasks/create"
                  class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Create Task
            </Link>
        </div>

        <div v-if="tasks.length === 0" class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            No tasks yet. Create your first task!
        </div>

        <div v-else class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="task in tasks" :key="task.id">
                        <td class="px-6 py-4">
                            <div class="text-gray-900 font-medium">{{ task.title }}</div>
                            <div v-if="task.description" class="text-gray-500 text-sm mt-1">{{ task.description }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span :class="statusBadgeClass(task.status)"
                                  class="px-2 py-1 rounded-full text-xs font-medium">
                                {{ task.status.replace('_', ' ') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ task.due_date ?? '-' }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <Link :href="`/tasks/${task.id}/edit`"
                                  class="text-blue-600 hover:underline">Edit</Link>
                            <button @click="deleteTask(task.id)"
                                    class="text-red-600 hover:underline">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
