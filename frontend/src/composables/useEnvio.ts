import { ref } from 'vue'
import { isAxiosError } from 'axios'

type ErrosPorCampo = Record<string, string[]>

/** Estado de envio de um formulário: carregando, erros por campo e erro geral. */
export function useEnvio() {
  const enviando = ref(false)
  const erros = ref<ErrosPorCampo>({})
  const mensagem = ref('')

  async function enviar(acao: () => Promise<void>) {
    enviando.value = true
    erros.value = {}
    mensagem.value = ''

    try {
      await acao()
    } catch (erro) {
      const resposta = isAxiosError(erro) ? erro.response : undefined

      if (resposta?.status === 422) {
        erros.value = resposta.data.errors
      } else if (resposta?.status === 429) {
        mensagem.value = resposta.data.message
      } else {
        mensagem.value = 'Não foi possível concluir. Tente novamente.'
      }
    } finally {
      enviando.value = false
    }
  }

  return { enviando, erros, mensagem, enviar }
}
