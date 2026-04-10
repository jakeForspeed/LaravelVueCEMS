<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Employees', href: '/employees' },
    { title: 'Edit', href: '#' },
];

// ✅ Define props and destructure them
const {
    employee,
    roles,
    departments,
    positions: initialPositions,
    managers: initialManagers
} = defineProps<{
    employee: any,
    roles: { id: number; name: string }[],
    departments: { id: number; name: string }[],
    positions: { id: number; name: string; base_salary: number }[],
    managers: { id: number; user: { name: string }; id: number }[],
}>();

// Reactive Inertia form with pre-filled values
const form = useForm({
    name: employee.user.name,
    email: employee.user.email,
    role: employee.user.roles?.[0] ?? '',
    department_id: employee.position?.department?.id ?? '',
    position_id: employee.position?.id ?? '',
    manager_id: employee.manager?.id ?? '',
    salary: employee.salary ?? '',
    hire_date: employee.hire_date ?? '',
    positions: initialPositions,
    managers: initialManagers,
});

// 🔹 Update positions and managers when department changes
const updateDepartment = async () => {
    form.position_id = '';
    form.manager_id = '';

    if (!form.department_id) {
        form.positions = [];
        form.managers = [];
        return;
    }

    // Fetch positions by department
    const positionsRes = await fetch(`/api/departments/${form.department_id}/positions`);
    form.positions = await positionsRes.json();

    // Fetch managers by department
    const managersRes = await fetch(`/api/departments/${form.department_id}/managers`);
    form.managers = await managersRes.json();
};

// 🔹 Auto-fill salary when position changes
const updatePosition = () => {
    const selected = form.positions.find((p: any) => p.id == form.position_id);
    if (selected) form.salary = selected.base_salary ?? 0;
};

// 🔹 Submit form
const submit = () => {
    form.put(`/employees/${employee.id}`, {
        onSuccess: () => {
            router.visit('/employees'); // Redirect to employee index
        },
    });
};
</script>

<template>
<Head title="Edit Employee" />
<AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 max-w-xl space-y-4">
        <h2 class="text-xl font-bold mb-4">Edit Employee</h2>

        <form @submit.prevent="submit">

            <!-- Name -->
            <div class="mb-3">
                <label>Name</label>
                <input type="text" v-model="form.name" class="w-full border p-2 rounded" />
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label>Email</label>
                <input type="email" v-model="form.email" class="w-full border p-2 rounded" />
            </div>

            <!-- Role -->
            <div class="mb-3">
                <label>Role</label>
                <select v-model="form.role" class="w-full border p-2 rounded">
                    <option value="">Select Role</option>
                    <option v-for="r in roles" :key="r.id" :value="r.name">{{ r.name }}</option>
                </select>
            </div>

            <!-- Department -->
            <div class="mb-3">
                <label>Department</label>
                <select v-model="form.department_id" @change="updateDepartment" class="w-full border p-2 rounded">
                    <option value="">Select Department</option>
                    <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                </select>
            </div>

            <!-- Manager -->
            <div class="mb-3">
                <label>Manager</label>
                <select v-model="form.manager_id" class="w-full border p-2 rounded">
                    <option value="">No Manager</option>
                    <option v-for="m in form.managers" :key="m.id" :value="m.id">{{ m.user.name }}</option>
                </select>
            </div>

            <!-- Position -->
            <div class="mb-3">
                <label>Position</label>
                <select v-model="form.position_id" @change="updatePosition" class="w-full border p-2 rounded">
                    <option value="">Select Position</option>
                    <option v-for="p in form.positions" :key="p.id" :value="p.id">{{ p.name }}</option>
                </select>
            </div>

            <!-- Salary -->
            <div class="mb-3">
                <label>Salary</label>
                <input type="number" v-model="form.salary" class="w-full border p-2 rounded" />
            </div>

            <!-- Hire Date -->
            <div class="mb-3">
                <label>Hire Date</label>
                <input type="date" v-model="form.hire_date" class="w-full border p-2 rounded" />
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</AppLayout>
</template>
