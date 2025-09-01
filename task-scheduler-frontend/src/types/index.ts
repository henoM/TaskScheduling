export interface User {
  id: number
  name: string
  email: string
  email_verified_at?: string | null
  is_available: boolean
  role: 'admin' | 'user'
  created_at: string
  updated_at: string
  assigned_tasks_count?: number
  created_tasks_count?: number
}

export interface TaskStatus {
  id: number
  name: string
  color: string
  created_at: string
  updated_at: string
}

export interface Task {
  id: number
  title: string
  description: string | null
  due_date: string
  assigned_to: number
  created_by: number
  status_id: number
  created_at: string
  updated_at: string
  assigned_to_user?: User
  created_by_user?: User
  status?: TaskStatus
}

export interface LoginRequest {
  email: string
  password: string
}

export interface LoginResponse {
  user: User
  token: string
}

export interface CreateTaskRequest {
  title: string
  description?: string
  due_date: string
  assigned_to: number
  status_id: number
}

export interface UpdateTaskRequest {
  title?: string
  description?: string
  due_date?: string
  assigned_to?: number
  status_id?: number
}
