<template>
  <div>
    <div class="row mb-4">
      <div class="col">
        <h1 class="h2 text-primary">
          <i class="bi bi-people me-2"></i>
          Users
        </h1>
      </div>
      <div class="col-auto">
        <button @click="showCreateModal = true" class="btn btn-primary">
          <i class="bi bi-person-plus me-2"></i>
          Create User
        </button>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="userStore.users.length === 0" class="text-center py-5">
          <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
          <p class="text-muted mt-2">No users found.</p>
        </div>
        
        <div v-else class="table-responsive">
          <table class="table table-hover">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Availability</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in userStore.users" :key="user.id">
                <td>
                  <strong>{{ user.name }}</strong>
                </td>
                <td>
                  <small class="text-muted">{{ user.email }}</small>
                </td>
                <td>
                  <span :class="user.role === 'admin' ? 'badge bg-danger' : 'badge bg-secondary'">
                    {{ user.role }}
                  </span>
                </td>
                <td>
                  <div class="form-check form-switch">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      :checked="user.is_available"
                      @change="toggleAvailability(user.id)"
                      :id="'availability-' + user.id"
                    />
                    <label class="form-check-label" :for="'availability-' + user.id">
                      {{ user.is_available ? 'Available' : 'Unavailable' }}
                    </label>
                  </div>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <button @click="editUser(user)" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button @click="deleteUser(user.id)" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Create/Edit User Modal -->
    <div v-if="showCreateModal || editingUser" class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="bi bi-person-plus me-2"></i>
              {{ editingUser ? 'Edit User' : 'Create User' }}
            </h5>
            <button @click="closeModal" type="button" class="btn-close"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveUser">
              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input
                  id="name"
                  v-model="userForm.name"
                  type="text"
                  class="form-control"
                  required
                />
              </div>
              
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                  id="email"
                  v-model="userForm.email"
                  type="email"
                  class="form-control"
                  required
                />
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                  id="password"
                  v-model="userForm.password"
                  type="password"
                  class="form-control"
                  :required="!editingUser"
                />
                <small class="text-muted" v-if="editingUser">Leave blank to keep current password</small>
              </div>
              
              <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select
                  id="role"
                  v-model="userForm.role"
                  class="form-select"
                  required
                >
                  <option value="user">User</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              
              <div class="mb-3">
                <div class="form-check">
                  <input
                    id="is_available"
                    v-model="userForm.is_available"
                    type="checkbox"
                    class="form-check-input"
                  />
                  <label class="form-check-label" for="is_available">
                    Available for task assignment
                  </label>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button @click="closeModal" type="button" class="btn btn-secondary">Cancel</button>
            <button @click="saveUser" type="button" class="btn btn-primary">
              <span v-if="saving" class="spinner-border spinner-border-sm me-2" role="status"></span>
              {{ editingUser ? 'Update' : 'Create' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useUserStore } from '@/stores/users'
import type { User } from '@/types'

const userStore = useUserStore()

const showCreateModal = ref(false)
const editingUser = ref<User | null>(null)

const userForm = ref({
  name: '',
  email: '',
  password: '',
  role: 'user' as 'user' | 'admin',
  is_available: true,
})

const toggleAvailability = async (id: number) => {
  await userStore.toggleUserAvailability(id)
}

const editUser = (user: User) => {
  editingUser.value = user
  userForm.value = {
    name: user.name,
    email: user.email,
    password: '',
    role: user.role,
    is_available: user.is_available,
  }
}

const deleteUser = async (id: number) => {
  if (confirm('Are you sure you want to delete this user?')) {
    await userStore.deleteUser(id)
  }
}

const saving = ref(false)

const saveUser = async () => {
  saving.value = true
  try {
    if (editingUser.value) {
      await userStore.updateUser(editingUser.value.id, {
        name: userForm.value.name,
        email: userForm.value.email,
        role: userForm.value.role,
        is_available: userForm.value.is_available,
      })
    } else {
      await userStore.createUser({
        name: userForm.value.name,
        email: userForm.value.email,
        password: userForm.value.password,
        role: userForm.value.role,
        is_available: userForm.value.is_available,
      })
    }
    closeModal()
  } finally {
    saving.value = false
  }
}

const closeModal = () => {
  showCreateModal.value = false
  editingUser.value = null
  userForm.value = {
    name: '',
    email: '',
    password: '',
    role: 'user',
    is_available: true,
  }
}

onMounted(async () => {
  await userStore.fetchUsers()
})
</script>
