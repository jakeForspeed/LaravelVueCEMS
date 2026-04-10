<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Departments/Show',
        href: '/departments/show/:id',
    },
];



// ✅ Add proper interfaces
interface User {
  id: number
  name: string
}

interface Employee {
  id: number
  employee_number: string
  user: User
}

interface Position {
  id: number
  name: string
  employees: Employee[]
}

interface Department {
  id: number
  name: string
  description: string
  positions: Position[]
}

// ✅ Update props
defineProps<{
  department: Department
}>()

</script>
<template>
<Head title="Departments" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

<!-- ✅ Department Info -->
      <div class="p-4 border rounded-lg">
        <h1 class="text-2xl font-bold">{{ department.name }}</h1>
        <p class="text-gray-600">{{ department.description }}</p>
      </div>

      <!-- ✅ Positions + Employees -->
      <div>
        <h2 class="text-xl font-semibold mb-2">Positions</h2>

        <div
          v-for="position in department.positions"
          :key="position.id"
          class="mb-4 p-4 border rounded-lg"
        >
          <h3 class="text-lg font-semibold">
            {{ position.name }}
          </h3>

          <!-- Employees -->
          <ul class="mt-2 list-disc list-inside">
            <li
              v-for="employee in position.employees"
              :key="employee.id"
            >
              {{ employee.user.name }}
              <span class="text-gray-500">
                ({{ employee.employee_number }})
              </span>
            </li>

            <!-- ✅ Empty state -->
            <li v-if="position.employees.length === 0" class="text-gray-400">
              No employees assigned
            </li>
          </ul>
        </div>
      </div>





        </div>
    </AppLayout>

</template>
