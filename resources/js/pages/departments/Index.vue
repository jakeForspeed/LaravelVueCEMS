<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Link, router } from '@inertiajs/vue3';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Departments',
        href: '/departments',
    },
];


interface Department {
    id: number;
    name: string;
    description: string;
}

defineProps<{
    departments: Department[];
}>();

const show = () => {
    // Implement the logic to show department details
    console.log('Showing department details...');
};

</script>
<template>
    <Head title="Departments" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

            <div>
            <div class="p-6">
            <div class="flex justify-between mb-4">
                <h2 class="text-xl font-bold">Departments</h2>

                <a href="/departments/create"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Create Department
                </a>

            </div>

            <table class="w-full border">

                <thead class="bg-gray-100">
                    <tr class="text-left">
                        <th class="p-2 border">ID</th>
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Description</th>
                        <th class="p-2 border">Actions</th>
                    </tr>
                </thead>

                <tbody>


                     <tr v-for="department in departments" :key="department.id">
                        <td class="p-2 border">{{ department.id }}</td>

                        <td class="p-2 border">{{ department.name }}</td>

                        <td class="p-2 border">{{ department.description }} </td>

                        <td class="p-2 border space-x-2">

                            <a href="#"
                            class="text-blue-600">
                            Edit
                            </a>
                            |
                            <Link :href="`/departments/${department.id}`" class="text-red-600">
                            Show
                            </Link>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>



        </div>


        </div>
    </AppLayout>
</template>
