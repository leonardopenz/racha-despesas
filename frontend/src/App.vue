<script setup lang="ts">
import { RouterView } from 'vue-router'
import { useAutenticacaoStore } from '@/stores/autenticacao'

const autenticacao = useAutenticacaoStore()
</script>

<template>
  <RouterView v-if="autenticacao.verificado" />
  <p v-else role="status">Carregando...</p>
</template>
