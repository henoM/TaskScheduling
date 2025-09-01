import axios from 'axios'
import type { 
  User, 
  Task, 
  TaskStatus, 
  LoginRequest, 
  LoginResponse, 
  CreateTaskRequest, 
  UpdateTaskRequest 
} from '@/types'

const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
  },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export const authAPI = {
  login: (data: LoginRequest): Promise<LoginResponse> =>
    api.post('/login', data).then(res => res.data),
  
  logout: (): Promise<void> =>
    api.post('/logout').then(res => res.data),
  
  me: (): Promise<User> =>
    api.get('/me').then(res => res.data),
}

export const taskAPI = {
  getAll: (params?: {
    search?: string
    status_id?: number
    assigned_to?: number
    due_date?: string
  }): Promise<Task[]> =>
    api.get('/tasks', { params }).then(res => res.data.data),
  
  getById: (id: number): Promise<Task> =>
    api.get(`/tasks/${id}`).then(res => res.data.data),
  
  create: (data: CreateTaskRequest): Promise<Task> =>
    api.post('/tasks', data).then(res => res.data.data),
  
  update: (id: number, data: UpdateTaskRequest): Promise<Task> =>
    api.put(`/tasks/${id}`, data).then(res => res.data.data),
  
  delete: (id: number): Promise<void> =>
    api.delete(`/tasks/${id}`).then(res => res.data),
  
  getStatuses: (): Promise<TaskStatus[]> =>
    api.get('/task-statuses').then(res => res.data),
}

export const userAPI = {
  getAll: (): Promise<User[]> =>
    api.get('/users').then(res => res.data.data),
  
  getById: (id: number): Promise<User> =>
    api.get(`/users/${id}`).then(res => res.data.data),
  
  create: (data: Partial<User>): Promise<User> =>
    api.post('/users', data).then(res => res.data.data),
  
  update: (id: number, data: Partial<User>): Promise<User> =>
    api.put(`/users/${id}`, data).then(res => res.data.data),
  
  delete: (id: number): Promise<void> =>
    api.delete(`/users/${id}`).then(res => res.data),
  
  toggleAvailability: (id: number): Promise<User> =>
    api.patch(`/users/${id}/toggle-availability`).then(res => res.data.data),
}
