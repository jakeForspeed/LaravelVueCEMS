<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Employees',
    href: '/employees',
  },
]

// ✅ Types
interface User {
  id: number
  name: string
}

interface Department {
  id: number
  name: string
}

interface Position {
  id: number
  name: string
  department: Department
}

interface Manager {
  id: number
  user: User
}

interface Employee {
  id: number
  employee_number: string
  user: User
  position: Position | null
  manager: Manager | null
}

// ✅ Props
defineProps<{
  employees: Employee[]
}>()
</script>

<template>
  <Head title="Employees" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

      <div class="p-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-bold">Employees</h2>

          <Link
            href="/employees/create"
            class="bg-blue-600 text-white px-4 py-2 rounded"
          >
            Create Employee
          </Link>
        </div>

        <!-- TABLE -->
        <table class="w-full border">

          <thead class="bg-gray-100">
            <tr class="text-left">
              <th class="border p-2">ID</th>
              <th class="border p-2">Name</th>
              <th class="border p-2">Department</th>
              <th class="border p-2">Manager</th>
              <th class="border p-2">Position</th>
              <th class="border p-2">Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="employee in employees"
              :key="employee.id"
            >
              <!-- ID -->
              <td class="border p-2">{{ employee.id }}</td>

              <!-- Name -->
              <td class="border p-2">
                {{ employee.user?.name }}
              </td>

              <!-- Department -->
              <td class="border p-2">
                {{ employee.position?.department?.name ?? '-' }}
              </td>

              <!-- Manager -->
              <td class="border p-2">
                {{ employee.manager?.user?.name ?? '-' }}
              </td>

              <!-- Position -->
              <td class="border p-2">
                {{ employee.position?.name ?? '-' }}
              </td>

              <!-- Actions -->
              <td class="border p-2 space-x-2">
                <Link
                  :href="`/employees/${employee.id}/edit`"
                  class="text-blue-600 hover:underline"
                >
                  Edit
                </Link>

                |

                <Link
                  :href="`/employees/${employee.id}`"
                  class="text-green-600 hover:underline"
                >
                  Show
                </Link>
              </td>
            </tr>

            <!-- ✅ Empty State -->
            <tr v-if="employees.length === 0">
              <td colspan="6" class="text-center p-4 text-gray-400">
                No employees found
              </td>
            </tr>
          </tbody>

        </table>
      </div>

    </div>
  </AppLayout>
</template>
