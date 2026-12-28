import { beforeEach, describe, expect, it } from 'vitest'
import { flushPromises, mount } from '@vue/test-utils'
import { createPinia, setActivePinia, type Pinia } from 'pinia'
import { createMemoryHistory } from 'vue-router'
import { simularServidor } from '@/api/__tests__/servidor'
import App from '@/App.vue'
import { criarRoteador } from '@/router'

const ana = { data: { name: 'Ana', email: 'ana@example.com' } }

describe('telas de acesso', () => {
  let pinia: Pinia

  beforeEach(() => {
    pinia = createPinia()
    setActivePinia(pinia)
    localStorage.clear()
  })

  async function abrir(caminho: string) {
    const roteador = criarRoteador(createMemoryHistory())
    await roteador.push(caminho)
    const tela = mount(App, { global: { plugins: [pinia, roteador] } })
    await flushPromises()

    return { tela, roteador }
  }

  async function enviarEntrada(tela: Awaited<ReturnType<typeof abrir>>['tela']) {
    await tela.get('input[name="email"]').setValue('ana@example.com')
    await tela.get('input[name="password"]').setValue('segredo-123')
    await tela.get('form').trigger('submit')
    await flushPromises()
  }

  it('entra, volta ao destino e não guarda nada no navegador', async () => {
    const chamadas = simularServidor((chamada) => {
      if (chamada === 'GET /api/v1/perfil') return [401]
      if (chamada === 'GET /sanctum/csrf-cookie') return [204]

      return [200, ana]
    })
    const { tela, roteador } = await abrir('/?aba=2')

    await enviarEntrada(tela)

    expect(chamadas).toEqual([
      'GET /api/v1/perfil',
      'GET /sanctum/csrf-cookie',
      'POST /api/v1/entrar',
    ])
    expect(roteador.currentRoute.value.fullPath).toBe('/?aba=2')
    expect(tela.text()).toContain('Olá, Ana')
    expect(localStorage.length).toBe(0)
  })

  it('mostra o erro no campo e desabilita o botão enquanto envia', async () => {
    let responder = () => {}
    simularServidor((chamada) => {
      if (chamada === 'GET /api/v1/perfil') return [401]
      if (chamada === 'GET /sanctum/csrf-cookie') return [204]

      return new Promise((resolver) => {
        responder = () => resolver([422, { errors: { email: ['E-mail ou senha incorretos.'] } }])
      })
    })
    const { tela } = await abrir('/entrar')

    await enviarEntrada(tela)
    expect(tela.get('button').attributes('disabled')).toBeDefined()

    responder()
    await flushPromises()

    expect(tela.get('.campo .erro').text()).toBe('E-mail ou senha incorretos.')
    expect(tela.get('button').attributes('disabled')).toBeUndefined()
  })

  it('no registro, mostra cada erro e o aviso de muitas tentativas', async () => {
    let resposta: [number, unknown] = [422, { errors: { name: ['Informe o nome.'] } }]
    simularServidor((chamada) => {
      if (chamada === 'GET /api/v1/perfil') return [401]
      if (chamada === 'GET /sanctum/csrf-cookie') return [204]

      return resposta
    })
    const { tela } = await abrir('/registro')

    await tela.get('form').trigger('submit')
    await flushPromises()
    expect(tela.text()).toContain('Informe o nome.')

    resposta = [429, { message: 'Muitas tentativas.' }]
    await tela.get('form').trigger('submit')
    await flushPromises()
    expect(tela.get('[role="alert"]').text()).toBe('Muitas tentativas.')
  })

  it('sair chama a API e volta para entrar', async () => {
    const chamadas = simularServidor((chamada) =>
      chamada === 'POST /api/v1/sair' ? [204] : [200, ana],
    )
    const { tela, roteador } = await abrir('/')

    await tela.get('button').trigger('click')
    await flushPromises()

    expect(chamadas).toContain('POST /api/v1/sair')
    expect(roteador.currentRoute.value.name).toBe('entrar')
  })
})
