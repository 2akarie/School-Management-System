<template>
  <FinanceLayout>
    <div class="space-y-6">
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-xl font-bold text-slate-100">Financial Reports & Trial Balance Statements</h3>
          <p class="text-xs text-slate-400 mt-1">Real-time Income Statement (P&L), Trial Balance, and Student Fee Defaulter audit reports.</p>
        </div>
      </div>

      <!-- Financial P&L Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl">
          <span class="text-xs font-semibold uppercase text-slate-400">Total Recognized Revenue</span>
          <div class="mt-2 text-2xl font-bold font-mono text-emerald-400">${{ Number(summary.total_revenue).toFixed(2) }}</div>
        </div>

        <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl">
          <span class="text-xs font-semibold uppercase text-slate-400">Total Operating Expenses</span>
          <div class="mt-2 text-2xl font-bold font-mono text-rose-400">${{ Number(summary.total_expenses).toFixed(2) }}</div>
        </div>

        <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl">
          <span class="text-xs font-semibold uppercase text-slate-400">Net Operating Surplus (Profit)</span>
          <div class="mt-2 text-2xl font-bold font-mono" :class="summary.net_profit >= 0 ? 'text-indigo-400' : 'text-rose-400'">
            ${{ Number(summary.net_profit).toFixed(2) }}
          </div>
        </div>
      </div>

      <!-- Trial Balance Table -->
      <div class="space-y-4">
        <h4 class="text-base font-bold text-slate-100">Trial Balance Statement (Chart of Accounts Breakdown)</h4>
        <DataTable :columns="reportColumns" :items="accounts">
          <template #type="{ item }">
            <span class="uppercase text-xs font-semibold text-indigo-400">{{ item.type }}</span>
          </template>
          <template #current_balance="{ item }">
            <span class="font-mono font-bold text-slate-100">${{ Number(item.current_balance).toFixed(2) }}</span>
          </template>
        </DataTable>

        <h4 class="text-base font-bold text-slate-100 pt-4">Student Fee Defaulters & Outstanding Balances</h4>
        <DataTable :columns="unpaidColumns" :items="unpaidFees">
          <template #student_name="{ item }">
            <span class="font-semibold text-slate-200">{{ item.student?.first_name }} {{ item.student?.last_name }}</span>
          </template>
          <template #due_amount="{ item }">
            <span class="font-mono font-bold text-amber-400">${{ Number(item.due_amount).toFixed(2) }}</span>
          </template>
        </DataTable>
      </div>
    </div>
  </FinanceLayout>
</template>

<script setup>
import FinanceLayout from '@/Layouts/FinanceLayout.vue';
import DataTable from '@/Components/DataTable.vue';

defineProps({
  accounts: Array,
  summary: Object,
  unpaidFees: Array,
});

const reportColumns = [
  { key: 'code', label: 'Code' },
  { key: 'name', label: 'Account Name' },
  { key: 'type', label: 'Account Type' },
  { key: 'current_balance', label: 'Balance' },
];

const unpaidColumns = [
  { key: 'student_name', label: 'Student Name' },
  { key: 'due_amount', label: 'Outstanding Balance' },
  { key: 'status', label: 'Status' },
];
</script>
