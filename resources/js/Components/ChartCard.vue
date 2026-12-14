<template>
  <div class="rounded-xl border border-slate-800 bg-slate-900/80 p-5 shadow-lg">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h4 class="text-base font-bold text-slate-100">{{ title }}</h4>
        <p v-if="subtitle" class="text-xs text-slate-400 mt-0.5">{{ subtitle }}</p>
      </div>
      <slot name="action"></slot>
    </div>
    <div class="w-full flex items-center justify-center min-h-[220px]">
      <slot>
        <div class="text-slate-500 text-sm flex flex-col items-center">
          <svg class="w-12 h-12 mb-2 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
          </svg>
          <span>Chart visualization slot</span>
        </div>
      </slot>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true,
  },
  subtitle: String,
});
</script>
