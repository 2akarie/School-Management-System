<template>
  <FinanceLayout>
    <div class="space-y-6">
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-xl font-bold text-slate-100">Payroll Disbursement & Employee Salary Advances</h3>
          <p class="text-xs text-slate-400 mt-1">Disburse monthly salaries, deduct pending salary advances, and automatically post balanced Double-Entry journal entries.</p>
        </div>

        <div class="flex gap-3">
          <button
            @click="showAdvanceModal = true"
            class="px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-xs transition-all shadow-lg shadow-amber-600/20"
          >
            + Request Salary Advance
          </button>
          <button
            @click="showPayrollModal = true"
            class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/20"
          >
            + Run Payroll Payout
          </button>
        </div>
      </div>

      <!-- Employees & Payroll History Table -->
      <div class="space-y-4">
        <h4 class="text-base font-bold text-slate-100">Staff & Employee Directory</h4>
        <DataTable :columns="employeeColumns" :items="employees">
          <template #employee_info="{ item }">
            <div>
              <div class="font-bold text-slate-100">{{ item.first_name }} {{ item.last_name }}</div>
              <div class="text-[11px] font-mono text-indigo-400">Code: {{ item.employee_code }}</div>
            </div>
          </template>

          <template #basic_salary="{ item }">
            <span class="font-mono font-bold text-slate-100">${{ Number(item.basic_salary).toFixed(2) }}</span>
          </template>

          <template #status="{ item }">
            <StatusBadge :status="item.status" />
          </template>
        </DataTable>

        <h4 class="text-base font-bold text-slate-100 pt-4">Recent Salary Advances</h4>
        <DataTable :columns="advanceColumns" :items="salaryAdvances">
          <template #amount="{ item }">
            <span class="font-mono font-bold text-amber-400">${{ Number(item.amount).toFixed(2) }}</span>
          </template>
          <template #status="{ item }">
            <StatusBadge :status="item.status" />
          </template>
        </DataTable>
      </div>

      <!-- Request Advance Modal -->
      <Modal :show="showAdvanceModal" title="Issue Employee Salary Advance" @close="showAdvanceModal = false">
        <form @submit.prevent="submitAdvance" class="space-y-4">
          <FormSelect
            label="Employee"
            v-model="advanceForm.employee_id"
            :options="employeeOptions"
            placeholder="Select Staff Member"
            required
          />
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Advance Amount</label>
            <MoneyInput v-model="advanceForm.amount" placeholder="0.00" required />
          </div>
          <FormSelect
            label="Disbursement Account Method"
            v-model="advanceForm.payment_method_id"
            :options="paymentMethods"
            placeholder="Select Account Method"
            required
          />
          <FormInput label="Reason / Notes" v-model="advanceForm.reason" placeholder="e.g. Medical emergency advance" />
        </form>
        <template #footer>
          <button @click="showAdvanceModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitAdvance" class="px-4 py-2 text-xs font-semibold bg-amber-600 hover:bg-amber-500 text-white rounded-lg">Disburse Advance</button>
        </template>
      </Modal>

      <!-- Run Payroll Modal -->
      <Modal :show="showPayrollModal" title="Run Monthly Payroll Payout" @close="showPayrollModal = false">
        <form @submit.prevent="submitPayroll" class="space-y-4">
          <FormSelect
            label="Employee"
            v-model="payrollForm.employee_id"
            :options="employeeOptions"
            placeholder="Select Staff Member"
            required
          />
          <div class="grid grid-cols-2 gap-4">
            <FormInput label="Month (1-12)" type="number" v-model="payrollForm.month" required />
            <FormInput label="Year" type="number" v-model="payrollForm.year" required />
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Basic Salary</label>
            <MoneyInput v-model="payrollForm.basic_salary" placeholder="0.00" required />
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Allowances</label>
              <MoneyInput v-model="payrollForm.total_allowances" placeholder="0.00" />
            </div>
            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Advance Deducted</label>
              <MoneyInput v-model="payrollForm.advance_deducted" placeholder="0.00" />
            </div>
          </div>
          <FormSelect
            label="Payment Method"
            v-model="payrollForm.payment_method_id"
            :options="paymentMethods"
            placeholder="Select Payment Method"
            required
          />
        </form>
        <template #footer>
          <button @click="showPayrollModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitPayroll" class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Process Payroll</button>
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
  employees: Array,
  salaryAdvances: Array,
  payrolls: Array,
  paymentMethods: Array,
});

const showAdvanceModal = ref(false);
const showPayrollModal = ref(false);

const advanceForm = ref({
  employee_id: '',
  amount: '',
  payment_method_id: '',
  reason: '',
});

const payrollForm = ref({
  employee_id: '',
  month: new Date().getMonth() + 1,
  year: new Date().getFullYear(),
  basic_salary: '',
  total_allowances: 0,
  advance_deducted: 0,
  payment_method_id: '',
});

const employeeColumns = [
  { key: 'employee_info', label: 'Employee' },
  { key: 'designation', label: 'Designation' },
  { key: 'department', label: 'Department' },
  { key: 'basic_salary', label: 'Basic Salary' },
  { key: 'status', label: 'Status' },
];

const advanceColumns = [
  { key: 'advance_number', label: 'Advance #' },
  { key: 'amount', label: 'Amount' },
  { key: 'request_date', label: 'Date' },
  { key: 'reason', label: 'Reason' },
  { key: 'status', label: 'Status' },
];

const employeeOptions = computed(() => (props.employees || []).map(e => ({
  value: e.id,
  label: `${e.first_name} ${e.last_name} (${e.employee_code})`,
})));

const submitAdvance = () => {
  router.post('/finance/payroll/advance', advanceForm.value, {
    onSuccess: () => { showAdvanceModal.value = false; }
  });
};

const submitPayroll = () => {
  router.post('/finance/payroll/disburse', payrollForm.value, {
    onSuccess: () => { showPayrollModal.value = false; }
  });
};
</script>
