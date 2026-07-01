<template>
  <div class="login-page">
    <form class="login-card" @submit.prevent="onSubmit">
      <h1>ERP Modular</h1>
      <label>
        Correo
        <input v-model="email" type="email" required autocomplete="username" />
      </label>
      <label>
        Contraseña
        <input v-model="password" type="password" required autocomplete="current-password" />
      </label>
      <p v-if="error" class="error">{{ error }}</p>
      <button type="submit" :disabled="loading">
        {{ loading ? 'Ingresando...' : 'Ingresar' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/core/auth/auth.store'

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

const auth = useAuthStore()
const router = useRouter()

async function onSubmit() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push({ name: 'home' })
  } catch (e) {
    error.value = e.response?.data?.message || 'Credenciales inválidas.'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-page { display: flex; justify-content: center; align-items: center; height: 100vh; }
.login-card { display: flex; flex-direction: column; gap: 0.75rem; width: 320px; }
.error { color: #c0392b; font-size: 0.875rem; }
</style>
