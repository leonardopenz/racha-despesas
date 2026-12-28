import './assets/main.css'

import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './App.vue'
import router from './router'
import { aoPerderSessao } from './api/cliente'
import { useAutenticacaoStore } from './stores/autenticacao'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

aoPerderSessao(() => {
  useAutenticacaoStore(pinia).limpar()

  const atual = router.currentRoute.value
  if (atual.meta.exigeLogin) {
    void router.push({ name: 'entrar', query: { destino: atual.fullPath } })
  }
})

app.mount('#app')
