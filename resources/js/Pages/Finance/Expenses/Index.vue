<template>
  <FinanceLayout>
    <div class="space-y-6">
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-xl font-bold text-slate-100">School Expense Vouchers & Disbursal Records</h3>
          <p class="text-xs text-slate-400 mt-1">Record operating expenses, lab equipment, maintenance, and utility bills with automatic General Ledger posting.</p>
        </div>

        <button
          @click="showCreateModal = true"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/20"
        >
          + Post New Expense Voucher
        </button>
      </div>

      <!-- Expense Table -->
      <DataTable :columns="expenseColumns" :items="expenses">
        <template #account="{ item }">
          <span class="font-semibold text-slate-200">{{ item.account?.name || 'General Expense' }}</span>
        </template>

        <template #amount="{ item }">
          <span class="font-mono font-bold text-rose-400">${{ Number(item.amount).toFixed(2) }}</span>
        </template>

        <template #status="{ item }">
          <StatusBadge :status="item.status" />
        </template>
      </DataTable>

      <!-- Post Expense Modal -->
      <Modal :show="showCreateModal" title="Post Expense Voucher" @close="showCreateModal = false">
        <form @submit.prevent="submitExpense" class="space-y-4">
          <FormSelect
            label="Expense Account Category"
            v-model="form.account_id"
            :options="expenseAccountOptions"
            placeholder="Select Account"
            required
          />

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Expense Amount</label>
            <MoneyInput v-model="form.amount" placeholder="0.00" required />
          </div>

          <FormSelect
            label="Paid From (Payment Method Account)"
            v-model="form.payment_method_id"
            :options="paymentMethods"
            placeholder="Select Account"
            required
          />

          <div class="grid grid-cols-2 gap-4">
            <FormInput label="Vendor / Payee Name" v-model="form.vendor_name" placeholder="e.g. Electric Power Co." />
            <FormInput label="Expense Date" type="date" v-model="form.expense_date" required />
          </div>

          <FormInput label="Description / Voucher Notes" v-model="form.description" placeholder="e.g. Monthly electricity bill" required />
        </form>

        <template #footer>
          <button @click="showCreateModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitExpense" class="px-4 py-2 text-xs font-semibold bg-rose-600 hover:bg-rose-500 text-white rounded-lg shadow-lg shadow-rose-600/20">Post Voucher & Journal Entry</button>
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
import StatusBadge from '@/Components/StatusBadge.vue';
import Modal from '@/Components/Modal.vue';
import MoneyInput from '@/Components/MoneyInput.vue';
import FormInput from '@/Components/FormInput.vue';
import FormSelect from '@/Components/FormSelect.vue';

const props = defineProps({
  expenses: Array,
  expenseAccounts: Array,
  paymentMethods: Array,
});

const showCreateModal = ref(false);
const form = ref({
  account_id: '',
  payment_method_id: '',
  amount: '',
  expense_date: new Date().toISOString().split('T')[0],
  vendor_name: '',
  description: '',
});

const expenseColumns = [
  { key: 'expense_number', label: 'Voucher #' },
  { key: 'expense_date', label: 'Date' },
  { key: 'account', label: 'Expense Account' },
  { key: 'vendor_name', label: 'Vendor / Payee' },
  { key: 'description', label: 'Description' },
  { key: 'amount', label: 'Amount' },
  { key: 'status', label: 'Status' },
];

const expenseAccountOptions = computed(() => (props.expenseAccounts || []).map(a => ({
  value: a.id,
  label: `${a.code} - ${a.name}`,
})));

const submitExpense = () => {
  router.post('/finance/expenses', form.value, {
    onSuccess: () => { showCreateModal.value = false; }
  });
};
</script>
