<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Link, router, useForm } from '@inertiajs/vue3';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Positions/Create',
        href: '/positions',
    },
];

interface Department {
    id: number;
    name: string;
}

const form = useForm({
    department_id: null as number | null,
    name: '',
    base_salary: null as number | null,
});

defineProps<{
    departments: Department[];
}>();

const submit = () => {
    form.post('/positions', {
        onSuccess: () => {
            form.reset();
        },
    });
};

</script>

<template>
<Head title="Positions" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

            <div class="p-6 max-w-xl">

                <h2 class="text-xl font-bold mb-4">Create Position</h2>

                <form @submit.prevent="submit">

                    <div class="mb-3">
                        <label>Department</label>

                        <select
                        v-model.number="form.department_id"
                        class="w-full border p-2 rounded"
                        >
                        <option value="">Select Department</option>

                        <option
                            v-for="department in departments"
                            :key="department.id"
                            :value="department.id"
                        >
                            {{ department.name }}
                        </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Position Name</label>

                        <input type="text"
                            v-model="form.name"
                            class="w-full border p-2 rounded" />
                    </div>

                    <div class="mb-3">
                        <label>Base Salary</label>

                        <input type="number"
                            v-model="form.base_salary"
                            class="w-full border p-2 rounded" />
                    </div>

                    <button class="bg-green-600 text-white px-4 py-2 rounded">
                        Save
                    </button>

                </form>

            </div>


        </div>
    </AppLayout>

</template>

