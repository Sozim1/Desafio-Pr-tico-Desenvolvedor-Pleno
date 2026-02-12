<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '../services/api'

const customers = ref([])
const loadingList = ref(false)
const loadingSubmit = ref(false)
const error = ref('')

const form = reactive({
  name: '',
  email: '',
})

const load = async () => {
  loadingList.value = true
  error.value = ''
  try {
    const { data } = await api.get('/api/v1/clientes')
    customers.value = data.data || []
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao carregar clientes'
  } finally {
    loadingList.value = false
  }
}

const create = async () => {
  error.value = ''
  loadingSubmit.value = true
  try {
    await api.post('/api/v1/clientes', form)
    form.name = ''
    form.email = ''
    await load()
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao criar cliente'
  } finally {
    loadingSubmit.value = false
  }
}

onMounted(load)
</script>

<template>
  <section class="page">
    <div class="page-head">
      <div>
        <p class="eyebrow">CRM</p>
        <h1>Clientes</h1>
        <p class="muted">Organize sua base de clientes.</p>
      </div>
      <button class="btn ghost" @click="load" :disabled="loadingList">
        {{ loadingList ? 'Atualizando...' : 'Atualizar' }}
      </button>
    </div>

    <div class="page-grid">
      <div class="card">
        <h3>Novo cliente</h3>
        <form class="form" @submit.prevent="create">
          <label>
            <span>Nome</span>
            <input v-model="form.name" required />
          </label>
          <label>
            <span>Email</span>
            <input v-model="form.email" type="email" />
          </label>
          <button class="btn primary" type="submit" :disabled="loadingSubmit">
            {{ loadingSubmit ? 'Criando...' : 'Criar' }}
          </button>
          <p v-if="error" class="error">{{ error }}</p>
        </form>
      </div>

      <div class="table-card">
        <h3>Lista de clientes</h3>
        <div v-if="loadingList" class="skeleton-list">
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
        </div>
        <div v-else-if="!customers.length" class="empty">Nenhum cliente ainda.</div>
        <table v-else>
          <thead>
            <tr>
              <th>Nome</th>
              <th>Email</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="customer in customers" :key="customer.id">
              <td>{{ customer.name }}</td>
              <td>{{ customer.email || '-' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
