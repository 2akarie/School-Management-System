<template>
  <AdminLayout>
    <div class="space-y-6">

      <!-- Flash -->
      <Transition enter-active-class="ease-out duration-200" enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0">
        <div v-if="$page.props.flash?.success" class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          {{ $page.props.flash.success }}
        </div>
      </Transition>

      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div>
          <div class="flex items-center gap-2 mb-2">
            <a href="/students" class="text-slate-400 hover:text-indigo-400 text-xs font-semibold transition-colors flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
              Active Students
            </a>
          </div>
          <h2 class="text-2xl font-black text-slate-100 tracking-tight flex items-center gap-2">
            🗃️ Archived Students — Full History Records
          </h2>
          <p class="text-xs text-slate-400 mt-1">
            Ardayda baxday — xogtoodii oo dhammaanteed waa la kaydiyay. Taabo <strong class="text-indigo-400">View History</strong> si aad u aragto dhammaan dhaqdhaqaaqa schoolka.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <div class="bg-amber-500/10 border border-amber-500/30 px-4 py-2.5 rounded-xl text-xs text-amber-400 font-bold">
            🗃️ {{ filteredArchived.length }} Archived
          </div>
        </div>
      </div>

      <!-- Search -->
      <div class="max-w-md">
        <FormInput v-model="searchQuery" placeholder="Ardayga ku raadi magaciisa ama ID-kiisa..." />
      </div>

      <!-- Empty State -->
      <div v-if="filteredArchived.length === 0" class="text-center py-20 bg-slate-900/40 rounded-2xl border border-dashed border-slate-700">
        <div class="text-5xl mb-4">🗃️</div>
        <h3 class="text-slate-300 font-bold text-lg">No Archived Students</h3>
        <p class="text-slate-500 text-xs mt-2">Ardayda baxday marka la archive gareeyo halkan ayay soo muuqdaan.</p>
        <a href="/students" class="mt-4 inline-block px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold transition-colors">
          ← Go to Active Students
        </a>
      </div>

      <!-- Archived Students List Table -->
      <div v-else class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <table class="w-full text-left">
          <thead class="bg-slate-950/80 border-b border-slate-800">
            <tr>
              <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Student</th>
              <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Class</th>
              <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Guardian / Waalidka</th>
              <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Fee Type</th>
              <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Paid</th>
              <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Archived On</th>
              <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-800/60">
            <tr
              v-for="student in filteredArchived"
              :key="student.id"
              class="hover:bg-slate-900/40 transition-colors"
            >
              <!-- Student Name -->
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-rose-400 text-xs flex-shrink-0">
                    {{ student.first_name.charAt(0) }}{{ student.last_name.charAt(0) }}
                  </div>
                  <div>
                    <div class="font-bold text-slate-100 text-sm">{{ student.first_name }} {{ student.last_name }}</div>
                    <div class="text-[11px] text-slate-500 font-mono">{{ student.student_id_number }} • ADM: {{ student.admission_number }}</div>
                  </div>
                </div>
              </td>
              <!-- Class -->
              <td class="px-4 py-4">
                <span class="text-slate-300 font-semibold text-xs">{{ student.school_class?.name || '—' }}</span>
                <div class="text-[10px] text-slate-500">{{ student.section?.name || 'Main' }}</div>
              </td>
              <!-- Guardian -->
              <td class="px-4 py-4">
                <div class="text-slate-300 text-xs font-medium">{{ student.guardian?.first_name }} {{ student.guardian?.last_name }}</div>
                <div class="text-[11px] text-indigo-400 font-mono">{{ student.guardian?.phone || '—' }}</div>
              </td>
              <!-- Fee Type -->
              <td class="px-4 py-4">
                <span :class="['px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border',
                  student.fee_type === 'free' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' :
                  student.fee_type === 'half' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' :
                  'bg-indigo-500/10 text-indigo-400 border-indigo-500/20']">
                  {{ student.fee_type === 'free' ? '🎓 Free' : student.fee_type === 'half' ? '½ Half' : '💳 Full' }}
                </span>
              </td>
              <!-- Total Paid -->
              <td class="px-4 py-4">
                <span class="font-mono font-bold text-emerald-400 text-sm">
                  ${{ getTotalPaid(student).toFixed(2) }}
                </span>
                <div class="text-[10px] text-slate-500">{{ getPaymentCount(student) }} payment(s)</div>
              </td>
              <!-- Archived On -->
              <td class="px-4 py-4">
                <span class="text-slate-400 text-xs">{{ formatDate(student.deleted_at) }}</span>
              </td>
              <!-- Actions -->
              <td class="px-4 py-4">
                <div class="flex items-center gap-2">
                  <button
                    @click="openHistory(student)"
                    class="px-3 py-1.5 rounded-lg bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 hover:bg-indigo-600/40 text-xs font-bold transition-colors"
                  >
                    📋 History
                  </button>
                  <button
                    @click="confirmRestore(student)"
                    class="px-3 py-1.5 rounded-lg bg-emerald-600/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-600 hover:text-white text-xs font-bold transition-all"
                  >
                    🔄 Restore
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- ===== FULL HISTORY MODAL ===== -->
      <Modal :show="showHistoryModal" title="Student Full Activity History" max-width="4xl" @close="showHistoryModal = false">
        <div v-if="historyStudent" class="space-y-5">

          <!-- Student Header -->
          <div class="flex items-center gap-4 bg-slate-950 p-4 rounded-xl border border-slate-800">
            <div class="w-14 h-14 rounded-full bg-rose-500/20 border-2 border-rose-500/30 flex items-center justify-center font-black text-rose-400 text-xl flex-shrink-0">
              {{ historyStudent.first_name.charAt(0) }}{{ historyStudent.last_name.charAt(0) }}
            </div>
            <div class="flex-1">
              <h4 class="text-lg font-black text-slate-100">{{ historyStudent.first_name }} {{ historyStudent.last_name }}</h4>
              <p class="text-slate-400 font-mono text-[11px]">ID: {{ historyStudent.student_id_number }} • ADM: {{ historyStudent.admission_number }}</p>
              <p class="text-[11px] text-slate-400 mt-0.5">📚 {{ historyStudent.school_class?.name }} | 👨‍👩‍👧 {{ historyStudent.guardian?.first_name }} {{ historyStudent.guardian?.last_name }} · {{ historyStudent.guardian?.phone }}</p>
            </div>
            <div class="text-right">
              <div class="text-[10px] text-slate-500 uppercase tracking-wider">Total Paid (Lacag Bixiyay)</div>
              <div class="text-2xl font-black font-mono text-emerald-400">${{ getTotalPaid(historyStudent).toFixed(2) }}</div>
              <div class="text-[10px] text-slate-500">Archived: {{ formatDate(historyStudent.deleted_at) }}</div>
            </div>
          </div>

          <!-- Summary Stats -->
          <div class="grid grid-cols-4 gap-3">
            <div class="bg-slate-950/80 p-3 rounded-xl border border-slate-800 text-center">
              <div class="text-lg font-black text-emerald-400 font-mono">${{ getTotalPaid(historyStudent).toFixed(2) }}</div>
              <div class="text-[10px] text-slate-500 uppercase mt-1">Total Paid</div>
            </div>
            <div class="bg-slate-950/80 p-3 rounded-xl border border-slate-800 text-center">
              <div class="text-lg font-black text-amber-400 font-mono">${{ getTotalDue(historyStudent).toFixed(2) }}</div>
              <div class="text-[10px] text-slate-500 uppercase mt-1">Balance Due</div>
            </div>
            <div class="bg-slate-950/80 p-3 rounded-xl border border-slate-800 text-center">
              <div class="text-lg font-black text-indigo-400">{{ getPaymentCount(historyStudent) }}</div>
              <div class="text-[10px] text-slate-500 uppercase mt-1">Payments Made</div>
            </div>
            <div class="bg-slate-950/80 p-3 rounded-xl border border-slate-800 text-center">
              <div class="text-lg font-black text-cyan-400">{{ historyStudent.student_fees?.length || 0 }}</div>
              <div class="text-[10px] text-slate-500 uppercase mt-1">Fee Records</div>
            </div>
          </div>

          <!-- Fee Records + Payments Timeline -->
          <div class="space-y-4">
            <h5 class="text-xs font-bold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-2">
              📋 Dhammaan Lacagaha & Dhaqdhaqaaqa Schoolka
            </h5>

            <!-- Empty fees -->
            <div v-if="!historyStudent.student_fees || historyStudent.student_fees.length === 0"
              class="text-center py-8 text-slate-500 text-xs bg-slate-950/40 rounded-xl border border-dashed border-slate-700">
              Ardaygan lacag-bixinta diwaangelinta waxba kuma jirin.
            </div>

            <!-- Fee Records -->
            <div v-for="fee in historyStudent.student_fees" :key="fee.id" class="bg-slate-950/60 rounded-xl border border-slate-800 overflow-hidden">
              <!-- Fee Header -->
              <div class="flex items-center justify-between px-4 py-3 bg-slate-900 border-b border-slate-800">
                <div>
                  <span class="font-bold text-slate-200 text-sm">{{ fee.fee_type?.name || 'Tuition Fee' }}</span>
                  <span class="ml-2 text-[10px] text-slate-500 font-mono">#{{ fee.id }}</span>
                </div>
                <div class="flex items-center gap-4 text-xs">
                  <span class="text-slate-400">Net: <span class="text-slate-200 font-mono font-bold">${{ Number(fee.net_amount).toFixed(2) }}</span></span>
                  <span class="text-slate-400">Paid: <span class="text-emerald-400 font-mono font-bold">${{ Number(fee.paid_amount).toFixed(2) }}</span></span>
                  <span class="text-slate-400">Due: <span class="text-amber-400 font-mono font-bold">${{ Number(fee.due_amount).toFixed(2) }}</span></span>
                  <span :class="['px-2 py-0.5 rounded-full text-[10px] font-bold uppercase',
                    fee.status === 'paid' ? 'bg-emerald-500/10 text-emerald-400' :
                    fee.status === 'partial' ? 'bg-amber-500/10 text-amber-400' :
                    'bg-rose-500/10 text-rose-400']">
                    {{ fee.status }}
                  </span>
                </div>
              </div>

              <!-- Payments under this fee -->
              <div v-if="fee.payments && fee.payments.length > 0" class="overflow-x-auto">
                <table class="w-full text-xs">
                  <thead class="bg-slate-950/80">
                    <tr class="text-[10px] uppercase tracking-wider text-slate-500">
                      <th class="px-4 py-2 text-left">Receipt #</th>
                      <th class="px-4 py-2 text-left">Date</th>
                      <th class="px-4 py-2 text-left">Method</th>
                      <th class="px-4 py-2 text-right">Amount</th>
                      <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-800/40">
                    <tr v-for="payment in fee.payments" :key="payment.id" class="hover:bg-slate-900/30">
                      <td class="px-4 py-2.5 font-mono font-bold text-indigo-400">{{ payment.receipt_number }}</td>
                      <td class="px-4 py-2.5 text-slate-400">{{ payment.payment_date }}</td>
                      <td class="px-4 py-2.5 text-slate-300">{{ payment.payment_method?.name || 'Cash' }}</td>
                      <td class="px-4 py-2.5 text-right font-mono font-bold text-emerald-400">${{ Number(payment.amount).toFixed(2) }}</td>
                      <td class="px-4 py-2.5">
                        <span :class="['px-2 py-0.5 rounded-full text-[10px] font-bold uppercase',
                          payment.status === 'completed' ? 'bg-emerald-500/10 text-emerald-400' :
                          payment.status === 'voided' ? 'bg-rose-500/10 text-rose-400 line-through' :
                          'bg-amber-500/10 text-amber-400']">
                          {{ payment.status }}
                        </span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div v-else class="px-4 py-3 text-xs text-slate-500 italic">No payments recorded for this fee.</div>
            </div>
          </div>

          <!-- Guardian Details -->
          <div class="border border-indigo-500/20 rounded-xl overflow-hidden">
            <div class="bg-indigo-500/10 px-4 py-2.5">
              <h5 class="text-indigo-400 font-bold text-xs uppercase tracking-wider">👨‍👩‍👧 Guardian / Waalidka Xogtiisa</h5>
            </div>
            <div class="p-4 grid grid-cols-3 gap-3 text-xs">
              <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                <span class="text-slate-500 block">Full Name:</span>
                <span class="text-slate-200 font-bold">{{ historyStudent.guardian?.first_name }} {{ historyStudent.guardian?.last_name }}</span>
              </div>
              <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                <span class="text-slate-500 block">Phone:</span>
                <span class="text-emerald-400 font-mono font-bold">{{ historyStudent.guardian?.phone || '—' }}</span>
              </div>
              <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                <span class="text-slate-500 block">Email:</span>
                <span class="text-slate-300">{{ historyStudent.guardian?.email || '—' }}</span>
              </div>
            </div>
          </div>
        </div>

        <template #footer>
          <button
            @click="confirmRestore(historyStudent); showHistoryModal = false"
            class="px-4 py-2 text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg shadow-lg shadow-emerald-600/20 flex items-center gap-1.5"
          >
            🔄 Restore This Student
          </button>
          <button @click="showHistoryModal = false" class="px-4 py-2 text-xs font-semibold bg-slate-800 text-slate-200 rounded-lg">Close</button>
        </template>
      </Modal>

      <!-- Restore Confirm -->
      <ConfirmDialog
        :show="showRestoreConfirm"
        title="Restore Archived Student"
        :message="`Ardayga '${restoringStudent?.first_name} ${restoringStudent?.last_name}' (${restoringStudent?.student_id_number}) dib ugu soo celinaysaa nidaamka. Xogtiiisa oo dhan ayaa soo laabanaysa. Ma hubtaa?`"
        confirm-text="✅ Dib u soo Celi (Restore)"
        @confirm="submitRestore"
        @cancel="showRestoreConfirm = false"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Modal from '@/Components/Modal.vue';
