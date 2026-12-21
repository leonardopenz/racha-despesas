<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import axios from 'axios'

interface HealthResponse {
  status: string
  service: string
  version: string
  timestamp: string
}

type ConnectionState = 'checking' | 'online' | 'offline'

const health = ref<HealthResponse | null>(null)
const state = ref<ConnectionState>('checking')
const responseTimeMs = ref<number | null>(null)
const lastCheckedAt = ref<Date | null>(null)

let refreshTimer: number | undefined

const isChecking = computed(() => state.value === 'checking')
const isOnline = computed(() => state.value === 'online')

const statusLabel = computed(() => {
  if (isChecking.value) return 'Verificando'
  return isOnline.value ? 'API online' : 'API indisponível'
})

const statusDescription = computed(() => {
  if (isChecking.value) return 'Consultando o endpoint de saúde da API...'
  if (isOnline.value) return 'A comunicação entre a SPA e o Laravel está funcionando.'
  return 'Não foi possível alcançar a API. Confira se o backend está rodando.'
})

const formattedTimestamp = computed(() => {
  if (!health.value) return '—'

  return new Intl.DateTimeFormat('pt-BR', {
    dateStyle: 'short',
    timeStyle: 'medium',
  }).format(new Date(health.value.timestamp))
})

const formattedLastCheck = computed(() => {
  if (!lastCheckedAt.value) return '—'

  return new Intl.DateTimeFormat('pt-BR', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
  }).format(lastCheckedAt.value)
})

async function checkHealth() {
  state.value = 'checking'
  const startedAt = performance.now()

  try {
    const response = await axios.get<HealthResponse>('/api/v1/health', {
      timeout: 5000,
    })

    health.value = response.data
    responseTimeMs.value = Math.round(performance.now() - startedAt)
    state.value = response.data.status === 'ok' ? 'online' : 'offline'
  } catch {
    health.value = null
    responseTimeMs.value = null
    state.value = 'offline'
  } finally {
    lastCheckedAt.value = new Date()
  }
}

onMounted(() => {
  void checkHealth()
  refreshTimer = window.setInterval(() => {
    void checkHealth()
  }, 30_000)
})

onBeforeUnmount(() => {
  if (refreshTimer) {
    window.clearInterval(refreshTimer)
  }
})
</script>

<template>
  <main class="page">
    <div class="glow glow--one" aria-hidden="true"></div>
    <div class="glow glow--two" aria-hidden="true"></div>

    <section class="shell">
      <header class="topbar">
        <div class="brand">
          <span class="brand__mark" aria-hidden="true">÷</span>
          <span>Racha Despesas</span>
        </div>

        <span class="environment">Ambiente de desenvolvimento</span>
      </header>

      <div class="hero">
        <p class="eyebrow">Status do sistema</p>
        <h1>Dividir a conta sem transformar o fechamento em planilha.</h1>
        <p class="hero__description">
          Esta página confirma, em tempo real, se a interface em Vue está conversando com a API em
          Laravel.
        </p>
      </div>

      <section class="status-card" :class="`status-card--${state}`" aria-live="polite">
        <div class="status-card__header">
          <div>
            <p class="status-card__label">Saúde da API</p>
            <h2>{{ statusLabel }}</h2>
            <p>{{ statusDescription }}</p>
          </div>

          <span class="status-pill">
            <span class="status-pill__dot" aria-hidden="true"></span>
            {{ health?.status ?? (isChecking ? 'checking' : 'offline') }}
          </span>
        </div>

        <dl class="details">
          <div>
            <dt>Serviço</dt>
            <dd>{{ health?.service ?? '—' }}</dd>
          </div>

          <div>
            <dt>Versão</dt>
            <dd>{{ health?.version ?? '—' }}</dd>
          </div>

          <div>
            <dt>Endpoint</dt>
            <dd><code>GET /api/v1/health</code></dd>
          </div>

          <div>
            <dt>Tempo de resposta</dt>
            <dd>{{ responseTimeMs === null ? '—' : `${responseTimeMs} ms` }}</dd>
          </div>

          <div>
            <dt>Horário da API</dt>
            <dd>{{ formattedTimestamp }}</dd>
          </div>

          <div>
            <dt>Última verificação</dt>
            <dd>{{ formattedLastCheck }}</dd>
          </div>
        </dl>

        <div class="status-card__footer">
          <span>Verificação automática a cada 30 segundos</span>

          <button type="button" :disabled="isChecking" @click="checkHealth">
            {{ isChecking ? 'Verificando...' : 'Verificar agora' }}
          </button>
        </div>
      </section>

      <footer class="footer">
        <span>Laravel API</span>
        <span aria-hidden="true">•</span>
        <span>Vue 3 SPA</span>
        <span aria-hidden="true">•</span>
        <span>MySQL 8</span>
      </footer>
    </section>
  </main>
</template>

<style scoped>
.page {
  position: relative;
  min-height: 100vh;
  overflow: hidden;
  background:
    radial-gradient(circle at top left, rgb(34 197 94 / 16%), transparent 34rem),
    radial-gradient(circle at bottom right, rgb(59 130 246 / 18%), transparent 36rem),
    #0b1020;
}

.glow {
  position: absolute;
  width: 28rem;
  height: 28rem;
  border-radius: 999px;
  filter: blur(90px);
  opacity: 0.35;
  pointer-events: none;
}

