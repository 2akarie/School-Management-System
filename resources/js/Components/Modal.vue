<template>
  <Teleport to="body">
    <Transition
      enter-active-class="ease-out duration-200"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="ease-in duration-150"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="show"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm p-4 sm:p-6 lg:p-8 flex items-center justify-center"
        @click.self="close"
      >
        <Transition
          enter-active-class="ease-out duration-200"
          enter-from-class="opacity-0 scale-95 translateY(10px)"
          enter-to-class="opacity-100 scale-100 translateY(0)"
          leave-active-class="ease-in duration-150"
          leave-from-class="opacity-100 scale-100 translateY(0)"
          leave-to-class="opacity-0 scale-95 translateY(10px)"
        >
          <div
            :class="[
              'w-full transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 p-6 shadow-2xl text-left transition-all',
              maxWidthClass
            ]"
          >
            <!-- Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
              <h3 class="text-lg font-bold text-slate-100 flex items-center gap-2">
                <slot name="title">{{ title }}</slot>
              </h3>
              <button
                @click="close"
                class="text-slate-400 hover:text-slate-200 hover:bg-slate-800 p-1.5 rounded-lg transition-colors"
              >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>

            <!-- Body -->
            <div class="py-4 text-slate-300">
              <slot></slot>
            </div>

            <!-- Footer -->
            <div v-if="$slots.footer" class="pt-4 border-t border-slate-800 flex justify-end gap-3">
              <slot name="footer"></slot>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, watch } from 'vue';

const props = defineProps({
  show: Boolean,
  title: String,
  maxWidth: {
    type: String,
    default: '2xl',
  },
});

const emit = defineEmits(['close']);

const close = () => {
  emit('close');
};

const maxWidthClass = computed(() => {
  return {
    sm: 'sm:max-w-sm',
    md: 'sm:max-w-md',
    lg: 'sm:max-w-lg',
    xl: 'sm:max-w-xl',
    '2xl': 'sm:max-w-2xl',
    '3xl': 'sm:max-w-3xl',
    '4xl': 'sm:max-w-4xl',
  }[props.maxWidth] || 'sm:max-w-2xl';
});

watch(() => props.show, (val) => {
  if (val) {
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = null;
  }
});
</script>
