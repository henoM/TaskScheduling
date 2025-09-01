import { defineStore } from 'pinia'
import { ref } from 'vue'
import { userAPI } from '@/api'
import type { User } from '@/types'

export const useUserStore = defineStore('users', () => {
  const users = ref<User[]>([])
  const loading = ref(false)

  const fetchUsers = async () => {
    loading.value = true
    try {
      users.value = await userAPI.getAll()
    } finally {
      loading.value = false
    }
  }

  const createUser = async (userData: Partial<User>) => {
    const newUser = await userAPI.create(userData)
    users.value.push(newUser)
    return newUser
  }

  const updateUser = async (id: number, userData: Partial<User>) => {
    const updatedUser = await userAPI.update(id, userData)
    const index = users.value.findIndex(user => user.id === id)
    if (index !== -1) {
      users.value[index] = updatedUser
    }
    return updatedUser
  }

  const deleteUser = async (id: number) => {
    await userAPI.delete(id)
    users.value = users.value.filter(user => user.id !== id)
  }

  const toggleUserAvailability = async (id: number) => {
    const updatedUser = await userAPI.toggleAvailability(id)
    const index = users.value.findIndex(user => user.id === id)
    if (index !== -1) {
      users.value[index] = updatedUser
    }
    return updatedUser
  }

  const getAvailableUsers = () => {
    return users.value.filter(user => user.is_available)
  }

  return {
    users,
    loading,
    fetchUsers,
    createUser,
    updateUser,
    deleteUser,
    toggleUserAvailability,
    getAvailableUsers,
  }
})
