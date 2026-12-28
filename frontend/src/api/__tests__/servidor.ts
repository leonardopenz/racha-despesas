import { AxiosError, type AxiosResponse, type InternalAxiosRequestConfig } from 'axios'
import { cliente } from '@/api/cliente'

type Resposta = [status: number, data?: unknown]

/** Troca a rede por respostas combinadas no teste e anota as chamadas feitas. */
export function simularServidor(responder: (chamada: string) => Resposta | Promise<Resposta>) {
  const chamadas: string[] = []

  cliente.defaults.adapter = async (config: InternalAxiosRequestConfig) => {
    const chamada = `${config.method?.toUpperCase()} ${config.url}`
    chamadas.push(chamada)

    const [status, data] = await responder(chamada)
    const response: AxiosResponse = { status, statusText: '', data, headers: {}, config }

    if (status >= 400) throw new AxiosError('erro', 'ERR', config, null, response)

    return response
  }

  return chamadas
}
