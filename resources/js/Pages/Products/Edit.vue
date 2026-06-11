<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProductForm from './Partials/ProductForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    product: Object,
    categories: Array,
});
</script>

<template>
    <Head title="Modifier le produit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Modifier : {{ product.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <ProductForm :product="product" :categories="categories" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
