<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { useForm } from '@inertiajs/vue3';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Departments/Create',
        href: '/departments/create',
    },
];

const form = useForm({
    name: '',
    description: '',
});

const submit = () => {

    form.post('/departments', {
        onSuccess: () => {
            form.reset();
        },
    });

};


</script>

<template>
<Head title="Departments" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="p-6 max-w-xl">
            <h2 class="text-xl font-bold mb-4">Create Department</h2>
            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block mb-1">Name</label>
                    <input type="text"
                        v-model="form.name"
                        class="w-full border p-2 rounded">
                    <!-- @error('name')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror -->
                </div>
                <div class="mb-4">
                    <label class="block mb-1">Description</label>
                    <textarea v-model="form.description" class="w-full border p-2 rounded"></textarea>
                </div>
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded">
                    Save
                </button>
            </form>

        </div>

        </div>
    </AppLayout>

</template>
