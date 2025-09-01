import { defineStore } from 'pinia'
import { ref } from 'vue'
import { taskAPI } from '@/api'
import type { Task, TaskStatus, CreateTaskRequest, UpdateTaskRequest } from '@/types'

export const useTaskStore = defineStore('tasks', () => {
  const tasks = ref<Task[]>([])
  const statuses = ref<TaskStatus[]>([])
  const loading = ref(false)
  const filters = ref({
    search: '',
    status_id: null as number | null,
    assigned_to: null as number | null,
    due_date: '',
  })

  const fetchTasks = async () => {
    loading.value = true
    try {
      const params: any = {}
      if (filters.value.search) params.search = filters.value.search
      if (filters.value.status_id) params.status_id = filters.value.status_id
      if (filters.value.assigned_to) params.assigned_to = filters.value.assigned_to
      if (filters.value.due_date) params.due_date = filters.value.due_date
      
      tasks.value = await taskAPI.getAll(params)
    } finally {
      loading.value = false
    }
  }

  const fetchStatuses = async () => {
    statuses.value = await taskAPI.getStatuses()
  }

  const createTask = async (taskData: CreateTaskRequest) => {
    const newTask = await taskAPI.create(taskData)
    tasks.value.unshift(newTask)
    return newTask
  }

  const updateTask = async (id: number, taskData: UpdateTaskRequest) => {
    const updatedTask = await taskAPI.update(id, taskData)
    const index = tasks.value.findIndex(task => task.id === id)
    if (index !== -1) {
      tasks.value[index] = updatedTask
    }
    return updatedTask
  }

  const deleteTask = async (id: number) => {
    await taskAPI.delete(id)
    tasks.value = tasks.value.filter(task => task.id !== id)
  }

  const setFilters = (newFilters: Partial<typeof filters.value>) => {
    filters.value = { ...filters.value, ...newFilters }
  }

  const clearFilters = () => {
    filters.value = {
      search: '',
      status_id: null,
      assigned_to: null,
      due_date: '',
    }
  }

  return {
    tasks,
    statuses,
    loading,
    filters,
    fetchTasks,
    fetchStatuses,
    createTask,
    updateTask,
    deleteTask,
    setFilters,
    clearFilters,
  }
})
