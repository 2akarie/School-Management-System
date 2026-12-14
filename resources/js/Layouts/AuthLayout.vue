<template>
  <div class="min-h-screen bg-slate-950 flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-emerald-500 items-center justify-center shadow-xl shadow-indigo-500/20 font-black text-white text-2xl mb-4">
          S
        </div>
        <h2 class="text-2xl font-black text-slate-100 tracking-tight">School Management & Finance System</h2>
        <p class="text-xs text-slate-400 mt-1">Enterprise Double-Entry Financial Core</p>
      </div>

      <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl backdrop-blur-md">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>
