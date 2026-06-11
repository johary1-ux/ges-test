<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    product: Object,
});

const showModal = ref(false);

const form = useForm({
    type: 'in',
    quantity: 1,
    reason: '',
});

const openModal = (type) => {
    form.reset();
    form.type = type;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.clearErrors();
};

const submit = () => {
    form.post(route('products.stock.store', props.product.id), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
};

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
    <Head :title="product.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ product.name }}
                </h2>
                <div class="flex gap-2">
                    <Link
                        :href="route('products.edit', product.id)"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                    >
                        Éditer
                    </Link>
                    <Link
                        :href="route('products.index')"
                        class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50"
                    >
                        Retour
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <!-- Carte détail + stock -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <div class="rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
                        <h3 class="mb-4 text-lg font-medium text-gray-900">
                            Informations
                        </h3>
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs uppercase text-gray-500">SKU</dt>
                                <dd class="text-sm text-gray-900">{{ product.sku }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Catégorie</dt>
                                <dd class="text-sm text-gray-900">{{ product.category?.name ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Prix</dt>
                                <dd class="text-sm text-gray-900">{{ formatPrice(product.price) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Statut</dt>
                                <dd><StatusBadge :active="product.is_active" /></dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs uppercase text-gray-500">Description</dt>
                                <dd class="text-sm text-gray-900">{{ product.description || '—' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Encart stock -->
                    <div class="rounded-lg bg-white p-6 shadow-sm">
                        <h3 class="mb-2 text-lg font-medium text-gray-900">Stock</h3>
                        <p
                            class="text-4xl font-bold"
                            :class="product.is_low_stock ? 'text-red-600' : 'text-gray-900'"
                        >
                            {{ product.stock }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Seuil d'alerte : {{ product.low_stock_threshold }}
                        </p>
                        <p
                            v-if="product.is_low_stock"
                            class="mt-2 rounded bg-red-50 px-2 py-1 text-xs text-red-700"
                        >
                            ⚠️ Stock sous le seuil d'alerte
                        </p>
                        <div class="mt-4 flex gap-2">
                            <button
                                @click="openModal('in')"
                                class="flex-1 rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700"
                            >
                                + Entrée
                            </button>
                            <button
                                @click="openModal('out')"
                                class="flex-1 rounded-md bg-orange-600 px-3 py-2 text-sm font-medium text-white hover:bg-orange-700"
                            >
                                − Sortie
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Historique des mouvements -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <h3 class="border-b border-gray-100 px-6 py-4 text-lg font-medium text-gray-900">
                        Historique des mouvements de stock
                    </h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Type</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Quantité</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Stock après</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Motif</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Par</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="movement in product.stock_movements"
                                :key="movement.id"
                            >
                                <td class="whitespace-nowrap px-6 py-3 text-sm text-gray-500">{{ formatDate(movement.created_at) }}</td>
                                <td class="px-6 py-3 text-sm">
                                    <span
                                        class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="movement.type === 'in' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800'"
                                    >
                                        {{ movement.type === 'in' ? 'Entrée' : 'Sortie' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right text-sm font-medium" :class="movement.type === 'in' ? 'text-green-700' : 'text-orange-700'">
                                    {{ movement.type === 'in' ? '+' : '−' }}{{ movement.quantity }}
                                </td>
                                <td class="px-6 py-3 text-right text-sm text-gray-700">{{ movement.stock_after }}</td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ movement.reason || '—' }}</td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ movement.user?.name ?? 'Système' }}</td>
                            </tr>
                            <tr v-if="product.stock_movements.length === 0">
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                    Aucun mouvement de stock enregistré.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal ajustement de stock -->
        <Modal :show="showModal" @close="closeModal">
            <form @submit.prevent="submit" class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ form.type === 'in' ? 'Entrée de stock' : 'Sortie de stock' }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Stock actuel : <strong>{{ product.stock }}</strong>
                </p>

                <div class="mt-4">
                    <InputLabel for="quantity" value="Quantité *" />
                    <TextInput
                        id="quantity"
                        v-model="form.quantity"
                        type="number"
                        min="1"
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError :message="form.errors.quantity" class="mt-1" />
                </div>

                <div class="mt-4">
                    <InputLabel for="reason" value="Motif (optionnel)" />
                    <TextInput
                        id="reason"
                        v-model="form.reason"
                        type="text"
                        class="mt-1 block w-full"
                        placeholder="Ex : Réapprovisionnement, Vente, Inventaire…"
                    />
                    <InputError :message="form.errors.reason" class="mt-1" />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <SecondaryButton @click="closeModal">Annuler</SecondaryButton>
                    <PrimaryButton :disabled="form.processing">
                        Valider
                    </PrimaryButton>
                </div>
            </form>
        </Modal>
    </AuthenticatedLayout>
</template>
