import { beforeEach, describe, expect, it } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { createMemoryHistory } from 'vue-router'
import { simularServidor } from '@/api/__tests__/servidor'
import { criarRoteador, destinoSeguro } from '@/router'

const ana = { data: { name: 'Ana', email: 'ana@example.com' } }

describe('guarda de rota', () => {
  beforeEach(() => setActivePinia(createPinia()))

  it('sem sessão, manda para entrar lembrando o destino', async () => {
    simularServidor(() => [401])
    const roteador = criarRoteador(createMemoryHistory())

    await roteador.push('/?aba=2')

    expect(roteador.currentRoute.value.name).toBe('entrar')
    expect(roteador.currentRoute.value.query.destino).toBe('/?aba=2')
  })

  it('com sessão, abre a rota e pergunta quem está logado uma só vez', async () => {
    const chamadas = simularServidor(() => [200, ana])
    const roteador = criarRoteador(createMemoryHistory())

    await roteador.push('/')
    await roteador.push('/about')

    expect(chamadas).toEqual(['GET /api/v1/perfil'])
  })

  it.each(['/entrar', '/registro'])('quem está logado não vê %s', async (caminho) => {
    simularServidor(() => [200, ana])
    const roteador = criarRoteador(createMemoryHistory())

    await roteador.push(caminho)

    expect(roteador.currentRoute.value.name).toBe('inicio')
  })

  it.each([
    ['https://outro.site', '/'],
    ['//outro.site', '/'],
    ['/\\outro.site', '/'],
    [undefined, '/'],
    ['/about', '/about'],
  ])('destino %s leva a %s', (destino, esperado) => {
    expect(destinoSeguro(destino)).toBe(esperado)
  })
})
