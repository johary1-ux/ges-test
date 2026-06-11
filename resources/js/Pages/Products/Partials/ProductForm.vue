<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const isEdit = Boolean(props.product);

const form = useForm({
    name: props.product?.name ?? '',
    sku: props.product?.sku ?? '',
    category_id: props.product?.category_id ?? '',
    description: props.product?.description ?? '',
    price: props.product?.price ?? '',
    stock: props.product?.stock ?? 0,
    low_stock_threshold: props.product?.low_stock_threshold ?? 5,
    is_active: props.product?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.put(route('products.update', props.product.id));
    } else {
        form.post(route('products.store'));
    }
};
</script>

<template>
    <form
        @submit.prevent="submit"
        class="space-y-6 rounded-lg bg-white p-6 shadow-sm"
    >
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <InputLabel for="name" value="Nom du produit *" />
                <TextInput
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.name" class="mt-1" />
            </div>

            <div>
                <InputLabel for="sku" value="SKU (référence) *" />
                <TextInput
                    id="sku"
                    v-model="form.sku"
                    type="text"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.sku" class="mt-1" />
            </div>

            <div>
                <InputLabel for="category" value="Catégorie" />
                <select
                    id="category"
                    v-model="form.category_id"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">— Sans catégorie —</option>
                    <option
                        v-for="cat in categories"
                        :key="cat.id"
                        :value="cat.id"
                    >
                        {{ cat.name }}
                    </option>
                </select>
                <InputError :message="form.errors.category_id" class="mt-1" />
            </div>

            <div>
                <InputLabel for="price" value="Prix (€) *" />
                <TextInput
                    id="price"
                    v-model="form.price"
                    type="number"
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.price" class="mt-1" />
            </div>

            <div>
                <InputLabel for="stock" value="Stock initial *" />
                <TextInput
                    id="stock"
                    v-model="form.stock"
                    type="number"
                    min="0"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.stock" class="mt-1" />
                <p v-if="isEdit" class="mt-1 text-xs text-gray-500">
                    Astuce : pour les entrées/sorties courantes, utilisez plutôt
                    l'ajustement de stock depuis la fiche produit.
                </p>
            </div>

            <div>
                <InputLabel for="threshold" value="Seuil d'alerte stock bas *" />
                <TextInput
                    id="threshold"
                    v-model="form.low_stock_threshold"
                    type="number"
                    min="0"
                    class="mt-1 block w-full"
                    required
                />
                <InputError
                    :message="form.errors.low_stock_threshold"
                    class="mt-1"
                />
            </div>
        </div>

        <div>
            <InputLabel for="description" value="Description" />
            <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
            <InputError :message="form.errors.description" class="mt-1" />
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input
                v-model="form.is_active"
                type="checkbox"
                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
            />
            Produit actif
        </label>

        <div class="flex items-center gap-3">
            <PrimaryButton :disabled="form.processing">
                {{ isEdit ? 'Mettre à jour' : 'Créer le produit' }}
            </PrimaryButton>
            <Link
                :href="route('products.index')"
                class="text-sm text-gray-600 hover:text-gray-900"
            >
                Annuler
            </Link>
        </div>
    </form>
</template>