.glow--one {
  top: -12rem;
  right: -8rem;
  background: #22c55e;
}

.glow--two {
  bottom: -14rem;
  left: -10rem;
  background: #2563eb;
}

.shell {
  position: relative;
  width: min(1120px, calc(100% - 2rem));
  margin: 0 auto;
  padding: 1.5rem 0 2rem;
}

.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 0.75rem 0;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  font-weight: 750;
  letter-spacing: -0.02em;
}

.brand__mark {
  display: grid;
  width: 2.5rem;
  height: 2.5rem;
  place-items: center;
  border-radius: 0.85rem;
  background: linear-gradient(135deg, #22c55e, #16a34a);
  color: #052e16;
  font-size: 1.6rem;
  font-weight: 900;
  line-height: 1;
  box-shadow: 0 12px 30px rgb(34 197 94 / 28%);
}

.environment {
  padding: 0.45rem 0.75rem;
  border: 1px solid rgb(148 163 184 / 24%);
  border-radius: 999px;
  color: #cbd5e1;
  background: rgb(15 23 42 / 58%);
  font-size: 0.82rem;
  font-weight: 650;
}

.hero {
  max-width: 780px;
  padding: clamp(3rem, 8vw, 6.5rem) 0 2.5rem;
}

.eyebrow {
  margin: 0 0 1rem;
  color: #4ade80;
  font-size: 0.82rem;
  font-weight: 800;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}

h1 {
  margin: 0;
  font-size: clamp(2.6rem, 7vw, 5.4rem);
  line-height: 0.98;
  letter-spacing: -0.055em;
}

.hero__description {
  max-width: 640px;
  margin: 1.5rem 0 0;
  color: #cbd5e1;
  font-size: clamp(1rem, 2vw, 1.2rem);
  line-height: 1.7;
}

.status-card {
  padding: clamp(1.25rem, 4vw, 2rem);
  border: 1px solid rgb(148 163 184 / 22%);
  border-radius: 1.5rem;
  background: rgb(15 23 42 / 76%);
  box-shadow: 0 24px 70px rgb(0 0 0 / 32%);
  backdrop-filter: blur(18px);
}

.status-card__header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1.5rem;
}

.status-card__label {
  margin: 0 0 0.5rem;
  color: #94a3b8;
  font-size: 0.8rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.status-card h2 {
  margin: 0;
  font-size: clamp(1.8rem, 4vw, 2.7rem);
  letter-spacing: -0.04em;
}

.status-card__header p:last-child {
  margin: 0.65rem 0 0;
  color: #cbd5e1;
  line-height: 1.6;
}

.status-pill {
  display: inline-flex;
  flex: 0 0 auto;
  align-items: center;
  gap: 0.55rem;
  padding: 0.55rem 0.8rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 800;
  text-transform: lowercase;
}

.status-pill__dot {
  width: 0.65rem;
  height: 0.65rem;
  border-radius: 999px;
  background: currentColor;
}

.status-card--online .status-pill {
  color: #86efac;
  background: rgb(34 197 94 / 14%);
}

.status-card--online .status-pill__dot {
  box-shadow: 0 0 0 0 rgb(74 222 128 / 55%);
  animation: pulse 1.8s infinite;
}

.status-card--checking .status-pill {
  color: #fde68a;
  background: rgb(245 158 11 / 14%);
}

.status-card--offline .status-pill {
  color: #fca5a5;
  background: rgb(239 68 68 / 14%);
}

.details {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1rem;
  margin: 2rem 0 0;
}

.details div {
  min-width: 0;
  padding: 1rem;
  border: 1px solid rgb(148 163 184 / 16%);
  border-radius: 1rem;
  background: rgb(2 6 23 / 38%);
}

.details dt {
  margin-bottom: 0.45rem;
  color: #94a3b8;
  font-size: 0.78rem;
  font-weight: 750;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.details dd {
  margin: 0;
  overflow-wrap: anywhere;
  font-weight: 700;
}

.details code {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
  font-size: 0.92rem;
}

.status-card__footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 1px solid rgb(148 163 184 / 16%);
  color: #94a3b8;
  font-size: 0.9rem;
}

button {
  border: 0;
  border-radius: 999px;
  padding: 0.75rem 1.1rem;
  background: #22c55e;
  color: #052e16;
  font-weight: 850;
  cursor: pointer;
  transition:
    transform 160ms ease,
    background 160ms ease,
    opacity 160ms ease;
}

button:hover:not(:disabled) {
  background: #4ade80;
  transform: translateY(-1px);
}

button:disabled {
  cursor: wait;
  opacity: 0.65;
}

.footer {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
  justify-content: center;
  padding: 2rem 0 0;
  color: #94a3b8;
  font-size: 0.9rem;
  font-weight: 650;
}

@keyframes pulse {
  70% {
    box-shadow: 0 0 0 0.55rem rgb(74 222 128 / 0%);
  }

  100% {
    box-shadow: 0 0 0 0 rgb(74 222 128 / 0%);
  }
}

@media (max-width: 760px) {
  .environment {
    display: none;
  }

  .status-card__header,
  .status-card__footer {
    align-items: stretch;
    flex-direction: column;
  }

  .status-pill {
    align-self: flex-start;
  }

  .details {
    grid-template-columns: 1fr;
  }

  button {
    width: 100%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .status-card--online .status-pill__dot {
    animation: none;
  }

  button {
    transition: none;
  }
}
</style>