import FormInput from '@/Components/FormInput.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const props = defineProps({
  archivedStudents: Array,
  filters: Object,
});

const searchQuery       = ref(props.filters?.search || '');
const showHistoryModal  = ref(false);
const showRestoreConfirm = ref(false);
const historyStudent    = ref(null);
const restoringStudent  = ref(null);

const filteredArchived = computed(() => {
  if (!searchQuery.value) return props.archivedStudents || [];
  const q = searchQuery.value.toLowerCase();
  return (props.archivedStudents || []).filter(s =>
    s.first_name.toLowerCase().includes(q) ||
    s.last_name.toLowerCase().includes(q) ||
    (s.student_id_number || '').toLowerCase().includes(q)
  );
});

const getTotalPaid = (student) => {
  return (student.student_fees || []).reduce((sum, fee) => {
    return sum + (fee.payments || []).filter(p => p.status !== 'voided').reduce((s, p) => s + Number(p.amount), 0);
  }, 0);
};

const getTotalDue = (student) => {
  return (student.student_fees || []).reduce((sum, fee) => sum + Number(fee.due_amount || 0), 0);
};

const getPaymentCount = (student) => {
  return (student.student_fees || []).reduce((sum, fee) => {
    return sum + (fee.payments || []).filter(p => p.status !== 'voided').length;
  }, 0);
};

const formatDate = (dateStr) => {
  if (!dateStr) return '—';
  return new Date(dateStr).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
};

const openHistory = (student) => {
  historyStudent.value = student;
  showHistoryModal.value = true;
};

const confirmRestore = (student) => {
  restoringStudent.value = student;
  showRestoreConfirm.value = true;
};

const submitRestore = () => {
  router.post(`/students/${restoringStudent.value.id}/restore`, {}, {
    onSuccess: () => {
      showRestoreConfirm.value = false;
      restoringStudent.value = null;
    }
  });
};
</script>
