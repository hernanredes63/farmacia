<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';

defineProps({
    categorias: Array,
});

const form = useForm({
    nombre: '',
    descripcion: '',
});

const submit = () => {
    form.post(route('categorias.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Categorías" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorías de Medicamentos</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Formulario -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <form @submit.prevent="submit" class="flex flex-col gap-4 max-w-md">
                        <div>
                            <InputLabel for="nombre" value="Nombre de la categoría" />
                            <TextInput id="nombre" type="text" class="mt-1 block w-full" v-model="form.nombre" required autofocus />
                            <InputError class="mt-2" :message="form.errors.nombre" />
                        </div>
                        <div>
                            <InputLabel for="descripcion" value="Descripción (opcional)" />
                            <TextInput id="descripcion" type="text" class="mt-1 block w-full" v-model="form.descripcion" />
                            <InputError class="mt-2" :message="form.errors.descripcion" />
                        </div>
                        <div>
                            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Guardar Categoría
                            </PrimaryButton>
                        </div>
                    </form>
                </div>

                <!-- Tabla de Categorías -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600">Nombre</th>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600">Descripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="categoria in categorias" :key="categoria.id" class="hover:bg-gray-50">
                                    <td class="border-b p-3">{{ categoria.nombre }}</td>
                                    <td class="border-b p-3">{{ categoria.descripcion || '-' }}</td>
                                </tr>
                                <tr v-if="categorias.length === 0">
                                    <td colspan="2" class="border-b p-3 text-center text-gray-500">No hay categorías registradas aún.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>