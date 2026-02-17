<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 py-4 flex items-center gap-6">
                <h1 class="text-xl font-bold text-gray-900">Laravel + Vue + Inertia</h1>
                <Link href="/" class="text-gray-600 hover:text-gray-900">Home</Link>
                <Link href="/tasks" class="text-gray-600 hover:text-gray-900">Tasks</Link>
            </div>
        </nav>
        <main class="max-w-7xl mx-auto px-4 py-8">
            <slot />
        </main>
    </div>
</template>
