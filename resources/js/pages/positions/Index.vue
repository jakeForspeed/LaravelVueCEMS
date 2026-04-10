<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Link, router } from '@inertiajs/vue3';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Positions',
        href: '/positions',
    },
];

interface Position {
    id: number;
    name: string;
    department: {
        name: string;
    };
    base_salary: number;
}

defineProps<{
    positions: Position[];
}>();


</script>

<template>

    <Head title="Positions" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div>
            <div class="p-6">
                <div class="flex justify-between mb-4">
                    <h2 class="text-xl font-bold">Positions</h2>

                    <a href="/positions/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Create Position
                    </a>

                </div>
            </div>

            <table class="w-full border">

                <thead class="bg-gray-100">
                    <tr class="text-left">
                        <th class="p-2 border">ID</th>
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Department</th>
                        <th class="p-2 border">Base Salary</th>
                        <th class="p-2 border">Actions</th>
                    </tr>
                </thead>

                <tbody>


                     <tr v-for="position in positions" :key="position.id">
                        <td class="p-2 border">{{ position.id }}</td>

                        <td class="p-2 border">{{ position.name }}</td>

                        <td class="p-2 border">{{ position.department.name }}</td>

                        <td class="p-2 border">{{ position.base_salary }} </td>

                        <td class="p-2 border space-x-2">

                            <a href="#"
                            class="text-blue-600">
                            Edit
                            </a>
                            |
                            <Link :href="`/positions/${position.id}`" class="text-red-600">
                            Show
                            </Link>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>
        </div>
    </AppLayout>

</template>
