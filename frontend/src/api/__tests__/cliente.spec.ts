import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { aoPerderSessao, cliente } from '@/api/cliente'
import { useAutenticacaoStore } from '@/stores/autenticacao'
import { simularServidor } from './servidor'

describe('cliente da API', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    aoPerderSessao(() => {})
  })

  it('no 419 busca o cookie de novo e repete a chamada uma vez', async () => {
    let tentativas = 0
    const chamadas = simularServidor((chamada) => {
      if (chamada === 'GET /sanctum/csrf-cookie') return [204]

      return ++tentativas === 1 ? [419] : [200, 'ok']
    })

    const resposta = await cliente.post('/api/v1/sair')

    expect(resposta.data).toBe('ok')
    expect(chamadas).toEqual(['POST /api/v1/sair', 'GET /sanctum/csrf-cookie', 'POST /api/v1/sair'])
  })

  it('não entra em laço quando o 419 se repete', async () => {
    const chamadas = simularServidor((chamada) =>
      chamada === 'GET /sanctum/csrf-cookie' ? [204] : [419],
    )

    await expect(cliente.post('/api/v1/sair')).rejects.toThrow('erro')

    expect(chamadas).toHaveLength(3)
  })

  it('no 401 limpa o usuário da store e avisa a aplicação', async () => {
    const autenticacao = useAutenticacaoStore()
    const irParaEntrar = vi.fn<() => void>()
    aoPerderSessao(() => {
      autenticacao.limpar()
      irParaEntrar()
    })
    autenticacao.usuario = { name: 'Ana', email: 'ana@example.com' }
    simularServidor(() => [401])

    await expect(cliente.get('/api/v1/qualquer')).rejects.toThrow('erro')

    expect(autenticacao.usuario).toBeNull()
    expect(irParaEntrar).toHaveBeenCalledOnce()
  })
})
