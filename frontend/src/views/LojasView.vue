<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '../services/api'

const lojas = ref([])
const loadingList = ref(false)
const loadingSubmit = ref(false)
const error = ref('')
const success = ref('')

const form = reactive({
  nome_loja: '',
  email_admin: '',
  senha_admin: '',
})

const load = async () => {
  loadingList.value = true
  error.value = ''
  try {
    const { data } = await api.get('/api/v1/lojas')
    lojas.value = data.data || []
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao carregar lojas'
  } finally {
    loadingList.value = false
  }
}

const criar = async () => {
  error.value = ''
  success.value = ''
  loadingSubmit.value = true
  try {
    const { data } = await api.post('/api/v1/lojas', form)
    success.value = `Loja criada: ${data.loja.name}`
    form.nome_loja = ''
    form.email_admin = ''
    form.senha_admin = ''
    await load()
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao criar loja'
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
        <p class="eyebrow">Lojas</p>
        <h1>Cadastro de lojas</h1>
        <p class="muted">Crie novas lojas e um admin automaticamente.</p>
      </div>
      <button class="btn ghost" @click="load" :disabled="loadingList">
        {{ loadingList ? 'Atualizando...' : 'Atualizar' }}
      </button>
    </div>

    <div class="page-grid">
      <div class="card">
        <h3>Nova loja</h3>
        <form class="form" @submit.prevent="criar">
          <label>
            <span>Nome da loja</span>
            <input v-model="form.nome_loja" required />
          </label>
          <label>
            <span>Email do admin</span>
            <input v-model="form.email_admin" type="email" required />
          </label>
          <label>
            <span>Senha do admin</span>
            <input v-model="form.senha_admin" type="password" required />
          </label>
          <button class="btn primary" type="submit" :disabled="loadingSubmit">
            {{ loadingSubmit ? 'Criando...' : 'Criar loja' }}
          </button>
          <p v-if="error" class="error">{{ error }}</p>
          <p v-if="success" class="success">{{ success }}</p>
        </form>
      </div>

      <div class="table-card">
        <h3>Lista de lojas</h3>
        <div v-if="loadingList" class="skeleton-list">
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
        </div>
        <div v-else-if="!lojas.length" class="empty">Nenhuma loja ainda.</div>
        <table v-else>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>Slug</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="loja in lojas" :key="loja.id">
              <td>#{{ loja.id }}</td>
              <td>{{ loja.name }}</td>
              <td>{{ loja.slug }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
