<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '../services/api'

const products = ref([])
const loadingList = ref(false)
const loadingSubmit = ref(false)
const error = ref('')

const form = reactive({
  sku: '',
  name: '',
  price: 0,
  stock: 0,
})

const load = async () => {
  loadingList.value = true
  error.value = ''
  try {
    const { data } = await api.get('/api/v1/produtos')
    products.value = data.data || []
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao carregar produtos'
  } finally {
    loadingList.value = false
  }
}

const create = async () => {
  error.value = ''
  loadingSubmit.value = true
  try {
    await api.post('/api/v1/produtos', form)
    form.sku = ''
    form.name = ''
    form.price = 0
    form.stock = 0
    await load()
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao criar produto'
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
        <p class="eyebrow">Catalogo</p>
        <h1>Produtos</h1>
        <p class="muted">Cadastre produtos e controle estoque.</p>
      </div>
      <button class="btn ghost" @click="load" :disabled="loadingList">
        {{ loadingList ? 'Atualizando...' : 'Atualizar' }}
      </button>
    </div>

    <div class="page-grid">
      <div class="card">
        <h3>Novo produto</h3>
        <form class="form" @submit.prevent="create">
          <label>
            <span>SKU</span>
            <input v-model="form.sku" required />
          </label>
          <label>
            <span>Nome</span>
            <input v-model="form.name" required />
          </label>
          <label>
            <span>Preco</span>
            <input v-model.number="form.price" type="number" min="0" step="0.01" required />
          </label>
          <label>
            <span>Estoque</span>
            <input v-model.number="form.stock" type="number" min="0" step="1" required />
          </label>
          <button class="btn primary" type="submit" :disabled="loadingSubmit">
            {{ loadingSubmit ? 'Criando...' : 'Criar' }}
          </button>
          <p v-if="error" class="error">{{ error }}</p>
        </form>
      </div>

      <div class="table-card">
        <h3>Lista de produtos</h3>
        <div v-if="loadingList" class="skeleton-list">
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line"></div>
        </div>
        <div v-else-if="!products.length" class="empty">Nenhum produto ainda.</div>
        <table v-else>
          <thead>
            <tr>
              <th>SKU</th>
              <th>Nome</th>
              <th>Preco</th>
              <th>Estoque</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td>{{ product.sku }}</td>
              <td>{{ product.name }}</td>
              <td>R$ {{ Number(product.price).toFixed(2) }}</td>
              <td>{{ product.stock }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
