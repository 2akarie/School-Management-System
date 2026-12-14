<template>
  <div class="overflow-x-auto rounded-xl border border-slate-800 bg-slate-900/60 shadow-xl">
    <table class="w-full text-left text-sm text-slate-300">
      <thead class="bg-slate-950/80 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800 tracking-wider">
        <tr>
          <th
            v-for="col in columns"
            :key="col.key"
            :class="['px-6 py-4', col.class]"
          >
            {{ col.label }}
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-800/60">
        <tr v-if="loading" class="text-center">
          <td :colspan="columns.length" class="py-8 text-slate-400">
            <div class="flex justify-center items-center gap-2">
              <svg class="animate-spin h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>Loading data...</span>
            </div>
          </td>
        </tr>
        <tr v-else-if="items.length === 0" class="text-center">
          <td :colspan="columns.length" class="py-12 text-slate-500">
            <slot name="empty">
              <div class="flex flex-col items-center justify-center">
                <svg class="w-10 h-10 mb-2 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <span>No records found</span>
              </div>
            </slot>
          </td>
        </tr>
        <tr
          v-else
          v-for="(item, index) in items"
          :key="item.id ?? index"
          class="hover:bg-slate-800/40 transition-colors duration-150"
        >
          <td
            v-for="col in columns"
            :key="col.key"
            :class="['px-6 py-4 font-normal', col.class]"
          >
            <slot :name="col.key" :item="item" :index="index">
              {{ item[col.key] }}
            </slot>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
defineProps({
  columns: {
    type: Array,
    required: true,
  },
  items: {
    type: Array,
    required: true,
  },
  loading: Boolean,
});
</script>
