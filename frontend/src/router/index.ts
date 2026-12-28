import { createRouter, createWebHistory, type RouterHistory } from 'vue-router'
import { useAutenticacaoStore } from '@/stores/autenticacao'
import HomeView from '../views/HomeView.vue'

declare module 'vue-router' {
  interface RouteMeta {
    exigeLogin?: boolean
    apenasVisitante?: boolean
  }
}

/** Só aceita caminho interno, para o ?destino= não levar a outro site. */
export function destinoSeguro(destino: unknown): string {
  return typeof destino === 'string' && /^\/(?![/\\])/.test(destino) ? destino : '/'
}

export function criarRoteador(historico: RouterHistory) {
  const roteador = createRouter({
    history: historico,
    routes: [
      { path: '/', name: 'inicio', component: HomeView, meta: { exigeLogin: true } },
      {
        path: '/entrar',
        name: 'entrar',
        component: () => import('../views/EntrarView.vue'),
        meta: { apenasVisitante: true },
      },
      {
        path: '/registro',
        name: 'registro',
        component: () => import('../views/RegistroView.vue'),
        meta: { apenasVisitante: true },
      },
      { path: '/about', name: 'about', component: () => import('../views/AboutView.vue') },
    ],
  })

  roteador.beforeEach(async (para) => {
    const autenticacao = useAutenticacaoStore()
    await autenticacao.verificar()

    if (para.meta.exigeLogin && !autenticacao.usuario) {
      return { name: 'entrar', query: { destino: para.fullPath } }
    }

    if (para.meta.apenasVisitante && autenticacao.usuario) return { name: 'inicio' }
  })

  return roteador
}

export default criarRoteador(createWebHistory(import.meta.env.BASE_URL))
