<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Finance Header & Sub-Nav -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl backdrop-blur-sm">
        <div>
          <h2 class="text-2xl font-black text-slate-100 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Financial Management & Accounting Engine
          </h2>
          <p class="text-xs text-slate-400 mt-1">Double-Entry Bookkeeping • Real-time Ledgers • Strict Non-Destructive Audit Trails</p>
        </div>
        
        <div class="flex items-center gap-2">
          <Link
            href="/finance/accounting"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-semibold tracking-wide transition-all shadow-md',
              $page.url.startsWith('/finance/accounting') ? 'bg-indigo-600 text-white shadow-indigo-600/20' : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
            ]"
          >
            Chart of Accounts & Ledgers
          </Link>
          <Link
            href="/finance/fees"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-semibold tracking-wide transition-all shadow-md',
              $page.url.startsWith('/finance/fees') ? 'bg-indigo-600 text-white shadow-indigo-600/20' : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
            ]"
          >
            Fee Collection & Receipts
          </Link>
        </div>
      </div>

      <slot></slot>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from './AdminLayout.vue';
</script>
