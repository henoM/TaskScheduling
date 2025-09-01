<template>
  <div>
    <div class="row mb-4">
      <div class="col">
        <h1 class="h2 text-primary">Dashboard</h1>
        <p class="text-muted">Welcome back, {{ authStore.user?.name }}!</p>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-3 mb-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <div class="mb-3">
              <i class="bi bi-list-task text-primary" style="font-size: 2rem;"></i>
            </div>
            <h5 class="card-title">Total Tasks</h5>
            <h2 class="text-primary">{{ taskStore.tasks.length }}</h2>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <div class="mb-3">
              <i class="bi bi-clock text-warning" style="font-size: 2rem;"></i>
            </div>
            <h5 class="card-title">Pending</h5>
            <h2 class="text-warning">{{ pendingTasks.length }}</h2>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <div class="mb-3">
              <i class="bi bi-arrow-clockwise text-info" style="font-size: 2rem;"></i>
            </div>
            <h5 class="card-title">In Progress</h5>
            <h2 class="text-info">{{ inProgressTasks.length }}</h2>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <div class="mb-3">
              <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
            </div>
            <h5 class="card-title">Completed</h5>
            <h2 class="text-success">{{ completedTasks.length }}</h2>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
              <i class="bi bi-person-check me-2"></i>
              My Tasks
            </h5>
          </div>
          <div class="card-body">
            <div v-if="myTasks.length === 0" class="text-center text-muted py-4">
              <i class="bi bi-inbox" style="font-size: 3rem;"></i>
              <p class="mt-2">No tasks assigned to you.</p>
            </div>
            <div v-else class="list-group list-group-flush">
              <div 
                v-for="task in myTasks.slice(0, 5)" 
                :key="task.id"
                class="list-group-item d-flex justify-content-between align-items-start"
              >
                <div class="ms-2 me-auto">
                  <div class="fw-bold">{{ task.title }}</div>
                  <small class="text-muted">{{ task.description }}</small>
                  <br>
                  <small class="text-muted">Due: {{ formatDate(task.due_date) }}</small>
                </div>
                <span 
                  class="badge rounded-pill"
                  :style="{ backgroundColor: task.status?.color }"
                >
                  {{ task.status?.name }}
                </span>
              </div>
            </div>
            <div v-if="myTasks.length > 5" class="text-center mt-3">
              <router-link 
                to="/tasks" 
                class="btn btn-outline-primary btn-sm"
              >
                View all tasks
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
              <i class="bi bi-activity me-2"></i>
              Recent Activity
            </h5>
          </div>
          <div class="card-body">
            <div v-if="recentTasks.length === 0" class="text-center text-muted py-4">
              <i class="bi bi-graph-down" style="font-size: 3rem;"></i>
              <p class="mt-2">No recent activity.</p>
            </div>
            <div v-else class="list-group list-group-flush">
              <div 
                v-for="task in recentTasks.slice(0, 5)" 
                :key="task.id"
                class="list-group-item d-flex justify-content-between align-items-start"
              >
                <div class="ms-2 me-auto">
                  <div class="fw-bold">{{ task.title }}</div>
                  <small class="text-muted">
                    Assigned to: {{ task.assigned_to_user?.name }}
                  </small>
                  <br>
                  <small class="text-muted">
                    Created: {{ formatDate(task.created_at) }}
                  </small>
                </div>
                <span 
                  class="badge rounded-pill"
                  :style="{ backgroundColor: task.status?.color }"
                >
                  {{ task.status?.name }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useTaskStore } from '@/stores/tasks'

const authStore = useAuthStore()
const taskStore = useTaskStore()

const myTasks = computed(() => {
  return taskStore.tasks.filter(task => task.assigned_to === authStore.user?.id)
})

const pendingTasks = computed(() => {
  return taskStore.tasks.filter(task => task.status?.name === 'Pending')
})

const inProgressTasks = computed(() => {
  return taskStore.tasks.filter(task => task.status?.name === 'In Progress')
})

const completedTasks = computed(() => {
  return taskStore.tasks.filter(task => task.status?.name === 'Completed')
})

const recentTasks = computed(() => {
  return [...taskStore.tasks].sort((a, b) => 
    new Date(b.created_at).getTime() - new Date(a.created_at).getTime()
  )
})

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString()
}

onMounted(async () => {
  await taskStore.fetchTasks()
  await taskStore.fetchStatuses()
})
</script>
