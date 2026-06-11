<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        default: null,
    },
});

const isEdit = Boolean(props.category);

const form = useForm({
    name: props.category?.name ?? '',
    description: props.category?.description ?? '',
});

const submit = () => {
    if (isEdit) {
        form.put(route('categories.update', props.category.id));
    } else {
        form.post(route('categories.store'));
    }
};
</script>

<template>
    <form
        @submit.prevent="submit"
        class="space-y-6 rounded-lg bg-white p-6 shadow-sm"
    >
        <div>
            <InputLabel for="name" value="Nom de la catégorie *" />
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
            <InputLabel for="description" value="Description" />
            <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
            <InputError :message="form.errors.description" class="mt-1" />
        </div>

        <div class="flex items-center gap-3">
            <PrimaryButton :disabled="form.processing">
                {{ isEdit ? 'Mettre à jour' : 'Créer la catégorie' }}
            </PrimaryButton>
            <Link
                :href="route('categories.index')"
                class="text-sm text-gray-600 hover:text-gray-900"
            >
                Annuler
            </Link>
        </div>
    </form>
</template>
