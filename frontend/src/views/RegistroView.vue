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
const dados = reactive({ name: '', email: '', password: '', password_confirmation: '' })

function registrar() {
  return enviar(async () => {
    await autenticacao.registrar({ ...dados })
    await roteador.push(destinoSeguro(rota.query.destino))
  })
}
</script>

<template>
  <main class="acesso">
    <h1>Criar conta</h1>

    <form novalidate @submit.prevent="registrar">
      <label class="campo">
        Nome
        <input
          v-model="dados.name"
          name="name"
          autocomplete="name"
          :aria-invalid="Boolean(erros.name)"
        />
        <span v-if="erros.name" class="erro">{{ erros.name[0] }}</span>
      </label>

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
          autocomplete="new-password"
          :aria-invalid="Boolean(erros.password)"
        />
        <span v-if="erros.password" class="erro">{{ erros.password[0] }}</span>
      </label>

      <label class="campo">
        Confirmar senha
        <input
          v-model="dados.password_confirmation"
          name="password_confirmation"
          type="password"
          autocomplete="new-password"
        />
      </label>

      <p v-if="mensagem" class="erro" role="alert">{{ mensagem }}</p>

      <button type="submit" :disabled="enviando">
        {{ enviando ? 'Criando...' : 'Criar conta' }}
      </button>
    </form>

    <p>
      Já tem conta?
      <RouterLink :to="{ name: 'entrar', query: rota.query }">Entrar</RouterLink>
    </p>
  </main>
</template>

<style scoped src="../assets/acesso.css"></style>
