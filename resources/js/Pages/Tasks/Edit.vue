<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';

const props = defineProps({
    task: Object,
});

const form = useForm({
    title: props.task.title,
    description: props.task.description ?? '',
    status: props.task.status,
    due_date: props.task.due_date ?? '',
});

function submit() {
    form.put(`/tasks/${props.task.id}`);
}
</script>

<template>
    <AppLayout>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Task</h2>

        <form @submit.prevent="submit" class="bg-white rounded-lg shadow p-6 max-w-lg space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input id="title" v-model="form.title" type="text"
                       class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <div v-if="form.errors.title" class="text-red-600 text-sm mt-1">{{ form.errors.title }}</div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" v-model="form.description" rows="3"
                          class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                <div v-if="form.errors.description" class="text-red-600 text-sm mt-1">{{ form.errors.description }}</div>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" v-model="form.status"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                <div v-if="form.errors.status" class="text-red-600 text-sm mt-1">{{ form.errors.status }}</div>
            </div>

            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                <input id="due_date" v-model="form.due_date" type="date"
                       class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <div v-if="form.errors.due_date" class="text-red-600 text-sm mt-1">{{ form.errors.due_date }}</div>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" :disabled="form.processing"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-50">
                    Update Task
                </button>
                <Link href="/tasks" class="text-gray-600 hover:text-gray-900">Cancel</Link>
            </div>
        </form>
    </AppLayout>
</template>
