<template>
  <AuthLayout>
    <form @submit.prevent="submit" class="space-y-4">
      <div>
        <h3 class="text-xl font-bold text-slate-100 mb-1">Welcome Back</h3>
        <p class="text-xs text-slate-400">Sign in to your administrative account</p>
      </div>

      <FormInput
        label="Email Address"
        type="email"
        v-model="form.email"
        placeholder="admin@school.edu"
        required
      />

      <FormInput
        label="Password"
        type="password"
        v-model="form.password"
        placeholder="••••••••"
        required
      />

      <div class="flex items-center justify-between text-xs">
        <label class="flex items-center gap-2 text-slate-300">
          <input type="checkbox" v-model="form.remember" class="rounded bg-slate-950 border-slate-800 text-indigo-600 focus:ring-indigo-500" />
          Remember me
        </label>
      </div>

      <button
        type="submit"
        class="w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition-all shadow-lg shadow-indigo-600/20"
      >
        Sign In
      </button>
    </form>
  </AuthLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import FormInput from '@/Components/FormInput.vue';

const form = ref({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  // Inertia post to login
};
</script>
