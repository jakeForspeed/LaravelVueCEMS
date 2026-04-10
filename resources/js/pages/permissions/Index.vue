<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { ref, watch } from 'vue'

interface Permission {
  id: number
  name: string
}

interface Paginated<T> {
  data: T[]
  current_page: number
  last_page: number
  per_page: number
  total: number
  links: { url: string | null; label: string; active: boolean }[]
}

const props = defineProps<{
  permissions: Paginated<Permission>
  filters: {
    search: string
    sort: string
    direction: string
  }
}>()

// 🔹 CREATE FORM
const createForm = useForm({ name: '' })
const createPermission = () => {
  createForm.post('/permissions', {
    onSuccess: () => createForm.reset()
  })
}

// 🔹 EDIT FORM
const editingId = ref<number | null>(null)
const editForm = useForm({ name: '' })

const startEdit = (perm: Permission) => {
  editingId.value = perm.id
  editForm.name = perm.name
}

const cancelEdit = () => (editingId.value = null)
const updatePermission = (id: number) => {
  editForm.put(`/permissions/${id}`, {
    onSuccess: () => (editingId.value = null)
  })
}

// 🔹 SEARCH
const search = ref(props.filters.search)
watch(search, (val) => {
  router.get('/permissions', { search: val, sort: props.filters.sort, direction: props.filters.direction }, { preserveState: true, replace: true })
})

// 🔹 SORT
const sortField = ref(props.filters.sort)
const sortDirection = ref(props.filters.direction)

const sortBy = (field: string) => {
  if (sortField.value === field) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortField.value = field
    sortDirection.value = 'asc'
  }
  router.get('/permissions', { search: search.value, sort: sortField.value, direction: sortDirection.value }, { preserveState: true, replace: true })
}
</script>

<template>
  <Head title="Permissions" />
  <AppLayout>
    <div class="p-6 space-y-4">

      <h2 class="text-xl font-bold mb-2">Permissions</h2>

      <!-- CREATE + SEARCH -->
      <div class="flex gap-2 items-center mb-4">
        <input v-model="createForm.name" placeholder="New permission" class="border p-2 rounded w-64" />
        <button @click="createPermission" class="bg-blue-600 text-white px-4 py-2 rounded">Add</button>

        <input v-model="search" placeholder="Search..." class="border p-2 rounded ml-4 flex-1" />
      </div>

      <div v-if="createForm.errors.name" class="text-red-500">{{ createForm.errors.name }}</div>

      <!-- TABLE -->
      <table class="w-full border">
        <thead class="bg-gray-100">
          <tr>
            <th class="border p-2 cursor-pointer" @click="sortBy('id')">
              ID
              <span v-if="sortField==='id'">{{ sortDirection==='asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="border p-2 cursor-pointer" @click="sortBy('name')">
              Permission
              <span v-if="sortField==='name'">{{ sortDirection==='asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="border p-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="perm in props.permissions.data" :key="perm.id">
            <td class="border p-2">{{ perm.id }}</td>
            <td class="border p-2">
              <div v-if="editingId === perm.id" class="flex gap-2">
                <input v-model="editForm.name" class="border p-1 rounded w-64" />
                <button @click="updatePermission(perm.id)" class="text-green-600">Save</button>
                <button @click="cancelEdit" class="text-gray-500">Cancel</button>
              </div>
              <div v-else>{{ perm.name }}</div>
            </td>
            <td class="border p-2">
              <button v-if="editingId !== perm.id" @click="startEdit(perm)" class="text-blue-600">Edit</button>
            </td>
          </tr>

          <tr v-if="props.permissions.data.length===0">
            <td colspan="3" class="text-center p-4 text-gray-400">No permissions found</td>
          </tr>
        </tbody>
      </table>

      <!-- PAGINATION -->
      <div class="mt-4 flex justify-center space-x-1">
        <button
          v-for="link in props.permissions.links"
          :key="link.label"
          v-html="link.label"
          :disabled="!link.url"
          @click.prevent="link.url && router.visit(link.url)"
          class="px-3 py-1 border rounded"
          :class="{'bg-blue-500 text-white': link.active}"
        ></button>
      </div>

    </div>
  </AppLayout>
</template>
