<template>
  <span
    :class="[
      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold tracking-wide transition-all duration-200 cursor-default select-none hover:scale-105 hover:shadow-sm',
      badgeStyles
    ]"
  >
    <span class="w-1.5 h-1.5 rounded-full" :class="dotStyles"></span>
    <slot>{{ formattedLabel }}</slot>
  </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: {
    type: String,
    required: true,
  },
  type: {
    type: String,
    default: 'default', // 'default', 'payment', 'payroll', 'journal'
  }
});

const formattedLabel = computed(() => {
  if (!props.status) return '';
  return props.status.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
});

const badgeStyles = computed(() => {
  const s = props.status?.toLowerCase();
  switch (s) {
    case 'paid':
    case 'completed':
    case 'fully_paid':
    case 'posted':
    case 'approved':
    case 'active':
      return 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/25 hover:bg-emerald-500/20 hover:border-emerald-500/40';

    case 'partial':
    case 'partially_paid':
    case 'advance_paid':
    case 'pending':
      return 'bg-amber-500/10 text-amber-500 border border-amber-500/25 hover:bg-amber-500/20 hover:border-amber-500/40';

    case 'unpaid':
    case 'failed':
    case 'rejected':
    case 'inactive':
    case 'withdrawn':
      return 'bg-rose-500/10 text-rose-500 border border-rose-500/25 hover:bg-rose-500/20 hover:border-rose-500/40';

    case 'voided':
    case 'repaid':
    case 'transferred':
      return 'bg-slate-500/10 text-slate-400 border border-slate-500/25 hover:bg-slate-500/20';

    default:
      return 'bg-indigo-500/10 text-indigo-500 border border-indigo-500/25 hover:bg-indigo-500/20 hover:border-indigo-500/40';
  }
});

const dotStyles = computed(() => {
  const s = props.status?.toLowerCase();
  switch (s) {
    case 'paid':
    case 'completed':
    case 'fully_paid':
    case 'posted':
    case 'approved':
    case 'active':
      return 'bg-emerald-500 animate-pulse';

    case 'partial':
    case 'partially_paid':
    case 'advance_paid':
    case 'pending':
      return 'bg-amber-500';

    case 'unpaid':
    case 'failed':
    case 'rejected':
    case 'inactive':
    case 'withdrawn':
      return 'bg-rose-500';

    default:
      return 'bg-slate-400';
  }
});
</script>
