<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
});

const search = ref(props.filters.search ?? '');
const category = ref(props.filters.category ?? '');
const lowStock = ref(Boolean(props.filters.low_stock));

let timeout = null;
const applyFilters = () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(
            route('products.index'),
            {
                search: search.value || undefined,
                category: category.value || undefined,
                low_stock: lowStock.value ? 1 : undefined,
            },
            { preserveState: true, replace: true },
        );
    }, 300);
};

watch([search, category, lowStock], applyFilters);

const formatPrice = (value) =>
    new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(value);

const destroy = (product) => {
    if (confirm(`Supprimer le produit « ${product.name} » ?`)) {
        router.delete(route('products.destroy', product.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Produits" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Produits
                </h2>
                <Link
                    :href="route('products.create')"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Nouveau produit
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <!-- Filtres -->
                <div
                    class="flex flex-wrap items-center gap-3 rounded-lg bg-white p-4 shadow-sm"
                >
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Rechercher (nom ou SKU)…"
                        class="w-64 rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <select
                        v-model="category"
                        class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Toutes les catégories</option>
                        <option
                            v-for="cat in categories"
                            :key="cat.id"
                            :value="cat.id"
                        >
                            {{ cat.name }}
                        </option>
                    </select>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input
                            v-model="lowStock"
                            type="checkbox"
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        />
                        Stock bas uniquement
                    </label>
                </div>

                <!-- Tableau -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">SKU</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nom</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Catégorie</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Prix</th>
                                <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Stock</th>
                                <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="product in products.data"
                                :key="product.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">{{ product.sku }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    <Link
                                        :href="route('products.show', product.id)"
                                        class="hover:text-indigo-600"
                                    >
                                        {{ product.name }}
                                    </Link>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500">
                                    {{ product.category?.name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-gray-700">
                                    {{ formatPrice(product.price) }}
                                </td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <span
                                        class="inline-flex items-center gap-1 font-medium"
                                        :class="product.is_low_stock ? 'text-red-600' : 'text-gray-700'"
                                    >
                                        {{ product.stock }}
                                        <span
                                            v-if="product.is_low_stock"
                                            title="Stock sous le seuil d'alerte"
                                        >⚠️</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <StatusBadge :active="product.is_active" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                    <Link
                                        :href="route('products.show', product.id)"
                                        class="text-gray-600 hover:text-indigo-600"
                                    >
                                        Voir
                                    </Link>
                                    <Link
                                        :href="route('products.edit', product.id)"
                                        class="ms-3 text-indigo-600 hover:text-indigo-900"
                                    >
                                        Éditer
                                    </Link>
                                    <button
                                        @click="destroy(product)"
                                        class="ms-3 text-red-600 hover:text-red-900"
                                    >
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="products.data.length === 0">
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">
                                    Aucun produit trouvé.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination :links="products.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
