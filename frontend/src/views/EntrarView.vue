<script setup lang="ts">
import { reactive } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { useEnvio } from '@/composables/useEnvio'
import { destinoSeguro } from '@/router'
import { useAutenticacaoStore } from '@/stores/autenticacao'

const autenticacao = useAutenticacaoStore()
const rota = useRoute()
const roteador = useRouter()
const { enviando, erros, mensagem, enviar } = useEnvio()
const dados = reactive({ email: '', password: '' })

function entrar() {
  return enviar(async () => {
    await autenticacao.entrar({ ...dados })
    await roteador.push(destinoSeguro(rota.query.destino))
  })
}
</script>

<template>
  <main class="acesso">
    <h1>Entrar</h1>

    <form novalidate @submit.prevent="entrar">
      <label class="campo">
        E-mail
        <input
          v-model="dados.email"
          name="email"
          type="email"
          autocomplete="email"
          :aria-invalid="Boolean(erros.email)"
        />
        <span v-if="erros.email" class="erro">{{ erros.email[0] }}</span>
      </label>

      <label class="campo">
        Senha
        <input
          v-model="dados.password"
          name="password"
          type="password"
          autocomplete="current-password"
          :aria-invalid="Boolean(erros.password)"
        />
        <span v-if="erros.password" class="erro">{{ erros.password[0] }}</span>
      </label>

      <p v-if="mensagem" class="erro" role="alert">{{ mensagem }}</p>

      <button type="submit" :disabled="enviando">{{ enviando ? 'Entrando...' : 'Entrar' }}</button>
    </form>

    <p>
      Ainda não tem conta?
      <RouterLink :to="{ name: 'registro', query: rota.query }">Criar conta</RouterLink>
    </p>
  </main>
</template>

<style scoped src="../assets/acesso.css"></style>
