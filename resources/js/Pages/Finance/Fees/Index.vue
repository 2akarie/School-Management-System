<template>
  <FinanceLayout>
    <div class="space-y-6">
      <!-- Flash Alert Banner -->
      <Transition
        enter-active-class="ease-out duration-200"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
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

      <Transition
        enter-active-class="ease-out duration-200"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
      >
        <div v-if="$page.props.flash?.error" class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center gap-2 shadow-lg">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <span>{{ $page.props.flash.error }}</span>
        </div>
      </Transition>

      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div>
          <h3 class="text-xl font-bold text-slate-100 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Student Fee Billing & Dynamic Payment Engine
          </h3>
          <p class="text-xs text-slate-400 mt-1">Halkan waxaa lagu qabtaa lacagaha ardayda, lagu saxaayaa ama baajinayaa risiidhiyada, iyadoo xisaabadku toos isku beddelayso.</p>
        </div>

        <!-- Action Button for Bulk Broadcast Reminder -->
        <div class="flex items-center gap-3">
          <button
            @click="openBulkReminderModal"
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-600 to-emerald-600 hover:from-amber-500 hover:to-emerald-500 text-white font-bold text-xs shadow-lg shadow-amber-600/20 transition-all flex items-center gap-2 active:scale-95"
          >
            <span>📢 Digniinta Lacagta Bisha (Bulk Parent Broadcast)</span>
          </button>
        </div>
      </div>

      <!-- Search & Filters -->
      <div class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
          <FormInput v-model="searchQuery" placeholder="Search by student name or ID number..." />
        </div>
      </div>

      <!-- Fees Data Table -->
      <DataTable :columns="feeColumns" :items="filteredFees">
        <template #student="{ item }">
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 font-bold text-xs flex items-center justify-center flex-shrink-0">
              {{ item.student?.first_name ? item.student.first_name.charAt(0) : 'S' }}{{ item.student?.last_name ? item.student.last_name.charAt(0) : '' }}
            </div>
            <div>
              <div class="font-bold text-slate-100 text-sm">
                {{ item.student ? (item.student.first_name + ' ' + item.student.last_name) : 'Student Record' }}
              </div>
              <div class="text-[11px] text-slate-500 font-mono">
                ID: {{ item.student?.student_id_number || 'N/A' }} • <span class="text-slate-400 font-sans font-semibold">{{ item.student?.school_class?.name || 'Class' }}</span>
              </div>
            </div>
          </div>
        </template>

        <template #fee_type="{ item }">
          <span class="text-slate-300 font-medium text-xs bg-slate-800/60 px-2.5 py-1 rounded-lg border border-slate-700">
            {{ item.fee_type?.name || 'Tuition Fee' }}
          </span>
        </template>

        <template #net_amount="{ item }">
          <span class="font-mono text-slate-200 font-bold">${{ Number(item.net_amount).toFixed(2) }}</span>
        </template>

        <template #paid_amount="{ item }">
          <span class="font-mono text-emerald-400 font-bold">${{ Number(item.paid_amount).toFixed(2) }}</span>
        </template>

        <template #due_amount="{ item }">
          <span class="font-mono text-amber-400 font-bold">${{ Number(item.due_amount).toFixed(2) }}</span>
        </template>

        <template #status="{ item }">
          <StatusBadge :status="item.status" />
        </template>

        <template #actions="{ item }">
          <div class="flex items-center gap-2">
            <button
              v-if="Number(item.due_amount) > 0"
              @click="openPaymentModal(item)"
              class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition-all shadow-md shadow-emerald-600/20 flex items-center gap-1.5 cursor-pointer active:scale-95"
            >
              <span>💳 Collect Payment</span>
            </button>
            <button
              @click="openHistoryModal(item)"
              class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition-colors flex items-center gap-1 cursor-pointer"
            >
              <span>📋 History ({{ item.payments?.length || 0 }})</span>
            </button>
          </div>
        </template>
      </DataTable>

      <!-- ===== BULK PARENT FEE REMINDER / BROADCAST MODAL ===== -->
      <Modal :show="showBulkReminderModal" title="📢 Wargalinta Bisha: Digniinta Lacagta (Bulk Parent Fee Reminders)" max-width="3xl" @close="showBulkReminderModal = false">
        <div class="space-y-4 text-xs">

          <!-- Summary Banner -->
          <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 grid grid-cols-3 gap-4 text-center">
            <div class="border-r border-slate-800 pr-4">
              <div class="text-slate-400 text-[11px] uppercase tracking-wider">Tirada Ardayda ku dhiman</div>
              <div class="text-xl font-black text-amber-400 mt-0.5">{{ unpaidFeesSummary.count }} Students</div>
            </div>
            <div class="border-r border-slate-800 pr-4">
              <div class="text-slate-400 text-[11px] uppercase tracking-wider">Wadarta Lacagta Lagu leeyahay</div>
              <div class="text-xl font-black font-mono text-emerald-400 mt-0.5">${{ unpaidFeesSummary.totalDue.toFixed(2) }}</div>
            </div>
            <div>
              <div class="text-slate-400 text-[11px] uppercase tracking-wider">Habka Fariinta</div>
              <div class="text-xs font-bold text-indigo-400 uppercase mt-1">{{ bulkForm.channel }}</div>
            </div>
          </div>

          <!-- Channel & Filters -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Dooro Habka Fariinta (Channel)</label>
              <div class="grid grid-cols-3 gap-2">
                <button
                  type="button"
                  @click="bulkForm.channel = 'whatsapp'"
                  :class="['p-2 rounded-xl border font-bold text-center text-xs transition-all', bulkForm.channel === 'whatsapp' ? 'border-emerald-500 bg-emerald-500/10 text-emerald-300' : 'border-slate-800 bg-slate-900 text-slate-400']"
                >
                  🟢 WhatsApp
                </button>
                <button
                  type="button"
                  @click="bulkForm.channel = 'email'"
                  :class="['p-2 rounded-xl border font-bold text-center text-xs transition-all', bulkForm.channel === 'email' ? 'border-rose-500 bg-rose-500/10 text-rose-300' : 'border-slate-800 bg-slate-900 text-slate-400']"
                >
                  🔴 Gmail/Email
                </button>
                <button
                  type="button"
                  @click="bulkForm.channel = 'sms'"
                  :class="['p-2 rounded-xl border font-bold text-center text-xs transition-all', bulkForm.channel === 'sms' ? 'border-indigo-500 bg-indigo-500/10 text-indigo-300' : 'border-slate-800 bg-slate-900 text-slate-400']"
                >
                  📱 SMS
                </button>
              </div>
            </div>

            <div>
              <FormInput
                label="Taariikhda Bixinta (Payment Due Date)"
                v-model="bulkForm.due_date"
                placeholder="e.g. 10th of this month"
              />
            </div>
          </div>

          <!-- Template Content -->
          <div>
            <div class="flex items-center justify-between mb-1">
              <label class="text-xs font-semibold uppercase tracking-wider text-slate-300">Qoraalka Digniinta (Message Template)</label>
              <span class="text-[10px] text-slate-500 font-mono">Placeholders: {guardian_name}, {student_name}, {due_amount}, {due_date}</span>
            </div>
            <textarea
              v-model="bulkForm.message_template"
              rows="3"
              class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:border-indigo-500"
            ></textarea>
          </div>

          <!-- Preview Parent List -->
          <div>
            <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
              📋 Waalidiinta & Ardayda loo dirayo (<span class="text-amber-400 font-black">{{ unpaidFeesSummary.count }}</span>)
            </div>
            <div class="max-h-48 overflow-y-auto space-y-2 pr-1">
              <div
                v-for="fee in unpaidFeesList"
                :key="fee.id"
                class="bg-slate-950 p-3 rounded-xl border border-slate-800 flex items-center justify-between"
              >
                <div>
                  <div class="font-bold text-slate-200">
                    👨‍👩‍👧 {{ fee.student?.guardian?.first_name }} {{ fee.student?.guardian?.last_name }}
                    <span class="text-slate-500 font-mono text-[11px]">({{ fee.student?.guardian?.phone || 'No phone' }})</span>
                  </div>
                  <div class="text-[11px] text-slate-400 mt-0.5">
                    Ardayga: <strong>{{ fee.student?.first_name }} {{ fee.student?.last_name }}</strong> ({{ fee.student?.student_id_number }}) • {{ fee.student?.school_class?.name }}
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="text-right">
                    <div class="text-[10px] text-slate-500 uppercase">Due Amount</div>
                    <div class="font-mono font-bold text-amber-400">${{ Number(fee.due_amount).toFixed(2) }}</div>
                  </div>
                  <!-- Direct 1-Click WhatsApp Opener per Parent -->
                  <a
                    :href="getWhatsAppDirectLink(fee)"
                    target="_blank"
                    class="px-2.5 py-1 rounded-lg bg-emerald-600/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-600 hover:text-white text-[11px] font-bold transition-all"
                  >
                    🟢 WhatsApp
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>

        <template #footer>
          <button @click="showBulkReminderModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button
            @click="submitBulkReminders"
            :disabled="unpaidFeesSummary.count === 0"
            class="px-5 py-2 text-xs font-bold bg-gradient-to-r from-amber-600 to-emerald-600 hover:from-amber-500 hover:to-emerald-500 text-white rounded-lg shadow-lg shadow-emerald-600/20 flex items-center gap-2"
          >
            🚀 Broadcast & Save Log to All {{ unpaidFeesSummary.count }} Parents
          </button>
        </template>
      </Modal>

      <!-- Collect Payment Modal -->
      <Modal :show="showPaymentModal" title="Collect Student Fee Payment" @close="showPaymentModal = false">
        <form @submit.prevent="submitPayment" class="space-y-4 text-xs">
          <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-1.5">
            <div class="flex justify-between">
              <span class="text-slate-400">Student:</span>
              <span class="text-slate-100 font-bold">{{ selectedFee?.student?.first_name }} {{ selectedFee?.student?.last_name }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-400">Class:</span>
              <span class="text-slate-200">{{ selectedFee?.student?.school_class?.name || 'N/A' }}</span>
            </div>
            <div class="flex justify-between pt-1 border-t border-slate-800">
              <span class="text-slate-400">Remaining Due Balance (Lacagta ku dhiman):</span>
              <span class="text-amber-400 font-mono font-black text-sm">${{ Number(selectedFee?.due_amount || 0).toFixed(2) }}</span>
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Lacagta La Bixinayo (Payment Amount)</label>
            <MoneyInput v-model="paymentForm.amount" placeholder="0.00" required />
          </div>

          <FormSelect
            label="Payment Method (Habka Bixinta)"
            v-model="paymentForm.payment_method_id"
            :options="paymentMethods"
            placeholder="Select Payment Method"
            required
          />

          <FormInput label="Reference / Transaction #" v-model="paymentForm.reference_number" placeholder="e.g. Zaad / Sahal / E-Dahab TxID ama Bank Slip #" />
        </form>

        <template #footer>
          <button @click="showPaymentModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitPayment" class="px-4 py-2 text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg shadow-lg shadow-emerald-600/20">
            Process Payment & Print Receipt
          </button>
        </template>
      </Modal>

      <!-- Payment History & Edit/Void Modal -->
      <Modal :show="showHistoryModal" title="Payment History & Receipt Voiding" max-width="3xl" @close="showHistoryModal = false">
        <div v-if="selectedFee" class="space-y-4">
          <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 flex items-center justify-between text-xs">
            <div>
              <span class="text-slate-400">Student:</span>
              <span class="text-slate-100 font-bold ml-1">{{ selectedFee.student?.first_name }} {{ selectedFee.student?.last_name }}</span>
            </div>
            <div>
              <span class="text-slate-400">Net Fee:</span>
              <span class="text-slate-100 font-mono font-bold ml-1">${{ Number(selectedFee.net_amount).toFixed(2) }}</span>
            </div>
            <div>
              <span class="text-slate-400">Paid:</span>
              <span class="text-emerald-400 font-mono font-bold ml-1">${{ Number(selectedFee.paid_amount).toFixed(2) }}</span>
            </div>
            <div>
              <span class="text-slate-400">Remaining Due:</span>
              <span class="text-amber-400 font-mono font-bold ml-1">${{ Number(selectedFee.due_amount).toFixed(2) }}</span>
            </div>
          </div>

          <DataTable :columns="historyColumns" :items="selectedFee.payments || []">
            <template #amount="{ item }">
              <span class="font-mono font-bold text-emerald-400">${{ Number(item.amount).toFixed(2) }}</span>
            </template>

            <template #status="{ item }">
              <StatusBadge :status="item.status" />
            </template>

            <template #actions="{ item }">
              <div v-if="item.status !== 'voided'" class="flex items-center gap-2">
                <button
                  @click="openEditModal(item)"
                  class="px-2.5 py-1 rounded-lg bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 hover:bg-indigo-600/40 text-xs font-semibold transition-colors"
                >
                  Edit / Adjust
                </button>
                <button
                  @click="openVoidConfirm(item)"
                  class="px-2.5 py-1 rounded-lg bg-rose-600/20 text-rose-400 border border-rose-500/30 hover:bg-rose-600/40 text-xs font-semibold transition-colors"
                >
                  Void (Baaji)
                </button>
                <button
                  @click="openReceiptForPayment(item)"
                  class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700 text-xs font-semibold transition-colors flex items-center gap-1"
                >
                  📄 Receipt
                </button>
              </div>
              <span v-else class="text-xs text-slate-500 italic">Voided</span>
            </template>
          </DataTable>
        </div>

        <template #footer>
          <button @click="showHistoryModal = false" class="px-4 py-2 text-xs font-semibold bg-slate-800 text-slate-200 rounded-lg">Close</button>
        </template>
      </Modal>

      <!-- Edit Payment Modal -->
      <Modal :show="showEditModal" title="Edit Payment Amount & Recalculate Balances" @close="showEditModal = false">
        <form @submit.prevent="submitEditPayment" class="space-y-4 text-xs">
          <div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 text-slate-300">
            <p><strong class="text-slate-100">Receipt #:</strong> {{ editingPayment?.receipt_number }}</p>
            <p class="text-amber-400 mt-1">⚠️ Updating this payment will recalculate the student fee due balance and post an audited reversing journal entry automatically.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">New Payment Amount</label>
            <MoneyInput v-model="editForm.amount" required />
          </div>

          <FormSelect
            label="Payment Method"
            v-model="editForm.payment_method_id"
            :options="paymentMethods"
            required
          />

          <FormInput label="Reference Number" v-model="editForm.reference_number" />
        </form>

        <template #footer>
          <button @click="showEditModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitEditPayment" class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Update & Recalculate</button>
        </template>
      </Modal>

      <!-- Void Confirmation Dialog -->
      <ConfirmDialog
        :show="showVoidConfirm"
        title="Void Payment Record"
        message="Are you sure you want to void this payment? This will reverse the fee payment, restore the student's due balance, and post a reversing double-entry journal transaction."
        confirm-text="Void & Reverse Payment"
        @confirm="submitVoidPayment"
        @cancel="showVoidConfirm = false"
      />

      <!-- Receipt Preview Modal -->
      <Modal :show="showReceiptModal" title="Official Payment Receipt" max-width="md" @close="showReceiptModal = false">
        <ReceiptPreview
          v-if="receiptData"
          :receipt-number="receiptData.receipt_number"
          :date="receiptData.payment_date || receiptData.date"
          :student-name="receiptData.student_name || (selectedFee?.student?.first_name + ' ' + selectedFee?.student?.last_name)"
          :fee-category="receiptData.fee_category || selectedFee?.fee_type?.name || 'Tuition Fee'"
          :payment-method="receiptData.payment_method || receiptData.paymentMethod?.name || 'Cash / Bank'"
          :amount="receiptData.amount"
        />
        <template #footer>
          <button @click="showReceiptModal = false" class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Close Receipt</button>
        </template>
      </Modal>
    </div>
  </FinanceLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import FinanceLayout from '@/Layouts/FinanceLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Modal from '@/Components/Modal.vue';
import MoneyInput from '@/Components/MoneyInput.vue';
import FormInput from '@/Components/FormInput.vue';
import FormSelect from '@/Components/FormSelect.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import ReceiptPreview from '@/Components/ReceiptPreview.vue';

const props = defineProps({
  studentFees: Array,
  paymentMethods: Array,
  classes: Array,
});

const page = usePage();

const searchQuery = ref('');
const showPaymentModal = ref(false);
const showHistoryModal = ref(false);
const showEditModal = ref(false);
const showVoidConfirm = ref(false);
const showReceiptModal = ref(false);
const showBulkReminderModal = ref(false);

const selectedFee = ref(null);
const editingPayment = ref(null);
const voidingPayment = ref(null);
const receiptData = ref(null);

const paymentForm = ref({
  student_fee_id: '',
  amount: '',
  payment_method_id: '',
  reference_number: '',
});

const editForm = ref({
  amount: '',
  payment_method_id: '',
  reference_number: '',
});

const bulkForm = ref({
  channel: 'whatsapp',
  due_date: '10th of this month',
  message_template: 'Asc {guardian_name},\nWaxaan kugu wargalinaynaa in bishii dhammaatay. Ardaygaaga {student_name} (ID: {student_id}) waxaa ku dhiman lacagta bisha oo dhan {due_amount}.\nFadlan lacagta bixi ka hor {due_date}. Mahadsanid - Dugsiga.',
  school_class_id: '',
});

const feeColumns = [
  { key: 'student', label: 'Student & Class' },
  { key: 'fee_type', label: 'Fee Category' },
  { key: 'net_amount', label: 'Net Amount' },
  { key: 'paid_amount', label: 'Paid' },
  { key: 'due_amount', label: 'Due' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: 'Action' },
];

const historyColumns = [
  { key: 'receipt_number', label: 'Receipt #' },
  { key: 'payment_date', label: 'Date' },
  { key: 'amount', label: 'Amount' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: 'Actions' },
];

const filteredFees = computed(() => {
  if (!searchQuery.value) return props.studentFees || [];
  const q = searchQuery.value.toLowerCase();
  return (props.studentFees || []).filter(item => {
    const sName = item.student ? `${item.student.first_name} ${item.student.last_name}`.toLowerCase() : '';
    const idNum = item.student?.student_id_number ? item.student.student_id_number.toLowerCase() : '';
    return sName.includes(q) || idNum.includes(q);
  });
});

const unpaidFeesList = computed(() => {
  return (props.studentFees || []).filter(item => Number(item.due_amount) > 0);
});

const unpaidFeesSummary = computed(() => {
  const list = unpaidFeesList.value;
  const totalDue = list.reduce((sum, item) => sum + Number(item.due_amount || 0), 0);
  return {
    count: list.length,
    totalDue: totalDue,
  };
});

const openBulkReminderModal = () => {
  showBulkReminderModal.value = true;
};

const getWhatsAppDirectLink = (fee) => {
  const phone = fee.student?.guardian?.phone ? fee.student.guardian.phone.replace(/[^0-9]/g, '') : '';
  const cleanP = phone.startsWith('0') ? '252' + phone.substring(1) : (phone.length === 9 ? '252' + phone : phone);
  const sName = fee.student ? `${fee.student.first_name} ${fee.student.last_name}` : 'Student';
  const gName = fee.student?.guardian ? `${fee.student.guardian.first_name} ${fee.student.guardian.last_name}` : 'Waalid';
  const dueAmt = `$${Number(fee.due_amount).toFixed(2)}`;

  const text = encodeURIComponent(`Asc ${gName},\nWaxaan kugu wargalinaynaa in bishii dhammaatay. Ardaygaaga ${sName} waxaa ku dhiman lacagta bisha oo dhan ${dueAmt}.\nFadlan lacagta bixi ka hor ${bulkForm.value.due_date}. Mahadsanid - Dugsiga.`);
  return `https://wa.me/${cleanP}?text=${text}`;
};

const submitBulkReminders = () => {
  router.post('/finance/fees/bulk-notify', bulkForm.value, {
    onSuccess: () => {
      showBulkReminderModal.value = false;
    }
  });
};

const openPaymentModal = (fee) => {
  selectedFee.value = fee;
  paymentForm.value.student_fee_id = fee.id;
  paymentForm.value.amount = fee.due_amount;
  paymentForm.value.payment_method_id = props.paymentMethods?.[0]?.id || '';
  showPaymentModal.value = true;
};

const openHistoryModal = (fee) => {
  selectedFee.value = fee;
  showHistoryModal.value = true;
};

const openEditModal = (payment) => {
  editingPayment.value = payment;
  editForm.value.amount = payment.amount;
  editForm.value.payment_method_id = payment.payment_method_id;
  editForm.value.reference_number = payment.reference_number;
  showEditModal.value = true;
};

const openVoidConfirm = (payment) => {
  voidingPayment.value = payment;
  showVoidConfirm.value = true;
};

const openReceiptForPayment = (payment) => {
  receiptData.value = {
    receipt_number: payment.receipt_number,
    payment_date: payment.payment_date,
    student_name: selectedFee.value?.student ? `${selectedFee.value.student.first_name} ${selectedFee.value.student.last_name}` : 'Student',
    fee_category: selectedFee.value?.fee_type?.name || 'Tuition Fee',
    payment_method: payment.payment_method?.name || 'Cash',
    amount: payment.amount,
  };
  showReceiptModal.value = true;
};

const submitPayment = () => {
  router.post('/finance/fees/pay', paymentForm.value, {
    onSuccess: (pageRes) => {
      showPaymentModal.value = false;
      const latest = pageRes.props.flash?.latestPayment;
      if (latest) {
        receiptData.value = latest;
        showReceiptModal.value = true;
      }
    }
  });
};

const submitEditPayment = () => {
  router.put(`/finance/fees/${editingPayment.value.id}`, editForm.value, {
    onSuccess: () => {
      showEditModal.value = false;
      showHistoryModal.value = false;
    }
  });
};

const submitVoidPayment = () => {
  router.post(`/finance/fees/${voidingPayment.value.id}/void`, { reason: 'Voided by Cashier' }, {
    onSuccess: () => {
      showVoidConfirm.value = false;
      showHistoryModal.value = false;
    }
  });
};
</script>
