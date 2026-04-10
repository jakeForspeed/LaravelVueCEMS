<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Employees', href: '/employees' },
    { title: 'Show', href: '#' },
];

interface Employee {
    id: number;
    user: { name: string; email: string };
    position: { name: string; department: { name: string } };
    manager: { user: { name: string } } | null;
    salary: number;
    hire_date: string;
    subordinates: { id: number; user: { name: string } }[];
}

defineProps<{ employee: Employee }>();
</script>

<template>
  <Head title="Employee Details" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 max-w-3xl space-y-4">
      <h2 class="text-xl font-bold">{{ employee.user.name }}</h2>
      <p><strong>Email:</strong> {{ employee.user.email }}</p>
      <p><strong>Department:</strong> {{ employee.position.department.name }}</p>
      <p><strong>Position:</strong> {{ employee.position.name }}</p>
      <p><strong>Manager:</strong> {{ employee.manager?.user.name ?? '-' }}</p>
      <p><strong>Salary:</strong> {{ employee.salary }}</p>
      <p><strong>Hire Date:</strong> {{ employee.hire_date }}</p>

      <div v-if="employee.subordinates.length">
        <h3 class="font-bold mt-4">Subordinates</h3>
        <ul>
          <li v-for="sub in employee.subordinates" :key="sub.id">
            {{ sub.user.name }}
          </li>
        </ul>
      </div>
    </div>
  </AppLayout>
</template>
