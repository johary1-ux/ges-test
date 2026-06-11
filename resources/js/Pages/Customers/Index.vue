<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    customers: Object,
    filters: Object,
});

const search = ref(props.filters.search ?? '');

let timeout = null;
watch(search, () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(
            route('customers.index'),
            { search: search.value || undefined },
            { preserveState: true, replace: true },
        );
    }, 300);
});

const destroy = (customer) => {
    if (confirm(`Supprimer le client « ${customer.name} » ?`)) {
        router.delete(route('customers.destroy', customer.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Clients" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Clients
                </h2>
                <Link
                    :href="route('customers.create')"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Nouveau client
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Rechercher (nom, email, société)…"
                        class="w-72 rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Société</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Ville</th>
                                <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Statut</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="customer in customers.data"
                                :key="customer.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ customer.name }}</td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ customer.email }}</td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ customer.company || '—' }}</td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ customer.city || '—' }}</td>
                                <td class="px-6 py-3 text-center">
                                    <StatusBadge :active="customer.is_active" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-3 text-right text-sm">
                                    <Link
                                        :href="route('customers.edit', customer.id)"
                                        class="text-indigo-600 hover:text-indigo-900"
                                    >
                                        Éditer
                                    </Link>
                                    <button
                                        @click="destroy(customer)"
                                        class="ms-3 text-red-600 hover:text-red-900"
                                    >
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="customers.data.length === 0">
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                    Aucun client trouvé.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination :links="customers.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
