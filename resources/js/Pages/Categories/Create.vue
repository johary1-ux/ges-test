<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CategoryForm from './Partials/CategoryForm.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Nouvelle catégorie" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Nouvelle catégorie
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <CategoryForm />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
