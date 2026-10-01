<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Checkbox from '@/Components/Checkbox.vue';

defineProps({
    medicamentos: Array,
    categorias: Array,
});

const form = useForm({
    categoria_id: '',
    nombre_comercial: '',
    nombre_generico: '',
    presentacion: '',
    requiere_receta: false,
});

const submit = () => {
    form.post(route('medicamentos.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Medicamentos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catálogo de Medicamentos</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Formulario -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="categoria_id" value="Categoría" />
                            <select id="categoria_id" v-model="form.categoria_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="" disabled>Seleccione una categoría...</option>
                                <option v-for="categoria in categorias" :key="categoria.id" :value="categoria.id">
                                    {{ categoria.nombre }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.categoria_id" />
                        </div>

                        <div>
                            <InputLabel for="nombre_comercial" value="Nombre Comercial (Ej: Tylenol)" />
                            <TextInput id="nombre_comercial" type="text" class="mt-1 block w-full" v-model="form.nombre_comercial" required />
                            <InputError class="mt-2" :message="form.errors.nombre_comercial" />
                        </div>

                        <div>
                            <InputLabel for="nombre_generico" value="Nombre Genérico (Ej: Paracetamol)" />
                            <TextInput id="nombre_generico" type="text" class="mt-1 block w-full" v-model="form.nombre_generico" required />
                            <InputError class="mt-2" :message="form.errors.nombre_generico" />
                        </div>

                        <div>
                            <InputLabel for="presentacion" value="Presentación (Ej: Caja 20 comp. 500mg)" />
                            <TextInput id="presentacion" type="text" class="mt-1 block w-full" v-model="form.presentacion" required />
                            <InputError class="mt-2" :message="form.errors.presentacion" />
                        </div>

                        <div class="md:col-span-2 flex items-center mt-4">
                            <Checkbox id="requiere_receta" v-model:checked="form.requiere_receta" />
                            <span class="ml-2 text-sm text-gray-600">Requiere receta médica para su venta</span>
                        </div>

                        <div class="md:col-span-2 mt-4">
                            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Guardar Medicamento
                            </PrimaryButton>
                        </div>
                    </form>
                </div>

                <!-- Tabla de Medicamentos -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600">Nombre Comercial</th>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600">Nombre Genérico</th>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600">Categoría</th>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600">Presentación</th>
                                    <th class="border-b-2 p-3 font-semibold text-gray-600 text-center">Receta</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="medicamento in medicamentos" :key="medicamento.id" class="hover:bg-gray-50">
                                    <td class="border-b p-3 font-medium">{{ medicamento.nombre_comercial }}</td>
                                    <td class="border-b p-3 text-gray-600">{{ medicamento.nombre_generico }}</td>
                                    <td class="border-b p-3">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                            {{ medicamento.categoria.nombre }}
                                        </span>
                                    </td>
                                    <td class="border-b p-3 text-sm">{{ medicamento.presentacion }}</td>
                                    <td class="border-b p-3 text-center">
                                        <span v-if="medicamento.requiere_receta" class="text-red-500 font-bold" title="Requiere Receta">Rx</span>
                                        <span v-else class="text-green-500" title="Venta Libre">Libre</span>
                                    </td>
                                </tr>
                                <tr v-if="medicamentos.length === 0">
                                    <td colspan="5" class="border-b p-3 text-center text-gray-500">No hay medicamentos en el catálogo.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>