<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'

const router = useRouter()
const loading = ref(false)
const error = ref('')

const form = reactive({
  email: 'admin@example.com',
  password: 'password',
})

const submit = async () => {
  error.value = ''
  loading.value = true
  try {
    const { data } = await api.post('/api/v1/entrar', form)
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('auth_user', JSON.stringify(data.user))
    router.push({ name: 'painel' })
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha no login'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section class="auth-layout">
    <div class="auth-card">
      <div class="auth-header">
        <p class="eyebrow">Bem-vindo</p>
        <h1>Entre na sua loja</h1>
        <p class="muted">Use o admin de demo para acessar o painel.</p>
      </div>

      <form class="auth-form" @submit.prevent="submit">
        <label>
          <span>Email</span>
          <input v-model="form.email" type="email" autocomplete="username" />
        </label>
        <label>
          <span>Senha</span>
          <input v-model="form.password" type="password" autocomplete="current-password" />
        </label>

        <button class="btn primary" type="submit" :disabled="loading">
          {{ loading ? 'Entrando...' : 'Entrar' }}
        </button>

        <div v-if="loading" class="skeleton-card">
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
        </div>
        <p v-if="error" class="error">{{ error }}</p>
      </form>

      <div class="auth-foot">
        <div class="hint">
          Login demo:
          <strong>admin@example.com</strong> / <strong>password</strong>
        </div>
      </div>
    </div>

    <aside class="auth-aside">
      <div class="stat">
        <p class="stat-label">Multi-tenant</p>
        <p class="stat-value">Banco unico</p>
      </div>
      <div class="stat">
        <p class="stat-label">Auth</p>
        <p class="stat-value">Sanctum tokens</p>
      </div>
      <div class="stat">
        <p class="stat-label">Fila</p>
        <p class="stat-value">Worker Redis</p>
      </div>
    </aside>
  </section>
</template>
