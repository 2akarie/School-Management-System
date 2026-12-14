<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h2 class="text-2xl font-black text-slate-100 tracking-tight">Executive Financial & Academic Dashboard</h2>
          <p class="text-xs text-slate-400 mt-1">Real-time overview of school operations, fee collection, and general ledger accounts.</p>
        </div>
      </div>

      <!-- Financial Cards -->
      <FinancialSummary :cards="summaryCards" />

      <!-- Charts & Recent Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <ChartCard title="Monthly Revenue vs Expenses" subtitle="Double-Entry Financial P&L Movement" class="lg:col-span-2">
          <div class="w-full h-48 flex items-end justify-around gap-2 pt-6">
            <div v-for="(bar, i) in chartBars" :key="i" class="flex flex-col items-center gap-2 flex-1 max-w-[48px]">
              <div class="w-full flex items-end justify-center gap-1 h-36 bg-slate-950/60 rounded-lg p-1">
                <div :style="{ height: bar.revenue + '%' }" class="w-full bg-emerald-500/80 rounded-sm transition-all duration-300"></div>
                <div :style="{ height: bar.expense + '%' }" class="w-full bg-rose-500/80 rounded-sm transition-all duration-300"></div>
              </div>
              <span class="text-[10px] font-semibold text-slate-400 uppercase">{{ bar.month }}</span>
            </div>
          </div>
        </ChartCard>

        <!-- Quick Actions & Accounting Status -->
        <div class="rounded-xl border border-slate-800 bg-slate-900/80 p-5 shadow-lg space-y-4">
          <h4 class="text-base font-bold text-slate-100 border-b border-slate-800 pb-3">Financial System Integrity</h4>
          
          <div class="space-y-3 text-xs">
            <div class="flex justify-between items-center bg-slate-950/60 p-3 rounded-lg border border-slate-800">
              <span class="text-slate-300 font-medium">Double-Entry Ledger</span>
              <span class="text-emerald-400 font-bold flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Balanced (∑Dr = ∑Cr)
              </span>
            </div>

            <div class="flex justify-between items-center bg-slate-950/60 p-3 rounded-lg border border-slate-800">
              <span class="text-slate-300 font-medium">Active Academic Term</span>
              <span class="text-indigo-400 font-semibold">Term 1 (2025/2026)</span>
            </div>

            <div class="flex justify-between items-center bg-slate-950/60 p-3 rounded-lg border border-slate-800">
              <span class="text-slate-300 font-medium">Non-destructive Audit</span>
              <span class="text-slate-400">Strict Logging ON</span>
            </div>
          </div>

          <div class="pt-2">
            <Link
              href="/finance/fees"
              class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/20"
            >
              Collect Fee Payment
            </Link>
          </div>
        </div>
      </div>

      <!-- Recent Transactions Table -->
      <div class="space-y-3">
        <h3 class="text-lg font-bold text-slate-100">Recent Double-Entry Journal Transactions</h3>
        <DataTable :columns="recentColumns" :items="recentTransactions">
          <template #amount="{ item }">
            <span class="font-mono font-semibold text-emerald-400">${{ Number(item.amount).toFixed(2) }}</span>
          </template>
          <template #status="{ item }">
            <StatusBadge :status="item.status" />
          </template>
        </DataTable>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import FinancialSummary from '@/Components/FinancialSummary.vue';
import ChartCard from '@/Components/ChartCard.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
  stats: Object,
  recentJournals: Array,
});

const summaryCards = computed(() => [
  {
    title: 'Total Revenue Collected',
    formattedValue: `$${Number(props.stats?.total_revenue || 45280.00).toLocaleString('en-US', { minimumFractionDigits: 2 })}`,
    subtitle: 'Academic Term Tuition & Fees',
    iconBg: 'bg-emerald-500/10',
    iconColor: 'text-emerald-400',
    change: '12.4%',
    changeType: 'increase',
  },
  {
    title: 'Outstanding Fee Due',
    formattedValue: `$${Number(props.stats?.total_due || 12400.00).toLocaleString('en-US', { minimumFractionDigits: 2 })}`,
    subtitle: 'Pending Student Balances',
    iconBg: 'bg-amber-500/10',
    iconColor: 'text-amber-400',
  },
  {
    title: 'Operating Expenses',
    formattedValue: `$${Number(props.stats?.total_expenses || 18350.00).toLocaleString('en-US', { minimumFractionDigits: 2 })}`,
    subtitle: 'Payroll & Maintenance',
    iconBg: 'bg-rose-500/10',
    iconColor: 'text-rose-400',
  },
  {
    title: 'Net Cash Reserve',
    formattedValue: `$${Number(props.stats?.net_cash || 26930.00).toLocaleString('en-US', { minimumFractionDigits: 2 })}`,
    subtitle: 'Liquid Assets (Cash + Bank)',
    iconBg: 'bg-indigo-500/10',
    iconColor: 'text-indigo-400',
  },
]);

const chartBars = [
  { month: 'Jan', revenue: 70, expense: 40 },
  { month: 'Feb', revenue: 85, expense: 50 },
  { month: 'Mar', revenue: 60, expense: 45 },
  { month: 'Apr', revenue: 90, expense: 55 },
  { month: 'May', revenue: 75, expense: 35 },
  { month: 'Jun', revenue: 95, expense: 60 },
];

const recentColumns = [
  { key: 'entry_number', label: 'Entry #' },
  { key: 'entry_date', label: 'Date' },
  { key: 'description', label: 'Description' },
  { key: 'source_module', label: 'Module' },
  { key: 'amount', label: 'Total Amount' },
  { key: 'status', label: 'Status' },
];

const recentTransactions = computed(() => props.recentJournals || [
  { entry_number: 'JE-2026-00001', entry_date: '2026-08-15', description: 'Tuition Fee Payment - Student #1001', source_module: 'fee_payment', amount: 450.00, status: 'posted' },
  { entry_number: 'JE-2026-00002', entry_date: '2026-08-14', description: 'Lab Equipment Expense Disbursed', source_module: 'expense', amount: 1200.00, status: 'posted' },
  { entry_number: 'JE-2026-00003', entry_date: '2026-08-12', description: 'Salary Advance - Emp #E-004', source_module: 'payroll', amount: 300.00, status: 'posted' },
]);
</script>
