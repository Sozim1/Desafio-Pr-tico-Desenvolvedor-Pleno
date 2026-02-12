<script setup>
import { computed, onMounted, ref } from 'vue'
import api from '../services/api'

const user = ref(null)
const sales = ref([])
const loading = ref(false)
const error = ref('')

const resumo = ref({
  total_vendas: 0,
  total_receita: 0,
  estoque_baixo: 0,
  ultimas_vendas: [],
})

const initials = computed(() => {
  if (!user.value?.name) return 'AD'
  return user.value.name
    .split(' ')
    .slice(0, 2)
    .map((part) => part[0])
    .join('')
    .toUpperCase()
})

const load = async () => {
  loading.value = true
  error.value = ''
  try {
    const raw = localStorage.getItem('auth_user')
    user.value = raw ? JSON.parse(raw) : null
    const [salesRes, painelRes] = await Promise.all([
      api.get('/api/v1/vendas'),
      api.get('/api/v1/painel'),
    ])
    sales.value = salesRes.data.data || []
    resumo.value = painelRes.data || resumo.value
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao carregar dados'
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <section class="dashboard">
    <div class="hero">
      <div>
        <p class="eyebrow">Painel</p>
        <h1>Resumo da loja</h1>
        <p class="muted">Visao geral das vendas recentes.</p>
      </div>
      <div class="hero-user">
        <div class="avatar">{{ initials }}</div>
        <div>
          <p class="label">Logado como</p>
          <p class="value">{{ user?.name || 'Admin' }}</p>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="card">
        <h3>Total de vendas</h3>
        <p class="card-value">{{ resumo.total_vendas }}</p>
        <p class="muted">Ultimos registros</p>
      </div>
      <div class="card">
        <h3>Receita total</h3>
        <p class="card-value">R$ {{ Number(resumo.total_receita || 0).toFixed(2) }}</p>
        <p class="muted">Periodo atual</p>
      </div>
      <div class="card">
        <h3>Estoque baixo</h3>
        <p class="card-value">{{ resumo.estoque_baixo }}</p>
        <p class="muted">Produtos com estoque critico</p>
      </div>
    </div>

    <div class="table-card">
      <div class="table-head">
        <h3>Vendas recentes</h3>
        <button class="btn ghost" @click="load" :disabled="loading">
          {{ loading ? 'Atualizando...' : 'Atualizar' }}
        </button>
      </div>
      <p v-if="error" class="error">{{ error }}</p>
      <div v-if="loading" class="skeleton-table">
        <div class="skeleton skeleton-row"></div>
        <div class="skeleton skeleton-row"></div>
        <div class="skeleton skeleton-row"></div>
        <div class="skeleton skeleton-row"></div>
        <div class="skeleton skeleton-row"></div>
      </div>
      <div v-else-if="!sales.length" class="empty">
        Sem vendas ainda.
      </div>
      <table v-else>
        <thead>
          <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Data</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="sale in sales" :key="sale.id">
            <td>#{{ sale.id }}</td>
            <td>R$ {{ Number(sale.total).toFixed(2) }}</td>
            <td>{{ sale.status }}</td>
            <td>{{ new Date(sale.created_at).toLocaleString() }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>
