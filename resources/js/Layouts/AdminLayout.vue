<template>
  <div class="min-h-screen bg-slate-950 text-slate-100 flex font-sans antialiased">
    <!-- Left Persistent Sidebar -->
    <Sidebar />

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Navigation Header -->
      <header class="h-16 bg-slate-900/90 border-b border-slate-800 sticky top-0 z-30 backdrop-blur-md px-6 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
            <span>School Enterprise</span>
            <span>/</span>
            <span class="text-slate-200 font-semibold uppercase tracking-wider">{{ currentRouteLabel }}</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <!-- Theme Switcher Toggle (Cadaan / Madow) -->
          <button
            @click="toggleTheme"
            type="button"
            class="px-3.5 py-1.5 rounded-xl border text-xs font-bold transition-all duration-200 flex items-center gap-2 shadow-sm cursor-pointer"
            :class="isLightMode
              ? 'bg-slate-100 hover:bg-slate-200 text-slate-800 border-slate-300'
              : 'bg-slate-800/80 hover:bg-slate-700 text-amber-300 border-slate-700'"
            :title="isLightMode ? 'U beddel Madow (Dark Mode)' : 'U beddel Cadaan (Light Mode)'"
          >
            <span v-if="isLightMode" class="flex items-center gap-1.5">
              <span>🌙</span>
              <span>Madow (Dark)</span>
            </span>
            <span v-else class="flex items-center gap-1.5">
              <span>☀️</span>
              <span>Cadaan (Light)</span>
            </span>
          </button>

          <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Double-Entry Engine
          </span>
          <span class="hidden sm:inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
            Term 1 (2025/2026)
          </span>
        </div>
      </header>

      <!-- Main Content Area -->
      <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">
        <slot></slot>
      </main>

      <!-- Footer -->
      <footer class="border-t border-slate-900 py-4 px-8 text-center text-xs text-slate-500">
        &copy; 2026 Gobaad School Management System
      </footer>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Sidebar from '@/Components/Sidebar.vue';

const page = usePage();
const isLightMode = ref(false);

onMounted(() => {
  const saved = localStorage.getItem('theme');
  if (saved === 'light') {
    isLightMode.value = true;
    document.documentElement.classList.add('theme-light');
    document.body.classList.add('theme-light');
  }
});

const toggleTheme = () => {
  isLightMode.value = !isLightMode.value;
  if (isLightMode.value) {
    document.documentElement.classList.add('theme-light');
    document.body.classList.add('theme-light');
    localStorage.setItem('theme', 'light');
  } else {
    document.documentElement.classList.remove('theme-light');
    document.body.classList.remove('theme-light');
    localStorage.setItem('theme', 'dark');
  }
};

const currentRouteLabel = computed(() => {
  const url = page.url;
  if (url.startsWith('/dashboard')) return 'Dashboard';
  if (url.startsWith('/students')) return 'Students & Guardians';
  if (url.startsWith('/academics')) return 'Classes & Subjects';
  if (url.startsWith('/finance/fees')) return 'Fee Billing & Payments';
  if (url.startsWith('/finance/accounting')) return 'Chart of Accounts & Ledgers';
  if (url.startsWith('/finance/payroll')) return 'Payroll & Salary Advances';
  if (url.startsWith('/finance/expenses')) return 'Expense Vouchers';
  if (url.startsWith('/finance/reports')) return 'Financial Reports (P&L)';
  if (url.startsWith('/settings')) return 'School Settings';
  return 'Overview';
});
</script>
