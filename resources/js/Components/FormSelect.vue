<template>
  <div>
    <label v-if="label" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
      {{ label }}
      <span v-if="required" class="text-rose-400">*</span>
    </label>
    <select
      :value="modelValue"
      @change="$emit('update:modelValue', $event.target.value)"
      :disabled="disabled"
      :required="required"
      :class="[
        'block w-full rounded-lg border-0 py-2.5 px-3.5 text-slate-100 bg-slate-900/80 ring-1 ring-inset ring-slate-700/80 focus:ring-2 focus:ring-indigo-500 focus:bg-slate-900 text-sm transition-all duration-150',
        disabled ? 'opacity-50 cursor-not-allowed bg-slate-950' : '',
        error ? 'ring-rose-500/80 focus:ring-rose-500' : ''
      ]"
    >
      <option v-if="placeholder" value="" disabled selected>{{ placeholder }}</option>
      <option
        v-for="option in options"
        :key="option.value ?? option.id"
        :value="option.value ?? option.id"
      >
        {{ option.label ?? option.name }}
      </option>
    </select>
    <p v-if="error" class="mt-1 text-xs text-rose-400">{{ error }}</p>
  </div>
</template>

<script setup>
defineProps({
  modelValue: [String, Number],
  label: String,
  options: {
    type: Array,
    default: () => [],
  },
  placeholder: String,
  disabled: Boolean,
  required: Boolean,
  error: String,
});

defineEmits(['update:modelValue']);
</script>
