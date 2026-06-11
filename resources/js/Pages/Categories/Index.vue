<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    categories: Object,
    filters: Object,
});

const search = ref(props.filters.search ?? '');

let timeout = null;
watch(search, () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(
            route('categories.index'),
            { search: search.value || undefined },
            { preserveState: true, replace: true },
        );
    }, 300);
});

const destroy = (category) => {
    if (confirm(`Supprimer la catégorie « ${category.name} » ?`)) {
        router.delete(route('categories.destroy', category.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Catégories" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Catégories
                </h2>
                <Link
                    :href="route('categories.create')"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Nouvelle catégorie
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl space-y-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Rechercher une catégorie…"
                        class="w-64 rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Slug</th>
                                <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Produits</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="category in categories.data"
                                :key="category.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ category.name }}</td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ category.slug }}</td>
                                <td class="px-6 py-3 text-center text-sm text-gray-700">{{ category.products_count }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-right text-sm">
                                    <Link
                                        :href="route('categories.edit', category.id)"
                                        class="text-indigo-600 hover:text-indigo-900"
                                    >
                                        Éditer
                                    </Link>
                                    <button
                                        @click="destroy(category)"
                                        class="ms-3 text-red-600 hover:text-red-900"
                                    >
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="categories.data.length === 0">
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                    Aucune catégorie trouvée.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination :links="categories.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
