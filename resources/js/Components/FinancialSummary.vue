<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div
      v-for="card in cards"
      :key="card.title"
      class="rounded-xl border border-slate-800 bg-slate-900/80 p-5 shadow-lg relative overflow-hidden transition-all duration-200 hover:border-slate-700 hover:shadow-indigo-500/5"
    >
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ card.title }}</span>
        <div :class="['p-2 rounded-lg', card.iconBg]">
          <component :is="card.icon" class="w-5 h-5" :class="card.iconColor" />
        </div>
      </div>
      <div class="mt-4 flex items-baseline justify-between">
        <span class="text-2xl font-bold font-mono text-slate-100">{{ card.formattedValue }}</span>
        <span
          v-if="card.change"
          :class="[
            'text-xs font-semibold flex items-center gap-1',
            card.changeType === 'increase' ? 'text-emerald-400' : 'text-rose-400'
          ]"
        >
          {{ card.changeType === 'increase' ? '↑' : '↓' }} {{ card.change }}
        </span>
      </div>
      <p v-if="card.subtitle" class="mt-1 text-xs text-slate-500">{{ card.subtitle }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  cards: {
    type: Array,
    required: true,
  }
});
</script>
