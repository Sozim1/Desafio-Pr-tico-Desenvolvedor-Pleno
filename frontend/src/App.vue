<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const isLogin = computed(() => route.name === 'entrar')

const logout = () => {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('auth_user')
  router.push({ name: 'entrar' })
}
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <div class="brand">
        <div class="brand-mark">S</div>
        <div>
          <div class="brand-title">SaaS Sales</div>
          <div class="brand-sub">Multi-tenant starter</div>
        </div>
      </div>
      <div class="topbar-actions">
        <span class="chip" v-if="!isLogin">API: http://localhost:8080</span>
        <button v-if="!isLogin" class="btn ghost" @click="logout">Sair</button>
      </div>
    </header>

    <nav v-if="!isLogin" class="subnav">
      <router-link to="/painel" class="nav-link">Painel</router-link>
      <router-link to="/lojas" class="nav-link">Lojas</router-link>
      <router-link to="/produtos" class="nav-link">Produtos</router-link>
      <router-link to="/clientes" class="nav-link">Clientes</router-link>
      <router-link to="/vendas" class="nav-link">Vendas</router-link>
    </nav>

    <main class="main-grid">
      <router-view />
    </main>
  </div>
</template>
