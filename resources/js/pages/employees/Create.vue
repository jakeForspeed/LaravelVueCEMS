<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import axios from 'axios'
import { ref } from 'vue'

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Employees/Create', href: '/employees/create' }
]

// Types
interface Department {
  id: number
  name: string
}

interface Role {
  name: string
}

interface Position {
  id: number
  name: string
  base_salary: number
}

interface Manager {
  id: number
  user: { name: string }
}

// Props
const props = defineProps<{
  departments: Department[]
  roles: Role[]
}>()

// Reactive state
const positions = ref<Position[]>([])
const managers = ref<Manager[]>([])

// Form
const form = useForm({
  name: '',
  email: '',
  password: '',
  role: '',
  department_id: null as number | null,
  position_id: null as number | null,
  manager_id: null as number | null,
  salary: null as number | null,
  hire_date: ''
})

// 🔥 Load positions + managers
const onDepartmentChange = async () => {
  if (!form.department_id) return

  try {
    const [posRes, mgrRes] = await Promise.all([
      axios.get(`/api/departments/${form.department_id}/positions`),
      axios.get(`/api/departments/${form.department_id}/managers`)
    ])

    positions.value = posRes.data
    managers.value = mgrRes.data

    form.position_id = null
    form.manager_id = null
  } catch (error) {
    console.error(error)
  }
}

// 🔥 Auto salary
const onPositionChange = () => {
  const pos = positions.value.find(p => p.id === form.position_id)
  if (pos) {
    form.salary = pos.base_salary
  }
}

// Submit
const submit = () => {
  form.post('/employees')
}
</script>

<template>
  <Head title="Create Employee" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 max-w-xl">

      <h2 class="text-xl font-bold mb-4">Create Employee</h2>

      <form @submit.prevent="submit">

        <!-- Name -->
        <div class="mb-3">
          <label>Name</label>
          <input v-model="form.name" class="w-full border p-2 rounded" />
          <div v-if="form.errors.name" class="text-red-500 text-sm">
            {{ form.errors.name }}
          </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label>Email</label>
          <input type="email" v-model="form.email" class="w-full border p-2 rounded" />
          <div v-if="form.errors.email" class="text-red-500 text-sm">
            {{ form.errors.email }}
          </div>
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label>Password</label>
          <input type="password" v-model="form.password" class="w-full border p-2 rounded" />
          <div v-if="form.errors.password" class="text-red-500 text-sm">
            {{ form.errors.password }}
          </div>
        </div>

        <!-- Role -->
        <div class="mb-3">
          <label>Role</label>
          <select v-model="form.role" class="w-full border p-2 rounded">
            <option value="">Select Role</option>
            <option v-for="role in props.roles" :key="role.name" :value="role.name">
              {{ role.name }}
            </option>
          </select>
        </div>

        <!-- Department -->
        <div class="mb-3">
          <label>Department</label>
          <select
            v-model.number="form.department_id"
            @change="onDepartmentChange"
            class="w-full border p-2 rounded"
          >
            <option value="">Select Department</option>
            <option v-for="d in props.departments" :key="d.id" :value="d.id">
              {{ d.name }}
            </option>
          </select>
        </div>

        <!-- Manager -->
        <div class="mb-3">
          <label>Manager</label>
          <select v-model.number="form.manager_id" class="w-full border p-2 rounded">
            <option value="">No Manager</option>
            <option v-for="m in managers" :key="m.id" :value="m.id">
              {{ m.user.name }}
            </option>
          </select>
        </div>

        <!-- Position -->
        <div class="mb-3">
          <label>Position</label>
          <select
            v-model.number="form.position_id"
            @change="onPositionChange"
            class="w-full border p-2 rounded"
          >
            <option value="">Select Position</option>
            <option v-for="p in positions" :key="p.id" :value="p.id">
              {{ p.name }}
            </option>
          </select>
        </div>

        <!-- Salary -->
        <div class="mb-3">
          <label>Salary</label>
          <input type="number" v-model.number="form.salary" class="w-full border p-2 rounded" />
        </div>

        <!-- Hire Date -->
        <div class="mb-3">
          <label>Hire Date</label>
          <input type="date" v-model="form.hire_date" class="w-full border p-2 rounded" />
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
          Save
        </button>

      </form>
    </div>
  </AppLayout>
</template>
