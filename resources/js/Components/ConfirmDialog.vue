<template>
  <Modal :show="show" max-width="md" @close="cancel">
    <template #title>
      <span class="flex items-center gap-2 text-rose-400">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        {{ title || 'Confirm Action' }}
      </span>
    </template>
    <div class="py-2">
      <p class="text-slate-300 text-sm leading-relaxed">{{ message }}</p>
    </div>
    <template #footer>
      <button
        type="button"
        @click="cancel"
        class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-slate-200 hover:bg-slate-800 rounded-lg transition-colors"
      >
        Cancel
      </button>
      <button
        type="button"
        @click="confirm"
        :class="[
          'px-4 py-2 text-sm font-semibold text-white rounded-lg shadow-lg transition-all',
          danger ? 'bg-rose-600 hover:bg-rose-500 shadow-rose-600/20' : 'bg-indigo-600 hover:bg-indigo-500 shadow-indigo-600/20'
        ]"
      >
        {{ confirmText || 'Confirm' }}
      </button>
    </template>
  </Modal>
</template>

<script setup>
import Modal from './Modal.vue';

defineProps({
  show: Boolean,
  title: String,
  message: String,
  confirmText: String,
  danger: {
    type: Boolean,
    default: true,
  }
});

const emit = defineEmits(['confirm', 'cancel']);

const confirm = () => emit('confirm');
const cancel = () => emit('cancel');
</script>
