<template>
  <AdminLayout>
    <div class="space-y-6 max-w-3xl">
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div>
          <h2 class="text-2xl font-black text-slate-100 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            </svg>
            School System Configuration
          </h2>
          <p class="text-xs text-slate-400 mt-1">Configure general school institution details, base currency, contact information, and accounting rules.</p>
        </div>
      </div>

      <!-- Settings Form Card -->
      <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-6 shadow-xl">
        <form @submit.prevent="submitSettings" class="space-y-4">
          <FormInput label="School Name" v-model="form.school_name" placeholder="Global International Academy" required />

          <div class="grid grid-cols-2 gap-4">
            <FormInput label="Phone Contact" v-model="form.phone" placeholder="+252 61 5000000" />
            <FormInput label="Official Email" type="email" v-model="form.email" placeholder="info@school.edu" />
          </div>

          <div class="grid grid-cols-2 gap-4">
            <FormInput label="Currency Code" v-model="form.currency_code" placeholder="USD" required />
            <FormInput label="Currency Symbol" v-model="form.currency_symbol" placeholder="$" required />
          </div>

          <FormInput label="School Address" v-model="form.address" placeholder="Mogadishu, Somalia" />

          <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button
              type="submit"
              class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/20"
            >
              Save Configurations
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import FormInput from '@/Components/FormInput.vue';

const props = defineProps({
  settings: Object,
});

const form = ref({
  school_name: props.settings?.school_name || 'Global International Academy',
  phone: props.settings?.phone || '+252 61 5000000',
  email: props.settings?.email || 'admin@school.edu',
  currency_code: props.settings?.currency_code || 'USD',
  currency_symbol: props.settings?.currency_symbol || '$',
  address: props.settings?.address || 'Mogadishu, Somalia',
});

const submitSettings = () => {
  router.post('/settings', form.value);
};
</script>
