import { createRouter, createWebHistory } from 'vue-router'
import EntrarView from '../views/EntrarView.vue'
import PainelView from '../views/PainelView.vue'
import LojasView from '../views/LojasView.vue'
import ProdutosView from '../views/ProdutosView.vue'
import ClientesView from '../views/ClientesView.vue'
import VendasView from '../views/VendasView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', redirect: '/entrar' },
    { path: '/entrar', name: 'entrar', component: EntrarView },
    { path: '/painel', name: 'painel', component: PainelView },
    { path: '/lojas', name: 'lojas', component: LojasView },
    { path: '/produtos', name: 'produtos', component: ProdutosView },
    { path: '/clientes', name: 'clientes', component: ClientesView },
    { path: '/vendas', name: 'vendas', component: VendasView },
  ],
})

router.beforeEach((to) => {
  const token = localStorage.getItem('auth_token')
  if (to.name !== 'entrar' && !token) {
    return { name: 'entrar' }
  }
  if (to.name === 'entrar' && token) {
    return { name: 'painel' }
  }
  return true
})

export default router
