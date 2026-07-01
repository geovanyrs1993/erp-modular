import { defineStore } from 'pinia'
import http from '@/core/http/axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('erp_token') || null,
    permissions: [],
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
  },

  actions: {
    async login(email, password) {
      const { data } = await http.post('/login', { email, password })
      this.token = data.token
      this.user = data.user
      this.permissions = data.permissions ?? []
      localStorage.setItem('erp_token', this.token)
    },

    async fetchMe() {
      const { data } = await http.get('/me')
      this.user = data.user
      this.permissions = data.permissions ?? []
    },

    async logout() {
      try {
        await http.post('/logout')
      } finally {
        this.token = null
        this.user = null
        this.permissions = []
        localStorage.removeItem('erp_token')
      }
    },

    hasPermission(code) {
      return this.permissions.includes(code)
    },

    hasAnyPermission(codes = []) {
      return codes.some((c) => this.permissions.includes(c))
    },
  },
})
