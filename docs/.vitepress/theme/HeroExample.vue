<script setup lang="ts">
import { computed } from 'vue'
import { useData } from 'vitepress'

const { lang } = useData()
const labels = computed(() =>
  lang.value.startsWith('pt')
    ? { visitor: 'O que a pessoa vê', program: 'O que o programa lê', name: 'Tênis Runner One', price: 'R$ 399,90', stock: 'Em estoque' }
    : { visitor: 'What a person sees', program: 'What a program reads', name: 'Runner One', price: 'R$ 399.90', stock: 'In stock' },
)
const facts = computed(() => [
  ['@type', '"Product"'],
  ['name', `"${labels.value.name}"`],
  ['price', '399.90'],
  ['priceCurrency', '"BRL"'],
  ['availability', '"InStock"'],
])
</script>

<template>
  <div class="hero-example">
    <figure>
      <figcaption>{{ labels.visitor }}</figcaption>
      <p class="name">{{ labels.name }}</p>
      <p class="price">{{ labels.price }}</p>
      <p class="stock">{{ labels.stock }}</p>
    </figure>
    <figure class="program">
      <figcaption>{{ labels.program }}</figcaption>
      <dl>
        <div v-for="[key, value] in facts" :key="key">
          <dt>{{ key }}</dt>
          <dd>{{ value }}</dd>
        </div>
      </dl>
    </figure>
  </div>
</template>

<style scoped>
.hero-example {
  width: 100%;
  max-width: 400px;
  margin: 0 auto;
  text-align: left;
}

figure {
  margin: 0;
  padding: 20px 24px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 12px;
  background: var(--vp-c-bg);
}

.program {
  margin-top: 16px;
  border-color: var(--vp-c-brand-1);
  background: var(--vp-c-bg-soft);
}

figcaption {
  margin-bottom: 10px;
  color: var(--vp-c-text-2);
  font-size: 13px;
  font-weight: 500;
}

.name {
  font-size: 20px;
  font-weight: 600;
}

.price {
  margin-top: 4px;
  font-size: 18px;
}

.stock {
  margin-top: 4px;
  color: var(--vp-c-text-2);
  font-size: 14px;
}

dl {
  margin: 0;
  font-family: var(--vp-font-family-mono);
  font-size: 14px;
  line-height: 1.8;
}

dl div {
  display: flex;
  gap: 12px;
}

dt {
  flex: 0 0 116px;
  color: var(--vp-c-brand-1);
}

dd {
  margin: 0;
  overflow-wrap: anywhere;
}
</style>
