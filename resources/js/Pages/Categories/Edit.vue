<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CategoryForm from './Partials/CategoryForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    category: Object,
});
</script>

<template>
    <Head title="Modifier la catégorie" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Modifier : {{ category.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <CategoryForm :category="category" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
