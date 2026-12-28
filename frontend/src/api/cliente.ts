import axios, { isAxiosError } from 'axios'

declare module 'axios' {
  interface AxiosRequestConfig {
    repetida?: boolean
    ignorarSessaoPerdida?: boolean
  }
}

// Sessão por cookie, sem token no navegador: docs/tecnica/decisoes/0003.
export const cliente = axios.create({
  headers: { Accept: 'application/json' },
  withCredentials: true,
})

export function buscarCsrf() {
  return cliente.get('/sanctum/csrf-cookie')
}

let tratarSessaoPerdida: () => void = () => {}

export function aoPerderSessao(tratar: () => void) {
  tratarSessaoPerdida = tratar
}

cliente.interceptors.response.use(undefined, async (erro: unknown) => {
  if (!isAxiosError(erro) || !erro.config) throw erro

  const { config, response } = erro

  // 419: token CSRF vencido. Busca outro e tenta só mais uma vez.
  if (response?.status === 419 && !config.repetida) {
    config.repetida = true
    await buscarCsrf()

    return cliente(config)
  }

  if (response?.status === 401 && !config.ignorarSessaoPerdida) tratarSessaoPerdida()

  throw erro
})
