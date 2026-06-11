<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    low_stock_products: Array,
    recent_movements: Array,
});

const formatPrice = (value) =>
    new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(value);

const formatDate = (value) =>
    new Date(value).toLocaleString('fr-FR', {
        dateStyle: 'short',
        timeStyle: 'short',
    });
</script>

<template>
    <Head title="Tableau de bord" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Tableau de bord
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <!-- KPIs -->
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    <div class="rounded-lg bg-white p-5 shadow-sm">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Produits</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.products }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ stats.active_products }} actifs</p>
                    </div>
                    <div class="rounded-lg bg-white p-5 shadow-sm">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Valeur du stock</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">{{ formatPrice(stats.stock_value) }}</p>
                    </div>
                    <div class="rounded-lg bg-white p-5 shadow-sm">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Clients</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.customers }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ stats.categories }} catégories</p>
                    </div>
                    <div
                        class="rounded-lg p-5 shadow-sm"
                        :class="stats.low_stock > 0 ? 'bg-red-50' : 'bg-white'"
                    >
                        <p class="text-xs uppercase tracking-wider text-gray-500">Alertes stock bas</p>
                        <p
                            class="mt-1 text-3xl font-bold"
                            :class="stats.low_stock > 0 ? 'text-red-600' : 'text-gray-900'"
                        >
                            {{ stats.low_stock }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Produits en alerte -->
                    <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                        <h3 class="border-b border-gray-100 px-6 py-4 font-medium text-gray-900">
                            ⚠️ Produits à réapprovisionner
                        </h3>
                        <ul class="divide-y divide-gray-100">
                            <li
                                v-for="product in low_stock_products"
                                :key="product.id"
                                class="flex items-center justify-between px-6 py-3"
                            >
                                <div>
                                    <Link
                                        :href="route('products.show', product.id)"
                                        class="text-sm font-medium text-gray-900 hover:text-indigo-600"
                                    >
                                        {{ product.name }}
                                    </Link>
                                    <p class="text-xs text-gray-500">
                                        {{ product.category?.name ?? 'Sans catégorie' }} · {{ product.sku }}
                                    </p>
                                </div>
                                <span class="text-sm font-semibold text-red-600">
                                    {{ product.stock }} / {{ product.low_stock_threshold }}
                                </span>
                            </li>
                            <li
                                v-if="low_stock_products.length === 0"
                                class="px-6 py-6 text-center text-sm text-gray-500"
                            >
                                Aucune alerte de stock 🎉
                            </li>
                        </ul>
                    </div>

                    <!-- Derniers mouvements -->
                    <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                        <h3 class="border-b border-gray-100 px-6 py-4 font-medium text-gray-900">
                            Derniers mouvements de stock
                        </h3>
                        <ul class="divide-y divide-gray-100">
                            <li
                                v-for="movement in recent_movements"
                                :key="movement.id"
                                class="flex items-center justify-between px-6 py-3"
                            >
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ movement.product?.name ?? 'Produit supprimé' }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ formatDate(movement.created_at) }}</p>
                                </div>
                                <span
                                    class="text-sm font-semibold"
                                    :class="movement.type === 'in' ? 'text-green-600' : 'text-orange-600'"
                                >
                                    {{ movement.type === 'in' ? '+' : '−' }}{{ movement.quantity }}
                                </span>
                            </li>
                            <li
                                v-if="recent_movements.length === 0"
                                class="px-6 py-6 text-center text-sm text-gray-500"
                            >
                                Aucun mouvement enregistré.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
