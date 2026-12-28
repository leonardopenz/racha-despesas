import { ref } from 'vue'
import { defineStore } from 'pinia'
import { isAxiosError } from 'axios'
import { buscarCsrf, cliente } from '@/api/cliente'

export interface Usuario {
  name: string
  email: string
}

export interface DadosDeEntrada {
  email: string
  password: string
}

export interface DadosDeRegistro extends DadosDeEntrada {
  name: string
  password_confirmation: string
}

// Nada é guardado no navegador: ao carregar, a SPA pergunta à API quem está logado.
export const useAutenticacaoStore = defineStore('autenticacao', () => {
  const usuario = ref<Usuario | null>(null)
  const verificado = ref(false)

  async function carregarPerfil() {
    try {
      const resposta = await cliente.get<{ data: Usuario }>('/api/v1/perfil', {
        ignorarSessaoPerdida: true,
      })
      usuario.value = resposta.data.data
    } catch {
      usuario.value = null
    } finally {
      verificado.value = true
    }
  }

  async function verificar() {
    if (!verificado.value) await carregarPerfil()
  }

  async function iniciarSessao(rota: string, dados: DadosDeEntrada | DadosDeRegistro) {
    await buscarCsrf()

    try {
      const resposta = await cliente.post<{ data: Usuario }>(rota, dados)
      usuario.value = resposta.data.data
      verificado.value = true
    } catch (erro) {
      // 403: já havia sessão, aberta em outra aba.
      if (!isAxiosError(erro) || erro.response?.status !== 403) throw erro
      await carregarPerfil()
    }
  }

  const entrar = (dados: DadosDeEntrada) => iniciarSessao('/api/v1/entrar', dados)
  const registrar = (dados: DadosDeRegistro) => iniciarSessao('/api/v1/registro', dados)

  function limpar() {
    usuario.value = null
  }

  async function sair() {
    try {
      await cliente.post('/api/v1/sair')
    } catch (erro) {
      // 401: a sessão já tinha acabado no servidor.
      if (!isAxiosError(erro) || erro.response?.status !== 401) throw erro
    }

    limpar()
  }

  return { usuario, verificado, verificar, entrar, registrar, sair, limpar }
})
