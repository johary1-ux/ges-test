<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CustomerForm from './Partials/CustomerForm.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Nouveau client" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Nouveau client
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <CustomerForm />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
