<template>
  <FinanceLayout>
    <div class="space-y-6">
      <!-- Flash Alert -->
      <Transition
        enter-active-class="ease-out duration-200"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="ease-in duration-150"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-2"
      >
        <div v-if="$page.props.flash?.success" class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center justify-between shadow-lg">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ $page.props.flash.success }}</span>
          </div>
        </div>
      </Transition>

      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div>
          <h3 class="text-xl font-bold text-slate-100 flex items-center gap-2">
            <svg class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            Financial Accounts & Vault Overview (Sanduuqyada Maaliyadda)
          </h3>
          <p class="text-xs text-slate-400 mt-1">Click on any account vault card to enter inside and view all detailed ledger transactions.</p>
        </div>

        <div class="flex items-center gap-3">
          <button
            @click="showDepositModal = true"
            class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition-all shadow-lg shadow-emerald-600/20 flex items-center gap-1.5"
          >
            + Fund / Deposit Vault
          </button>
          <button
            @click="viewMode = viewMode === 'simple' ? 'advanced' : 'simple'"
            class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold border border-slate-700 transition-colors"
          >
            {{ viewMode === 'simple' ? '⚙️ Advanced View' : '✨ Simple View' }}
          </button>
          <button
            @click="showCreateModal = true"
            class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/20"
          >
            + Add New Account
          </button>
        </div>
      </div>

      <!-- Category Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl relative overflow-hidden">
          <div class="flex justify-between items-center text-slate-400 text-xs font-semibold uppercase tracking-wider">
            <span>💵 Cash & Liquid Vaults (Hantida)</span>
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          </div>
          <div class="mt-2 text-2xl font-bold font-mono text-emerald-400">${{ Number(totals?.cash || 0).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</div>
          <p class="text-[11px] text-slate-500 mt-1">Cash on Hand, Bank, Mobile Money</p>
        </div>

        <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl relative overflow-hidden">
          <div class="flex justify-between items-center text-slate-400 text-xs font-semibold uppercase tracking-wider">
            <span>📥 School Income (Dakhliga)</span>
          </div>
          <div class="mt-2 text-2xl font-bold font-mono text-cyan-400">${{ Number(totals?.revenue || 0).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</div>
          <p class="text-[11px] text-slate-500 mt-1">Tuition Fees & Registration Income</p>
        </div>

        <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl relative overflow-hidden">
          <div class="flex justify-between items-center text-slate-400 text-xs font-semibold uppercase tracking-wider">
            <span>📤 Operating Expenses (Kharashka)</span>
          </div>
          <div class="mt-2 text-2xl font-bold font-mono text-rose-400">${{ Number(totals?.expenses || 0).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</div>
          <p class="text-[11px] text-slate-500 mt-1">Salaries, Maintenance & Utilities</p>
        </div>
      </div>

      <!-- Tab Navigation -->
      <div class="flex border-b border-slate-800 gap-2">
        <button
          v-for="tab in tabs"
          :key="tab.key"
          @click="activeTab = tab.key"
          :class="[
            'px-4 py-2.5 text-xs font-bold transition-all border-b-2 -mb-px',
            activeTab === tab.key
              ? 'border-indigo-500 text-indigo-400 bg-indigo-500/10 rounded-t-xl'
              : 'border-transparent text-slate-400 hover:text-slate-200'
          ]"
        >
          {{ tab.label }} ({{ getFilteredAccounts(tab.key).length }})
        </button>
      </div>

      <!-- Simple Accounts Cards Grid (Clickable to Drill Down) -->
      <div v-if="viewMode === 'simple'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
          v-for="account in getFilteredAccounts(activeTab)"
          :key="account.id"
          @click="openAccountLedger(account)"
          class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-lg hover:border-indigo-500/60 hover:shadow-indigo-500/10 cursor-pointer transition-all duration-200 group"
        >
          <div class="flex items-center justify-between">
            <span class="text-xs font-mono font-bold text-indigo-400">#{{ account.code }}</span>
            <span
              :class="[
                'px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider',
                getTypeBadge(account.type)
              ]"
            >
              {{ getFriendlyTypeName(account.type) }}
            </span>
          </div>

          <h4 class="text-base font-bold text-slate-100 mt-3 group-hover:text-indigo-400 transition-colors flex items-center justify-between">
            <span>{{ account.name }}</span>
            <svg class="w-4 h-4 text-slate-500 group-hover:text-indigo-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </h4>
          <p class="text-xs text-slate-400 mt-0.5">{{ account.sub_category || 'Main Vault' }}</p>

          <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
            <span class="text-xs text-slate-500">Current Balance:</span>
            <span class="text-lg font-bold font-mono text-slate-100">${{ Number(account.current_balance).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</span>
          </div>
        </div>
      </div>

      <!-- Advanced Accounts Table -->
      <div v-else>
        <DataTable :columns="accountColumns" :items="getFilteredAccounts(activeTab)">
          <template #type="{ item }">
            <span
              :class="[
                'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider',
                getTypeBadge(item.type)
              ]"
            >
              {{ getFriendlyTypeName(item.type) }}
            </span>
          </template>
          <template #current_balance="{ item }">
            <span class="font-mono font-bold text-slate-100">
              ${{ Number(item.current_balance).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
          </template>
          <template #actions="{ item }">
            <button
              @click="openAccountLedger(item)"
              class="px-3 py-1.5 rounded-lg bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 hover:bg-indigo-600/40 text-xs font-semibold transition-colors"
            >
              Drill Down / Ledger
            </button>
          </template>
        </DataTable>
      </div>

      <!-- Ledger Transactions Drill-Down Modal -->
      <Modal :show="showLedgerModal" title="Vault Ledger Transactions History" max-width="4xl" @close="showLedgerModal = false">
        <div v-if="selectedAccount" class="space-y-4">
          <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 flex flex-wrap items-center justify-between gap-4">
            <div>
              <span class="text-xs font-mono font-bold text-indigo-400">#{{ selectedAccount.code }}</span>
              <h4 class="text-lg font-bold text-slate-100">{{ selectedAccount.name }}</h4>
              <p class="text-xs text-slate-400">{{ getFriendlyTypeName(selectedAccount.type) }} • {{ selectedAccount.sub_category || 'Main Vault' }}</p>
            </div>
            <div class="text-right">
              <span class="text-xs text-slate-400 block">Live Balance</span>
              <span class="text-2xl font-bold font-mono text-emerald-400">${{ Number(selectedAccount.current_balance).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</span>
            </div>
          </div>

          <div class="overflow-x-auto rounded-xl border border-slate-800 bg-slate-950/60">
            <table class="w-full text-left text-xs text-slate-300">
              <thead class="bg-slate-900 uppercase font-semibold text-slate-400 border-b border-slate-800">
                <tr>
                  <th class="px-4 py-3">Date</th>
                  <th class="px-4 py-3">Reference / Entry #</th>
                  <th class="px-4 py-3">Description / Memo</th>
                  <th class="px-4 py-3 text-right">Debit (+)</th>
                  <th class="px-4 py-3 text-right">Credit (-)</th>
                  <th class="px-4 py-3 text-right">Running Balance</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-800/60 font-mono">
                <tr v-if="!selectedAccount.general_ledgers || selectedAccount.general_ledgers.length === 0">
                  <td colspan="6" class="text-center py-8 text-slate-500 font-sans">No transactions recorded for this vault account yet.</td>
                </tr>
                <tr v-for="gl in selectedAccount.general_ledgers" :key="gl.id" class="hover:bg-slate-900/40">
                  <td class="px-4 py-3 font-sans text-slate-300">{{ gl.transaction_date }}</td>
                  <td class="px-4 py-3 font-bold text-indigo-400">{{ gl.journal_entry_line?.journal_entry?.entry_number || 'N/A' }}</td>
                  <td class="px-4 py-3 font-sans text-slate-200">{{ gl.journal_entry_line?.memo || gl.journal_entry_line?.journal_entry?.description }}</td>
                  <td class="px-4 py-3 text-right text-emerald-400">{{ Number(gl.debit) > 0 ? '+$' + Number(gl.debit).toFixed(2) : '-' }}</td>
                  <td class="px-4 py-3 text-right text-rose-400">{{ Number(gl.credit) > 0 ? '-$' + Number(gl.credit).toFixed(2) : '-' }}</td>
                  <td class="px-4 py-3 text-right font-bold text-slate-100">${{ Number(gl.running_balance).toFixed(2) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <template #footer>
          <button @click="showLedgerModal = false" class="px-4 py-2 text-xs font-semibold bg-slate-800 text-slate-200 rounded-lg">Close Ledger</button>
        </template>
      </Modal>

      <!-- Deposit / Fund Vault Modal -->
      <Modal :show="showDepositModal" title="Deposit / Fund Vault Account" @close="showDepositModal = false">
        <form @submit.prevent="submitDeposit" class="space-y-4">
          <FormSelect
            label="Select Vault Account"
            v-model="depositForm.account_id"
            :options="cashAccountOptions"
            placeholder="Select Account"
            required
          />
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Deposit Amount</label>
            <MoneyInput v-model="depositForm.amount" placeholder="0.00" required />
          </div>
          <FormInput label="Deposit Source / Description" v-model="depositForm.description" placeholder="e.g. Initial capital deposit from school management" required />
        </form>
        <template #footer>
          <button @click="showDepositModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitDeposit" class="px-4 py-2 text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg shadow-lg shadow-emerald-600/20">Deposit Funds</button>
        </template>
      </Modal>

      <!-- Create Account Modal -->
      <Modal :show="showCreateModal" title="Add New Financial Account / Vault" @close="showCreateModal = false">
        <form @submit.prevent="submitCreateAccount" class="space-y-4">
          <FormInput label="Account Code Number" v-model="form.code" placeholder="e.g. 1050" required />
          <FormInput label="Account / Vault Name" v-model="form.name" placeholder="e.g. Petty Cash Vault" required />
          <FormSelect
            label="Account Category Type"
            v-model="form.type"
            :options="accountTypeOptions"
            placeholder="Select Type"
            required
          />
          <FormInput label="Sub Category" v-model="form.sub_category" placeholder="e.g. Cash, Bank, Mobile Money" />
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Initial Opening Balance (Optional)</label>
            <MoneyInput v-model="form.initial_balance" placeholder="0.00" />
          </div>
        </form>
        <template #footer>
          <button @click="showCreateModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitCreateAccount" class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Create Vault Account</button>
        </template>
      </Modal>
    </div>
  </FinanceLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import FinanceLayout from '@/Layouts/FinanceLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import Modal from '@/Components/Modal.vue';
import MoneyInput from '@/Components/MoneyInput.vue';
import FormInput from '@/Components/FormInput.vue';
import FormSelect from '@/Components/FormSelect.vue';

const props = defineProps({
  accounts: Array,
  totals: Object,
});

const viewMode = ref('simple');
const activeTab = ref('cash');
const showCreateModal = ref(false);
const showDepositModal = ref(false);
const showLedgerModal = ref(false);
const selectedAccount = ref(null);

const form = ref({
  code: '',
  name: '',
  type: 'asset',
  sub_category: '',
  initial_balance: '',
});

const depositForm = ref({
  account_id: '',
  amount: '',
  description: '',
});

const tabs = [
  { key: 'cash', label: '💵 Cash & Bank Vaults' },
  { key: 'revenue', label: '📥 School Income' },
  { key: 'expense', label: '📤 Operating Expenses' },
  { key: 'all', label: '📋 All Accounts' },
];

const accountColumns = [
  { key: 'code', label: 'Code' },
  { key: 'name', label: 'Account Name' },
  { key: 'type', label: 'Category' },
  { key: 'sub_category', label: 'Sub Category' },
  { key: 'current_balance', label: 'Balance' },
  { key: 'actions', label: 'Action' },
];

const accountTypeOptions = [
  { value: 'asset', label: 'Asset (Sanduuqa Lacagta / Cash)' },
  { value: 'revenue', label: 'Revenue (Dakhliga Ardayda)' },
  { value: 'expense', label: 'Expense (Kharashka Baxa)' },
  { value: 'liability', label: 'Liability (Deyn)' },
  { value: 'equity', label: 'Equity (Raasamaal)' },
];

const cashAccountOptions = computed(() => (props.accounts || []).filter(a => a.type === 'asset').map(a => ({
  value: a.id,
  label: `${a.code} - ${a.name} ($${Number(a.current_balance).toFixed(2)})`,
})));

const getFilteredAccounts = (tabKey) => {
  const list = props.accounts || [];
  if (tabKey === 'cash') return list.filter(a => a.type === 'asset');
  if (tabKey === 'revenue') return list.filter(a => a.type === 'revenue');
  if (tabKey === 'expense') return list.filter(a => a.type === 'expense');
  return list;
};

const getFriendlyTypeName = (type) => {
  switch (type?.toLowerCase()) {
    case 'asset': return 'Asset (Hantida)';
    case 'revenue': return 'Revenue (Dakhliga)';
    case 'expense': return 'Expense (Kharashka)';
    case 'liability': return 'Liability (Deyn)';
    case 'equity': return 'Equity';
    default: return type;
  }
};

const getTypeBadge = (type) => {
  switch (type?.toLowerCase()) {
    case 'asset': return 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20';
    case 'revenue': return 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20';
    case 'expense': return 'bg-rose-500/10 text-rose-400 border border-rose-500/20';
    default: return 'bg-indigo-500/10 text-indigo-400';
  }
};

const openAccountLedger = (account) => {
  selectedAccount.value = account;
  showLedgerModal.value = true;
};

const submitCreateAccount = () => {
  router.post('/finance/accounting', form.value, {
    onSuccess: () => { showCreateModal.value = false; }
  });
};

const submitDeposit = () => {
  router.post('/finance/accounting/deposit', depositForm.value, {
    onSuccess: () => { showDepositModal.value = false; }
  });
};
</script>
