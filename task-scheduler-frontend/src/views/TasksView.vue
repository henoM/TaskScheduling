<template>
  <div>
    <div class="row mb-4">
      <div class="col">
        <h1 class="h2 text-primary">
          <i class="bi bi-list-task me-2"></i>
          Tasks
        </h1>
      </div>
      <div class="col-auto">
        <button @click="showCreateModal = true" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>
          Create Task
        </button>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-4 mb-3">
        <div class="input-group">
          <span class="input-group-text">
            <i class="bi bi-search"></i>
          </span>
          <input
            v-model="searchQuery"
            type="text"
            class="form-control"
            placeholder="Search tasks..."
          />
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <select v-model="statusFilter" class="form-select">
          <option value="">All Statuses</option>
          <option v-for="status in taskStore.statuses" :key="status.id" :value="status.id">
            {{ status.name }}
          </option>
        </select>
      </div>
      <div class="col-md-3 mb-3">
        <select v-model="assigneeFilter" class="form-select">
          <option value="">All Assignees</option>
          <option v-for="user in userStore.users" :key="user.id" :value="user.id">
            {{ user.name }}
          </option>
        </select>
      </div>
      <div class="col-md-2 mb-3">
        <button @click="clearFilters" class="btn btn-outline-secondary w-100">
          <i class="bi bi-x-circle me-1"></i>
          Clear
        </button>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="filteredTasks.length === 0" class="text-center py-5">
          <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
          <p class="text-muted mt-2">No tasks found.</p>
        </div>
        
        <div v-else class="table-responsive">
          <table class="table table-hover">
            <thead class="table-light">
              <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Assigned To</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="task in filteredTasks" :key="task.id">
                <td>
                  <strong>{{ task.title }}</strong>
                </td>
                <td>
                  <small class="text-muted">{{ task.description }}</small>
                </td>
                <td>
                  <span class="badge bg-secondary">{{ task.assigned_to_user?.name }}</span>
                </td>
                <td>
                  <span 
                    class="badge rounded-pill"
                    :style="{ backgroundColor: task.status?.color }"
                  >
                    {{ task.status?.name }}
                  </span>
                </td>
                <td>
                  <small class="text-muted">{{ formatDate(task.due_date) }}</small>
                </td>
                <td>
                  <div class="btn-group" role="group">
                    <button @click="editTask(task)" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button @click="deleteTask(task.id)" class="btn btn-sm btn-outline-danger">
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

    <!-- Create/Edit Task Modal -->
    <div v-if="showCreateModal || editingTask" class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="bi bi-plus-circle me-2"></i>
              {{ editingTask ? 'Edit Task' : 'Create Task' }}
            </h5>
            <button @click="closeModal" type="button" class="btn-close"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveTask">
              <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input
                  id="title"
                  v-model="taskForm.title"
                  type="text"
                  class="form-control"
                  required
                />
              </div>
              
              <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea
                  id="description"
                  v-model="taskForm.description"
                  class="form-control"
                  rows="3"
                ></textarea>
              </div>
              
              <div class="mb-3">
                <label for="assigned_to" class="form-label">Assign To</label>
                <select
                  id="assigned_to"
                  v-model="taskForm.assigned_to"
                  class="form-select"
                  required
                >
                  <option value="">Select User</option>
                  <option v-for="user in userStore.users" :key="user.id" :value="user.id">
                    {{ user.name }}
                  </option>
                </select>
              </div>
              
              <div class="mb-3">
                <label for="status_id" class="form-label">Status</label>
                <select
                  id="status_id"
                  v-model="taskForm.status_id"
                  class="form-select"
                  required
                >
                  <option value="">Select Status</option>
                  <option v-for="status in taskStore.statuses" :key="status.id" :value="status.id">
                    {{ status.name }}
                  </option>
                </select>
              </div>
              
              <div class="mb-3">
                <label for="due_date" class="form-label">Due Date</label>
                <input
                  id="due_date"
                  v-model="taskForm.due_date"
                  type="datetime-local"
                  class="form-control"
                  required
                />
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button @click="closeModal" type="button" class="btn btn-secondary">Cancel</button>
            <button @click="saveTask" type="button" class="btn btn-primary">
              <span v-if="saving" class="spinner-border spinner-border-sm me-2" role="status"></span>
              {{ editingTask ? 'Update' : 'Create' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useTaskStore } from '@/stores/tasks'
import { useUserStore } from '@/stores/users'
import type { Task } from '@/types'

const taskStore = useTaskStore()
const userStore = useUserStore()

const showCreateModal = ref(false)
const editingTask = ref<Task | null>(null)

const taskForm = ref({
  title: '',
  description: '',
  due_date: '',
  assigned_to: '',
  status_id: '',
})

const searchQuery = ref('')
const statusFilter = ref('')
const assigneeFilter = ref('')

const filteredTasks = computed(() => {
  let tasks = taskStore.tasks

  if (searchQuery.value) {
    tasks = tasks.filter(task => 
      task.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      task.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  if (statusFilter.value) {
    tasks = tasks.filter(task => task.status_id.toString() === statusFilter.value)
  }

  if (assigneeFilter.value) {
    tasks = tasks.filter(task => task.assigned_to.toString() === assigneeFilter.value)
  }

  return tasks
})

const saving = ref(false)

const clearFilters = () => {
  searchQuery.value = ''
  statusFilter.value = ''
  assigneeFilter.value = ''
}

const editTask = (task: Task) => {
  editingTask.value = task
  taskForm.value = {
    title: task.title,
    description: task.description || '',
            due_date: task.due_date.slice(0, 16),
    assigned_to: task.assigned_to.toString(),
    status_id: task.status_id.toString(),
  }
}

const deleteTask = async (id: number) => {
  if (confirm('Are you sure you want to delete this task?')) {
    await taskStore.deleteTask(id)
  }
}

const saveTask = async () => {
  saving.value = true
  try {
    if (editingTask.value) {
      await taskStore.updateTask(editingTask.value.id, {
        title: taskForm.value.title,
        description: taskForm.value.description,
        due_date: taskForm.value.due_date,
        assigned_to: parseInt(taskForm.value.assigned_to),
        status_id: parseInt(taskForm.value.status_id),
      })
    } else {
      await taskStore.createTask({
        title: taskForm.value.title,
        description: taskForm.value.description,
        due_date: taskForm.value.due_date,
        assigned_to: parseInt(taskForm.value.assigned_to),
        status_id: parseInt(taskForm.value.status_id),
      })
    }
    closeModal()
  } finally {
    saving.value = false
  }
}

const closeModal = () => {
  showCreateModal.value = false
  editingTask.value = null
  taskForm.value = {
    title: '',
    description: '',
    due_date: '',
    assigned_to: '',
    status_id: '',
  }
}

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString()
}

onMounted(async () => {
  await taskStore.fetchTasks()
  await taskStore.fetchStatuses()
  await userStore.fetchUsers()
})
</script>
