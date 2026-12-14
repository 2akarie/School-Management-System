<template>
  <div class="bg-slate-950 text-slate-100 p-6 rounded-xl border border-slate-800 font-mono text-sm max-w-lg mx-auto shadow-2xl relative">
    <!-- Header Print Trigger -->
    <div class="flex justify-between items-center border-b border-dashed border-slate-700 pb-4 mb-4">
      <div>
        <h2 class="text-lg font-bold uppercase tracking-wider text-indigo-400">{{ schoolName }}</h2>
        <p class="text-xs text-slate-400 mt-0.5">OFFICIAL PAYMENT RECEIPT</p>
        <p class="text-xs text-slate-500 font-sans mt-0.5">{{ receiptNumber }}</p>
      </div>

      <button
        @click="printReceipt"
        type="button"
        class="no-print px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-sans text-xs font-semibold flex items-center gap-1.5 transition-all shadow-md"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H7a2 2 0 00-2 2v4h10z"/>
        </svg>
        Print Receipt
      </button>
    </div>

    <div class="space-y-2 text-xs">
      <div class="flex justify-between">
        <span class="text-slate-400">Date:</span>
        <span class="text-slate-200">{{ date }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-400">Student:</span>
        <span class="text-slate-200 font-semibold">{{ studentName }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-400">Fee Category:</span>
        <span class="text-slate-200">{{ feeCategory }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-400">Payment Method:</span>
        <span class="text-slate-200">{{ paymentMethod }}</span>
      </div>
    </div>

    <div class="my-4 border-t border-b border-dashed border-slate-700 py-3 flex justify-between items-center text-base font-bold">
      <span>AMOUNT PAID:</span>
      <span class="text-emerald-400 text-lg">${{ Number(amount).toFixed(2) }}</span>
    </div>

    <div class="text-center pt-2 text-xs text-slate-500 font-sans">
      <p>Thank you for your payment!</p>
      <p class="text-[10px] mt-1 text-slate-600">Non-refundable & Audited System Record</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  schoolName: {
    type: String,
    default: 'Global International Academy',
  },
  receiptNumber: String,
  date: String,
  studentName: String,
  feeCategory: String,
  paymentMethod: String,
  amount: [Number, String],
});

const printReceipt = () => {
  window.print();
};
</script>
