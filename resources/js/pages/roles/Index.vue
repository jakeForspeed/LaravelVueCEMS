<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { ref } from 'vue'

interface Permission {
  id: number
  name: string
}

interface Role {
  id: number
  name: string
  permissions: Permission[]
}

// ✅ Create Role Form
const createForm = useForm({
  name: ''
})

const createRole = () => {
  createForm.post('/roles', {
    onSuccess: () => createForm.reset()
  })
}

const editingRoleId = ref<number | null>(null)

const editForm = useForm({
  name: ''
})

const startEdit = (role: any) => {
  editingRoleId.value = role.id
  editForm.name = role.name
}

const updateRole = (roleId: number) => {
  editForm.put(`/roles/${roleId}`, {
    onSuccess: () => {
      editingRoleId.value = null
    }
  })
}

const props = defineProps<{
  roles: Role[]
  permissions: Permission[]
}>()

// Group permissions (departments.view → departments)
const groupedPermissions = Object.values(
  props.permissions.reduce((acc: any, perm) => {
    const [group, action] = perm.name.split('.')

    if (!acc[group]) {
      acc[group] = {
        name: group,
        actions: {}
      }
    }

    acc[group].actions[action] = perm.name
    return acc
  }, {})
)

// Toggle permission
const togglePermission = (role: Role, permission: string) => {
  let perms = role.permissions.map(p => p.name)

  if (perms.includes(permission)) {
    perms = perms.filter(p => p !== permission)
  } else {
    perms.push(permission)
  }

  useForm({ permissions: perms })
    .post(`/roles/${role.id}/permissions`)
}
</script>

<template>
  <Head title="Roles" />

  <AppLayout>
    <div class="p-6">

      <h2 class="text-xl font-bold mb-4">Roles & Permissions</h2>

      <div class="mb-6 flex gap-2">
        <input
            v-model="createForm.name"
            placeholder="Enter role name (e.g. Manager)"
            class="border p-2 rounded w-64"
        />

        <button
            @click="createRole"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Create Role
        </button>
        </div>
        <div class="overflow-x-auto">
      <table class="w-full border ">
        <thead class="bg-gray-100">
          <tr>
            <th class="border p-2">Module</th>

            <th
                v-for="role in props.roles"
                :key="role.id"
                class="border p-2"
                >
                <!-- EDIT MODE -->
                <div v-if="editingRoleId === role.id" class="flex gap-2">
                    <input v-model="editForm.name" class="border p-1 w-24" />

                    <button
                    @click="updateRole(role.id)"
                    class="text-green-600"
                    >
                    Save
                    </button>
                </div>

                <!-- VIEW MODE -->
                <div v-else class="flex items-center gap-2">
                    {{ role.name }}

                    <button
                    @click="startEdit(role)"
                    class="text-blue-600 text-sm"
                    >
                    Edit
                    </button>
                </div>
                </th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="group in groupedPermissions"
            :key="group.name"
          >
            <td class="border p-2 font-semibold">
              {{ group.name }}
            </td>

            <td
              v-for="role in props.roles"
              :key="role.id"
              class="border p-2"
            >
              <div class="flex gap-2">

                <label
                  v-for="(perm, action) in group.actions"
                  :key="perm"
                  class="flex items-center gap-1"
                >
                  <input
                    type="checkbox"
                    :checked="role.permissions.some(p => p.name === perm)"
                    @change="togglePermission(role, perm)"
                  />
                  {{ action }}
                </label>

              </div>
            </td>
          </tr>
        </tbody>
      </table>
      </div>

    </div>
  </AppLayout>
</template>
