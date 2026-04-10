<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

// ✅ Types
interface User {
  id: number
  name: string
}

interface Employee {
  id: number
  employee_number: string
  user: User
}

interface Department {
  id: number
  name: string
}

interface Position {
  id: number
  name: string
  base_salary: number
  department: Department
  employees: Employee[]
}

// ✅ Props
defineProps<{
  position: Position
}>()

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Positions',
    href: '/positions',
  },
  {
    title: 'Show',
    href: '#',
  },
]
</script>

<template>
  <Head title="Position Details" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex flex-col gap-6 p-4">

      <!-- ✅ Position Info -->
      <div class="p-4 border rounded-lg">
        <h1 class="text-2xl font-bold">{{ position.name }}</h1>

        <p class="text-gray-600">
          Department: {{ position.department.name }}
        </p>

        <p class="text-gray-600">
          Base Salary: {{ position.base_salary }}
        </p>
      </div>

      <!-- ✅ Employees -->
      <div class="p-4 border rounded-lg">
        <h2 class="text-xl font-semibold mb-2">Employees</h2>

        <ul class="list-disc list-inside">
          <li
            v-for="employee in position.employees"
            :key="employee.id"
          >
            {{ employee.user.name }}
            <span class="text-gray-500">
              ({{ employee.employee_number }})
            </span>
          </li>

          <!-- Empty state -->
          <li v-if="position.employees.length === 0" class="text-gray-400">
            No employees assigned
          </li>
        </ul>
      </div>

    </div>
  </AppLayout>
</template>
