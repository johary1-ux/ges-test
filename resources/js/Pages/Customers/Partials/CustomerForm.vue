<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    customer: {
        type: Object,
        default: null,
    },
});

const isEdit = Boolean(props.customer);

const form = useForm({
    name: props.customer?.name ?? '',
    email: props.customer?.email ?? '',
    phone: props.customer?.phone ?? '',
    company: props.customer?.company ?? '',
    address: props.customer?.address ?? '',
    city: props.customer?.city ?? '',
    postal_code: props.customer?.postal_code ?? '',
    is_active: props.customer?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.put(route('customers.update', props.customer.id));
    } else {
        form.post(route('customers.store'));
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
                <InputLabel for="name" value="Nom *" />
                <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required />
                <InputError :message="form.errors.name" class="mt-1" />
            </div>

            <div>
                <InputLabel for="email" value="Email *" />
                <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" required />
                <InputError :message="form.errors.email" class="mt-1" />
            </div>

            <div>
                <InputLabel for="phone" value="Téléphone" />
                <TextInput id="phone" v-model="form.phone" type="text" class="mt-1 block w-full" />
                <InputError :message="form.errors.phone" class="mt-1" />
            </div>

            <div>
                <InputLabel for="company" value="Société" />
                <TextInput id="company" v-model="form.company" type="text" class="mt-1 block w-full" />
                <InputError :message="form.errors.company" class="mt-1" />
            </div>

            <div class="sm:col-span-2">
                <InputLabel for="address" value="Adresse" />
                <TextInput id="address" v-model="form.address" type="text" class="mt-1 block w-full" />
                <InputError :message="form.errors.address" class="mt-1" />
            </div>

            <div>
                <InputLabel for="city" value="Ville" />
                <TextInput id="city" v-model="form.city" type="text" class="mt-1 block w-full" />
                <InputError :message="form.errors.city" class="mt-1" />
            </div>

            <div>
                <InputLabel for="postal_code" value="Code postal" />
                <TextInput id="postal_code" v-model="form.postal_code" type="text" class="mt-1 block w-full" />
                <InputError :message="form.errors.postal_code" class="mt-1" />
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input
                v-model="form.is_active"
                type="checkbox"
                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
            />
            Client actif
        </label>

        <div class="flex items-center gap-3">
            <PrimaryButton :disabled="form.processing">
                {{ isEdit ? 'Mettre à jour' : 'Créer le client' }}
            </PrimaryButton>
            <Link
                :href="route('customers.index')"
                class="text-sm text-gray-600 hover:text-gray-900"
            >
                Annuler
            </Link>
        </div>
    </form>
</template>
