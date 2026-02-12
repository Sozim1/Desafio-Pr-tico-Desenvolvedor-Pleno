<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '../services/api'

const sales = ref([])
const products = ref([])
const customers = ref([])
const loadingList = ref(false)
const loadingSubmit = ref(false)
const loadingReport = ref(false)
const error = ref('')

const form = reactive({
  customer_id: '',
  items: [
    { product_id: '', qty: 1, unit_price: '' },
  ],
})

const load = async () => {
  loadingList.value = true
  error.value = ''
  try {
    const [salesRes, productsRes, customersRes] = await Promise.all([
      api.get('/api/v1/vendas'),
      api.get('/api/v1/produtos'),
      api.get('/api/v1/clientes'),
    ])
    sales.value = salesRes.data.data || []
    products.value = productsRes.data.data || []
    customers.value = customersRes.data.data || []
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao carregar vendas'
  } finally {
    loadingList.value = false
  }
}

const addItem = () => {
  form.items.push({ product_id: '', qty: 1, unit_price: '' })
}

const removeItem = (index) => {
  if (form.items.length === 1) return
  form.items.splice(index, 1)
}

const createSale = async () => {
  error.value = ''
  loadingSubmit.value = true
  try {
    const payload = {
      customer_id: form.customer_id ? Number(form.customer_id) : null,
      items: form.items.map((item) => ({
        product_id: Number(item.product_id),
        qty: Number(item.qty),
        unit_price: item.unit_price === '' ? undefined : Number(item.unit_price),
      })),
    }
    await api.post('/api/v1/vendas', payload)
    form.customer_id = ''
    form.items = [{ product_id: '', qty: 1, unit_price: '' }]
    await load()
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao criar venda'
  } finally {
    loadingSubmit.value = false
  }
}

const exportReport = async () => {
  error.value = ''
  loadingReport.value = true
  try {
    await api.post('/api/v1/relatorios/vendas')
    alert('Relatorio solicitado. Confira em storage/app/reports no backend.')
  } catch (err) {
    error.value = err?.response?.data?.message || 'Falha ao exportar relatorio'
  } finally {
    loadingReport.value = false
  }
}

onMounted(load)
</script>

<template>
  <section class="page">
    <div class="page-head">
      <div>
        <p class="eyebrow">Vendas</p>
        <h1>Fluxo de vendas</h1>
        <p class="muted">Registre vendas e mantenha o estoque correto.</p>
      </div>
      <div class="page-actions">
        <button class="btn ghost" @click="load" :disabled="loadingList">
          {{ loadingList ? 'Atualizando...' : 'Atualizar' }}
        </button>
        <button class="btn ghost" @click="exportReport" :disabled="loadingReport">
          {{ loadingReport ? 'Exportando...' : 'Exportar PDF' }}
        </button>
      </div>
    </div>

    <div class="page-grid">
      <div class="card">
        <h3>Nova venda</h3>
        <form class="form" @submit.prevent="createSale">
          <label>
            <span>Cliente</span>
            <select v-model="form.customer_id" :disabled="loadingList">
              <option value="">Balcao (sem cliente)</option>
              <option v-if="loadingList" value="" disabled>Carregando clientes...</option>
              <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                {{ customer.name }}
              </option>
            </select>
          </label>

          <div class="items">
            <div class="item" v-for="(item, index) in form.items" :key="index">
              <label>
                <span>Produto</span>
                <select v-model="item.product_id" required :disabled="loadingList">
                  <option value="">Selecione o produto</option>
                  <option v-if="loadingList" value="" disabled>Carregando produtos...</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">
                    {{ product.name }} ({{ product.stock }})
                  </option>
                </select>
              </label>
              <label>
                <span>Qtd</span>
                <input v-model.number="item.qty" type="number" min="1" required />
              </label>
              <label>
                <span>Preco unitario</span>
                <input v-model="item.unit_price" type="number" min="0" step="0.01" placeholder="auto" />
              </label>
              <button type="button" class="btn ghost" @click="removeItem(index)">Remover</button>
            </div>
          </div>

          <button type="button" class="btn ghost" @click="addItem" :disabled="loadingSubmit">Adicionar item</button>
          <button class="btn primary" type="submit" :disabled="loadingSubmit">
            {{ loadingSubmit ? 'Criando...' : 'Criar venda' }}
          </button>
          <p v-if="error" class="error">{{ error }}</p>
        </form>
      </div>

      <div class="table-card">
        <h3>Vendas recentes</h3>
        <div v-if="loadingList" class="skeleton-table">
          <div class="skeleton skeleton-row"></div>
          <div class="skeleton skeleton-row"></div>
          <div class="skeleton skeleton-row"></div>
          <div class="skeleton skeleton-row"></div>
          <div class="skeleton skeleton-row"></div>
        </div>
        <div v-else-if="!sales.length" class="empty">Nenhuma venda ainda.</div>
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
    </div>
  </section>
</template>
