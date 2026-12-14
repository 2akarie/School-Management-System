<template>
  <div class="relative rounded-lg shadow-sm">
    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
      <span class="text-slate-400 font-semibold text-sm">{{ currencySymbol }}</span>
    </div>
    <input
      type="number"
      step="0.01"
      min="0"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      :placeholder="placeholder"
      :disabled="disabled"
      :class="[
        'block w-full rounded-lg border-0 py-2.5 pl-8 pr-4 text-slate-100 bg-slate-900/80 ring-1 ring-inset ring-slate-700/80 placeholder:text-slate-500 focus:ring-2 focus:ring-indigo-500 focus:bg-slate-900 sm:text-sm sm:leading-6 font-mono transition-all duration-150',
        disabled ? 'opacity-50 cursor-not-allowed bg-slate-950' : '',
        error ? 'ring-rose-500/80 focus:ring-rose-500' : ''
      ]"
    />
  </div>
  <p v-if="error" class="mt-1 text-xs text-rose-400">{{ error }}</p>
</template>

<script setup>
defineProps({
  modelValue: [Number, String],
  currencySymbol: {
    type: String,
    default: '$',
  },
  placeholder: {
    type: String,
    default: '0.00',
  },
  disabled: Boolean,
  error: String,
});

defineEmits(['update:modelValue']);
</script>
