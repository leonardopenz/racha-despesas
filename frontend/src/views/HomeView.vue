<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useEnvio } from '@/composables/useEnvio'
import { useAutenticacaoStore } from '@/stores/autenticacao'

const autenticacao = useAutenticacaoStore()
const roteador = useRouter()
const { enviando, mensagem, enviar } = useEnvio()

function sair() {
  return enviar(async () => {
    await autenticacao.sair()
    await roteador.push({ name: 'entrar' })
  })
}
</script>

<template>
  <main class="acesso">
    <h1>Olá, {{ autenticacao.usuario?.name }}</h1>
    <p>Seus eventos vão aparecer aqui.</p>

    <p v-if="mensagem" class="erro" role="alert">{{ mensagem }}</p>

    <button type="button" :disabled="enviando" @click="sair">
      {{ enviando ? 'Saindo...' : 'Sair' }}
    </button>
  </main>
</template>

<style scoped src="../assets/acesso.css"></style>
