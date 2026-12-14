<template>
  <AdminLayout>
    <div class="space-y-6">

      <!-- Flash Alert -->
      <Transition enter-active-class="ease-out duration-200" enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0">
        <div v-if="$page.props.flash?.success" class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center justify-between shadow-lg">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span>{{ $page.props.flash.success }}</span>
          </div>
          <button
            v-if="$page.props.flash?.registeredStudent"
            @click="openNotifyModalFromFlash($page.props.flash.registeredStudent)"
            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition-colors flex items-center gap-1.5 shadow"
          >
            💬 Fariin U Dir Waalidka Hadda
          </button>
        </div>
      </Transition>

      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div>
          <h2 class="text-2xl font-black text-slate-100 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Student Records & Parent Messaging
          </h2>
          <p class="text-xs text-slate-400 mt-1">
            Diwaangeli ardayda, u dir waalidka fariin toos ah (<strong class="text-emerald-400">WhatsApp</strong> ama <strong class="text-rose-400">Gmail / SMS</strong>), oo maamul xogtooda.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <a
            href="/students/archived"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-amber-400 font-semibold text-xs transition-colors border border-amber-500/30"
          >
            🗃️ Archived Students
          </a>
          <button
            @click="showRegisterModal = true"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/20"
          >
            + Register New Student
          </button>
        </div>
      </div>

      <!-- Search -->
      <div class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
          <FormInput v-model="searchQuery" placeholder="Search by student name, ID number, or admission number..." />
        </div>
      </div>

      <!-- Students Data Table -->
      <DataTable :columns="studentColumns" :items="filteredStudents">
        <template #student_info="{ item }">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-400 text-xs">
              {{ item.first_name.charAt(0) }}{{ item.last_name.charAt(0) }}
            </div>
            <div>
              <div class="font-bold text-slate-100">{{ item.first_name }} {{ item.last_name }}</div>
              <div class="text-[11px] text-slate-500 font-mono">ID: {{ item.student_id_number }} • ADM: {{ item.admission_number }}</div>
            </div>
          </div>
        </template>

        <template #class_info="{ item }">
          <div>
            <div class="font-semibold text-slate-200">{{ item.school_class?.name || 'Unassigned' }}</div>
            <div class="text-[11px] text-slate-400">{{ item.section?.name || 'Main Section' }}</div>
          </div>
        </template>

        <template #guardian_info="{ item }">
          <div>
            <div class="font-medium text-slate-300">{{ item.guardian?.first_name }} {{ item.guardian?.last_name }}</div>
            <div class="text-[11px] text-indigo-400 font-mono">{{ item.guardian?.phone }}</div>
            <div v-if="item.guardian?.email" class="text-[10px] text-slate-500 truncate max-w-[140px]">{{ item.guardian?.email }}</div>
          </div>
        </template>

        <template #fee_type="{ item }">
          <span
            :class="[
              'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wide border transition-all duration-200 hover:scale-105 select-none cursor-default',
              item.fee_type === 'free' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/25 hover:bg-emerald-500/20' :
              item.fee_type === 'half' ? 'bg-amber-500/10 text-amber-500 border-amber-500/25 hover:bg-amber-500/20' :
              'bg-indigo-500/10 text-indigo-500 border-indigo-500/25 hover:bg-indigo-500/20'
            ]"
          >
            <!-- SVG icons -->
            <svg v-if="item.fee_type === 'free'" class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            </svg>
            <svg v-else-if="item.fee_type === 'half'" class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 12a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <svg v-else class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <span>{{ item.fee_type === 'free' ? 'Free' : item.fee_type === 'half' ? 'Half Fee' : 'Full Fee' }}</span>
          </span>
        </template>

        <template #status="{ item }">
          <StatusBadge :status="item.status" />
        </template>

        <template #actions="{ item }">
          <div class="flex items-center gap-2">
            <!-- Direct Message / SMS Button -->
            <button
              @click="openNotifyModal(item)"
              class="px-2.5 py-1.5 rounded-xl bg-emerald-500/10 hover:bg-emerald-600 text-emerald-500 hover:text-white border border-emerald-500/25 hover:border-emerald-600 font-bold text-xs transition-all duration-200 flex items-center gap-1.5 shadow-sm hover:shadow-md hover:shadow-emerald-500/20 hover:-translate-y-0.5 cursor-pointer active:scale-95"
              title="Send SMS / WhatsApp Notification"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
              <span>SMS</span>
            </button>

            <!-- View Profile -->
            <button
              @click="openProfile(item)"
              class="px-2.5 py-1.5 rounded-xl bg-indigo-500/10 hover:bg-indigo-600 text-indigo-500 hover:text-white border border-indigo-500/25 hover:border-indigo-600 font-bold text-xs transition-all duration-200 flex items-center gap-1.5 shadow-sm hover:shadow-md hover:shadow-indigo-500/20 hover:-translate-y-0.5 cursor-pointer active:scale-95"
              title="View Student Profile"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              <span>Profile</span>
            </button>

            <!-- Delete → Auto Archive -->
            <button
              @click="openDeleteModal(item)"
              class="p-2 rounded-xl bg-rose-500/10 hover:bg-rose-600 text-rose-500 hover:text-white border border-rose-500/25 hover:border-rose-600 font-bold transition-all duration-200 flex items-center justify-center shadow-sm hover:shadow-md hover:shadow-rose-500/20 hover:-translate-y-0.5 cursor-pointer active:scale-95"
              title="Archive Student"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </template>
      </DataTable>

      <!-- ===== REGISTER STUDENT MODAL ===== -->
      <Modal :show="showRegisterModal" title="Register New Student & Send Welcome Notice" @close="showRegisterModal = false">
        <form @submit.prevent="submitRegister" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <FormInput label="First Name" v-model="form.first_name" placeholder="First Name" required />
            <FormInput label="Last Name" v-model="form.last_name" placeholder="Last Name" required />
          </div>
          <div class="grid grid-cols-2 gap-4">
            <FormSelect label="Gender" v-model="form.gender" :options="[{ value: 'male', label: 'Male (Lab)' }, { value: 'female', label: 'Female (Gabadh)' }]" placeholder="Select Gender" required />
            <FormInput label="Date of Birth" type="date" v-model="form.dob" required />
          </div>
          <div class="grid grid-cols-2 gap-4">
            <FormSelect label="Class" v-model="form.school_class_id" :options="classes" placeholder="Select Class" required />
            <FormSelect label="Section" v-model="form.section_id" :options="sections" placeholder="Select Section" />
          </div>

          <!-- Fee Type -->
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Fee Type (Nooca Lacagta)</label>
            <div class="grid grid-cols-3 gap-3">
              <button type="button" v-for="opt in feeTypeOptions" :key="opt.value" @click="form.fee_type = opt.value"
                :class="['px-3 py-3 rounded-xl border-2 text-xs font-bold transition-all text-center', form.fee_type === opt.value ? opt.activeClass : 'border-slate-700 bg-slate-900 text-slate-400 hover:border-slate-600']"
              >
                <div class="text-lg mb-1">{{ opt.icon }}</div>
                <div>{{ opt.label }}</div>
                <div class="text-[10px] font-normal opacity-70 mt-0.5">{{ opt.sub }}</div>
              </button>
            </div>
          </div>

          <!-- Guardian Details -->
          <div class="pt-2 border-t border-slate-800">
            <div class="flex items-center justify-between mb-3">
              <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">Guardian / Waalidka Xogtiisa</p>
              <span class="text-[11px] text-emerald-400 font-medium">✨ Waxaa loo diri doonaa fariin toos ah</span>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <FormInput label="Guardian Full Name" v-model="form.guardian_name" placeholder="e.g. Abdi Hassan" required />
              <FormInput label="Guardian Phone / WhatsApp" v-model="form.guardian_phone" placeholder="e.g. 0615000000" required />
            </div>
            <div class="mt-3">
              <FormInput label="Guardian Gmail / Email (Optional)" v-model="form.guardian_email" placeholder="e.g. parent@gmail.com" />
            </div>
            <div class="mt-3">
              <FormInput label="Home Address (Optional)" v-model="form.guardian_address" placeholder="e.g. KM4, Mogadishu" />
            </div>
          </div>

          <!-- Notification Notice -->
          <div class="bg-indigo-500/10 border border-indigo-500/20 p-3 rounded-xl flex items-center gap-3 text-xs text-indigo-300">
            <span class="text-lg">📱</span>
            <span>Diwaangelinta kadib, waxaad toos fariin ugu diri kartaa waalidka adigoo dooranaya <strong>WhatsApp</strong> ama <strong>Gmail / SMS</strong>.</span>
          </div>
        </form>

        <template #footer>
          <button @click="showRegisterModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitRegister" class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg shadow-lg shadow-indigo-600/20">
            Save Student & Next
          </button>
        </template>
      </Modal>

      <!-- ===== DIRECT MESSAGE / NOTIFICATION MODAL ===== -->
      <Modal :show="showNotifyModal" title="Fariin Toos Ah U Dir Waalidka (Direct Parent Message)" max-width="2xl" @close="showNotifyModal = false">
        <div v-if="notifyStudent" class="space-y-4 text-xs">

          <!-- Parent & Student Banner -->
          <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 flex items-center justify-between">
            <div class="space-y-0.5">
              <div class="text-[11px] text-slate-400">Ardayga: <strong class="text-slate-100">{{ notifyStudent.first_name || notifyStudent.name }}</strong> ({{ notifyStudent.student_id_number }})</div>
              <div class="text-[11px] text-slate-400">Waalidka: <strong class="text-indigo-400">{{ notifyStudent.guardian?.first_name ? (notifyStudent.guardian.first_name + ' ' + notifyStudent.guardian.last_name) : notifyStudent.guardian_name }}</strong></div>
            </div>
            <div class="text-right space-y-0.5">
              <div class="text-[11px] font-mono text-emerald-400 font-bold">📱 {{ notifyStudent.guardian?.phone || notifyStudent.guardian_phone || 'Lama hayo' }}</div>
              <div class="text-[11px] text-slate-400 font-mono">✉️ {{ notifyStudent.guardian?.email || notifyStudent.guardian_email || 'Email ma laha' }}</div>
            </div>
          </div>

          <!-- Channel Selector Tabs -->
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Dooro Habka Fariinta (Select Channel)</label>
            <div class="grid grid-cols-3 gap-3">
              <button
                type="button"
                @click="notifyForm.channel = 'whatsapp'"
                :class="[
                  'p-3 rounded-xl border-2 font-bold transition-all text-center flex flex-col items-center gap-1',
                  notifyForm.channel === 'whatsapp'
                    ? 'border-emerald-500 bg-emerald-500/10 text-emerald-300'
                    : 'border-slate-800 bg-slate-900 text-slate-400 hover:border-slate-700'
                ]"
              >
                <span class="text-2xl">🟢</span>
                <span class="text-xs">WhatsApp Toos ah</span>
                <span class="text-[10px] font-normal opacity-70">1-Click Open Web/App</span>
              </button>

              <button
                type="button"
                @click="notifyForm.channel = 'email'"
                :class="[
                  'p-3 rounded-xl border-2 font-bold transition-all text-center flex flex-col items-center gap-1',
                  notifyForm.channel === 'email'
                    ? 'border-rose-500 bg-rose-500/10 text-rose-300'
                    : 'border-slate-800 bg-slate-900 text-slate-400 hover:border-slate-700'
                ]"
              >
                <span class="text-2xl">🔴</span>
                <span class="text-xs">Gmail / Email</span>
                <span class="text-[10px] font-normal opacity-70">Direct Compose / Send</span>
              </button>

              <button
                type="button"
                @click="notifyForm.channel = 'sms'"
                :class="[
                  'p-3 rounded-xl border-2 font-bold transition-all text-center flex flex-col items-center gap-1',
                  notifyForm.channel === 'sms'
                    ? 'border-indigo-500 bg-indigo-500/10 text-indigo-300'
                    : 'border-slate-800 bg-slate-900 text-slate-400 hover:border-slate-700'
                ]"
              >
                <span class="text-2xl">📱</span>
                <span class="text-xs">SMS Toos ah</span>
                <span class="text-[10px] font-normal opacity-70">Mobile SMS App</span>
              </button>
            </div>
          </div>

          <!-- Quick Template Selector -->
          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label class="text-xs font-semibold uppercase tracking-wider text-slate-300">Qoraalka Diyaar Ah (Quick Templates)</label>
              <span class="text-[10px] text-slate-500">Taabo mid ka mid ah si uu qoraalku u buuxsamo</span>
            </div>
            <div class="flex flex-wrap gap-2">
              <button
                type="button"
                @click="applyTemplate('admission')"
                class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-indigo-300 text-xs font-medium transition-colors border border-slate-700"
              >
                🎓 Diwaangelin Cusub (Welcome)
              </button>
              <button
                type="button"
                @click="applyTemplate('fee')"
                class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-300 text-xs font-medium transition-colors border border-slate-700"
              >
                💳 Xusuusin Lacagta (Fee Due)
              </button>
              <button
                type="button"
                @click="applyTemplate('general')"
                class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-emerald-300 text-xs font-medium transition-colors border border-slate-700"
              >
                📢 Fariin Guud (Notice)
              </button>
            </div>
          </div>

          <!-- Recipient Field -->
          <div>
            <FormInput
              :label="notifyForm.channel === 'email' ? 'Gmail / Email Waalidka' : 'Telephone / WhatsApp Number'"
              v-model="notifyForm.recipient"
              placeholder="e.g. 0615000000 or parent@gmail.com"
              required
            />
          </div>

          <!-- Subject (for Email) -->
          <div v-if="notifyForm.channel === 'email'">
            <FormInput
              label="Subject / Cinwaanka Emailka"
              v-model="notifyForm.subject"
              placeholder="e.g. Wargalin Diwaangelin: Dugsiga Sare"
            />
          </div>

          <!-- Message Textarea -->
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Fariinta Qoraalka (Message Content)</label>
            <textarea
              v-model="notifyForm.message"
              rows="4"
              class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
              placeholder="Halkan ku qor fariinta aad u dirayso waalidka..."
              required
            ></textarea>
          </div>

          <!-- Quick Action Buttons: WhatsApp Launcher / Gmail Launcher -->
          <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
            <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Toos U Fur Barnaamijka (Instant Launcher):</div>
            <div class="flex flex-wrap gap-2">
              <!-- WhatsApp Direct Web Button -->
              <a
                :href="getWhatsAppLink()"
                target="_blank"
                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center gap-1.5 transition-all shadow-md shadow-emerald-600/20"
              >
                <span>🟢 Fur WhatsApp & Dir</span>
              </a>

              <!-- Gmail Direct Web Button -->
              <a
                v-if="notifyForm.channel === 'email' || notifyStudent.guardian?.email || notifyStudent.guardian_email"
                :href="getGmailLink()"
                target="_blank"
                class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs flex items-center gap-1.5 transition-all shadow-md shadow-rose-600/20"
              >
                <span>🔴 Fur Gmail & Dir</span>
              </a>

              <!-- SMS Native Link -->
              <a
                :href="getSmsLink()"
                class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center gap-1.5 transition-all"
              >
                <span>📱 Fur SMS App</span>
              </a>
            </div>
          </div>
        </div>

        <template #footer>
          <button @click="showNotifyModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Xir (Close)</button>
          <button
            @click="submitSaveNotification"
            :disabled="!notifyForm.message || !notifyForm.recipient"
            class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 disabled:opacity-40 text-white rounded-lg shadow-lg shadow-indigo-600/20 flex items-center gap-1.5"
          >
            💾 Diiwaangeli Fariinta (Save in School Log)
          </button>
        </template>
      </Modal>

      <!-- ===== STUDENT PROFILE & GUARDIAN DETAILS MODAL ===== -->
      <Modal :show="showDetailModal" title="Student Profile & Guardian Details" max-width="2xl" @close="showDetailModal = false">
        <div v-if="selectedStudent" class="space-y-4 text-xs">

          <!-- Profile Nav Tabs -->
          <div class="flex border-b border-slate-800 gap-2">
            <button
              @click="profileTab = 'details'"
              :class="[
                'px-4 py-2 font-bold transition-all border-b-2 -mb-px',
                profileTab === 'details' ? 'border-indigo-500 text-indigo-400' : 'border-transparent text-slate-400 hover:text-slate-200'
              ]"
            >
              👤 Xogta Ardayga & Waalidka
            </button>
            <button
              @click="profileTab = 'messages'"
              :class="[
                'px-4 py-2 font-bold transition-all border-b-2 -mb-px flex items-center gap-1.5',
                profileTab === 'messages' ? 'border-indigo-500 text-indigo-400' : 'border-transparent text-slate-400 hover:text-slate-200'
              ]"
            >
              💬 Fariimihii Loo Diray ({{ selectedStudent.guardian_messages?.length || 0 }})
            </button>
          </div>

          <!-- Tab 1: Details -->
          <div v-if="profileTab === 'details'" class="space-y-4">
            <!-- Student Avatar -->
            <div class="flex items-center justify-between bg-slate-950 p-4 rounded-xl border border-slate-800">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-indigo-600/20 border-2 border-indigo-500/30 flex items-center justify-center font-black text-indigo-400 text-xl">
                  {{ selectedStudent.first_name.charAt(0) }}{{ selectedStudent.last_name.charAt(0) }}
                </div>
                <div>
                  <h4 class="text-lg font-black text-slate-100">{{ selectedStudent.first_name }} {{ selectedStudent.last_name }}</h4>
                  <p class="text-slate-400 font-mono text-[11px]">ID: {{ selectedStudent.student_id_number }} • ADM: {{ selectedStudent.admission_number }}</p>
                  <StatusBadge :status="selectedStudent.status" class="mt-1" />
                </div>
              </div>
              <!-- Direct Send Button in Profile -->
              <button
                @click="openNotifyModal(selectedStudent); showDetailModal = false"
                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center gap-1.5 transition-colors shadow-lg shadow-emerald-600/20"
              >
                💬 Fariin U Dir
              </button>
            </div>

            <!-- Student Info Grid -->
            <div class="grid grid-cols-2 gap-3">
              <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                <span class="text-slate-500 block">Class & Section:</span>
                <span class="text-slate-200 font-semibold">{{ selectedStudent.school_class?.name }} ({{ selectedStudent.section?.name || 'Main' }})</span>
              </div>
              <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                <span class="text-slate-500 block">Fee Type:</span>
                <span :class="['font-bold text-xs px-2.5 py-0.5 rounded-full uppercase', selectedStudent.fee_type === 'free' ? 'bg-emerald-500/10 text-emerald-400' : selectedStudent.fee_type === 'half' ? 'bg-amber-500/10 text-amber-400' : 'bg-indigo-500/10 text-indigo-400']">
                  {{ selectedStudent.fee_type === 'free' ? '🎓 Free/Scholarship' : selectedStudent.fee_type === 'half' ? '½ Half Fee' : '💳 Full Fee' }}
                </span>
              </div>
            </div>

            <!-- Guardian Section -->
            <div class="border border-indigo-500/20 rounded-xl overflow-hidden">
              <div class="bg-indigo-500/10 px-4 py-2.5 flex items-center justify-between">
                <h5 class="text-indigo-400 font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                  👨‍👩‍👧 Guardian / Waalidka Xogtiisa
                </h5>
                <button
                  @click="openEditGuardian(selectedStudent.guardian)"
                  class="px-2.5 py-1 rounded-lg bg-indigo-600/30 hover:bg-indigo-600/60 text-indigo-300 text-[10px] font-bold transition-colors"
                >
                  ✏️ Edit Guardian
                </button>
              </div>
              <div class="p-4 grid grid-cols-2 gap-3">
                <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                  <span class="text-slate-500 block">Full Name:</span>
                  <span class="text-slate-200 font-semibold">{{ selectedStudent.guardian?.first_name }} {{ selectedStudent.guardian?.last_name }}</span>
                </div>
                <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                  <span class="text-slate-500 block">Phone Number:</span>
                  <span class="text-emerald-400 font-mono font-bold">{{ selectedStudent.guardian?.phone || 'N/A' }}</span>
                </div>
                <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                  <span class="text-slate-500 block">Email / Gmail:</span>
                  <span class="text-slate-300">{{ selectedStudent.guardian?.email || '—' }}</span>
                </div>
                <div class="bg-slate-950/60 p-3 rounded-lg border border-slate-800">
                  <span class="text-slate-500 block">Relationship:</span>
                  <span class="text-slate-300">{{ selectedStudent.guardian?.relationship || 'Parent' }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Tab 2: Message History -->
          <div v-else class="space-y-3">
            <div v-if="!selectedStudent.guardian_messages || selectedStudent.guardian_messages.length === 0" class="text-center py-8 text-slate-500 bg-slate-950/40 rounded-xl border border-dashed border-slate-700">
              Wali wax fariin ah looma dirin waalidka ardaygan.
            </div>
            <div v-else class="space-y-2">
              <div
                v-for="msg in selectedStudent.guardian_messages"
                :key="msg.id"
                class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 space-y-1.5"
              >
                <div class="flex items-center justify-between">
                  <span :class="[
                    'px-2 py-0.5 rounded text-[10px] font-bold uppercase',
                    msg.channel === 'whatsapp' ? 'bg-emerald-500/10 text-emerald-400' :
                    msg.channel === 'email' ? 'bg-rose-500/10 text-rose-400' : 'bg-indigo-500/10 text-indigo-400'
                  ]">
                    {{ msg.channel }}
                  </span>
                  <span class="text-slate-500 text-[10px] font-mono">{{ new Date(msg.sent_at || msg.created_at).toLocaleString('en-GB') }}</span>
                </div>
                <div class="text-[11px] text-slate-400">Recipient: <strong class="text-slate-200">{{ msg.recipient }}</strong></div>
                <p class="text-slate-300 text-xs bg-slate-900/60 p-2.5 rounded-lg border border-slate-800">{{ msg.message }}</p>
              </div>
            </div>
          </div>
        </div>

        <template #footer>
          <button
            @click="openDeleteModal(selectedStudent); showDetailModal = false"
            class="px-4 py-2 text-xs font-semibold bg-rose-600/20 text-rose-400 border border-rose-500/30 hover:bg-rose-600 hover:text-white rounded-lg transition-all"
          >
            🗑️ Delete → Archive
          </button>
          <button @click="showDetailModal = false" class="px-4 py-2 text-xs font-semibold bg-slate-800 text-slate-200 rounded-lg">Close</button>
        </template>
      </Modal>

      <!-- ===== EDIT GUARDIAN MODAL ===== -->
      <Modal :show="showEditGuardianModal" title="Edit Guardian Details" @close="showEditGuardianModal = false">
        <form @submit.prevent="submitEditGuardian" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <FormInput label="First Name" v-model="guardianForm.first_name" required />
            <FormInput label="Last Name" v-model="guardianForm.last_name" required />
          </div>
          <FormInput label="Phone Number" v-model="guardianForm.phone" placeholder="e.g. 0615000000" required />
          <FormInput label="Email Address" v-model="guardianForm.email" placeholder="e.g. guardian@gmail.com" />
          <FormSelect
            label="Relationship to Student"
            v-model="guardianForm.relationship"
            :options="[
              { value: 'Parent', label: 'Parent (Waalidka)' },
              { value: 'Guardian', label: 'Guardian (Maamulaha)' },
              { value: 'Sibling', label: 'Sibling (Walaalaha)' },
              { value: 'Uncle', label: 'Uncle (Abti/Adeer)' },
              { value: 'Other', label: 'Other (Kale)' },
            ]"
          />
          <FormInput label="Home Address" v-model="guardianForm.address" placeholder="e.g. KM4, Mogadishu" />
        </form>
        <template #footer>
          <button @click="showEditGuardianModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitEditGuardian" class="px-4 py-2 text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">Save Guardian Changes</button>
        </template>
      </Modal>

      <!-- ===== DELETE → AUTO ARCHIVE MODAL ===== -->
      <Modal :show="showDeleteModal" title="Delete Student → Auto Archive" @close="showDeleteModal = false">
        <div v-if="deletingStudent" class="space-y-4">
          <div class="bg-amber-500/10 border border-amber-500/30 p-4 rounded-xl">
            <div class="flex items-start gap-3">
              <div class="text-2xl">🗃️</div>
              <div>
                <p class="font-bold text-amber-400 text-sm mb-1">Ardayga ma tirtirmeynid — waa la Archive garaynayaa!</p>
                <p class="text-xs text-amber-300/80">
                  Marka aad riixdo <strong>"Delete & Archive"</strong>, ardaygu wuxuu toos u aadayaa <strong>Archived Students</strong> qeybta. Xogtiiisa oo dhan — lacagaha, taariikhda, Guardian-ka, iyo xisaabaadka maaliyadeed — waa la ilaalinayaa. Sanado kadib waxaad dib ugu soo celin kartaa hal click.
                </p>
              </div>
            </div>
          </div>

          <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-2 text-xs">
            <div class="flex items-center gap-3 pb-2 border-b border-slate-800">
              <div class="w-8 h-8 rounded-full bg-rose-500/20 border border-rose-500/30 flex items-center justify-center font-bold text-rose-400 text-xs">
                {{ deletingStudent.first_name.charAt(0) }}{{ deletingStudent.last_name.charAt(0) }}
              </div>
              <div>
                <span class="font-bold text-slate-100">{{ deletingStudent.first_name }} {{ deletingStudent.last_name }}</span>
                <span class="text-slate-500 font-mono ml-2">{{ deletingStudent.student_id_number }}</span>
              </div>
            </div>
            <div class="flex justify-between"><span class="text-slate-400">Class:</span><span class="text-slate-200 font-semibold">{{ deletingStudent.school_class?.name || 'N/A' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Guardian:</span><span class="text-slate-200">{{ deletingStudent.guardian?.first_name }} {{ deletingStudent.guardian?.last_name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Guardian Phone:</span><span class="text-indigo-400 font-mono">{{ deletingStudent.guardian?.phone }}</span></div>
          </div>

          <FormInput
            label="Sababta Tirtirka / Reason for Leaving"
            v-model="deleteForm.reason"
            placeholder="e.g. Transferred to another school, relocated, graduated..."
            required
          />
          <FormInput label="Taariikhda Bixitaanka (Leave Date)" type="date" v-model="deleteForm.withdrawal_date" />
        </div>
        <template #footer>
          <button @click="showDeleteModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button @click="submitDelete" :disabled="!deleteForm.reason.trim()" class="px-4 py-2 text-xs font-semibold bg-rose-600 hover:bg-rose-500 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-lg shadow-lg shadow-rose-600/20 flex items-center gap-2">
            🗃️ Delete & Move to Archive
          </button>
        </template>
      </Modal>

    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Modal from '@/Components/Modal.vue';
import FormInput from '@/Components/FormInput.vue';
import FormSelect from '@/Components/FormSelect.vue';

const props = defineProps({
  students: Array,
  classes: Array,
  sections: Array,
  categories: Array,
});

const page = usePage();

// ---- State ----
const searchQuery           = ref('');
const showRegisterModal     = ref(false);
const showDetailModal       = ref(false);
const showEditGuardianModal = ref(false);
const showDeleteModal       = ref(false);
const showNotifyModal       = ref(false);
const profileTab            = ref('details');

const selectedStudent       = ref(null);
const editingGuardian       = ref(null);
const deletingStudent       = ref(null);
const notifyStudent         = ref(null);

// ---- Forms ----
const form = ref({
  first_name: '', last_name: '', gender: 'male', dob: '',
  school_class_id: '', section_id: '', student_category_id: '',
  fee_type: 'full', guardian_name: '', guardian_phone: '',
  guardian_email: '', guardian_address: '',
});

const guardianForm = ref({
  first_name: '', last_name: '', phone: '', email: '',
  relationship: 'Parent', address: '',
});

const deleteForm = ref({
  reason: '',
  withdrawal_date: new Date().toISOString().split('T')[0],
});

const notifyForm = ref({
  channel: 'whatsapp',
  recipient: '',
  subject: '',
  message: '',
});

// ---- Config ----
const studentColumns = [
  { key: 'student_info',  label: 'Student Name & ID' },
  { key: 'class_info',    label: 'Class & Section' },
  { key: 'guardian_info', label: 'Guardian / Waalidka' },
  { key: 'fee_type',      label: 'Fee Type' },
  { key: 'status',        label: 'Status' },
  { key: 'actions',       label: 'Actions' },
];

const feeTypeOptions = [
  { value: 'full', label: 'Full Fee',           sub: 'Lacag Buuxda',    icon: '💳', activeClass: 'border-indigo-500 bg-indigo-500/10 text-indigo-300' },
  { value: 'half', label: 'Half Fee',           sub: 'Badh Lacag',      icon: '½',  activeClass: 'border-amber-500 bg-amber-500/10 text-amber-300' },
  { value: 'free', label: 'Free / Scholarship', sub: 'Bilaash/Deeqsiga',icon: '🎓', activeClass: 'border-emerald-500 bg-emerald-500/10 text-emerald-300' },
];

// ---- Computed ----
const filteredStudents = computed(() => {
  if (!searchQuery.value) return props.students || [];
  const q = searchQuery.value.toLowerCase();
  return (props.students || []).filter(s =>
    s.first_name.toLowerCase().includes(q) ||
    s.last_name.toLowerCase().includes(q) ||
    s.student_id_number?.toLowerCase().includes(q)
  );
});

// Watch for freshly registered student from session flash
watch(
  () => page.props.flash?.registeredStudent,
  (newRegistered) => {
    if (newRegistered) {
      openNotifyModalFromFlash(newRegistered);
    }
  }
);

// ---- Actions ----
const openProfile = (student) => {
  selectedStudent.value = student;
  profileTab.value = 'details';
  showDetailModal.value = true;
};

const openEditGuardian = (guardian) => {
  editingGuardian.value = guardian;
  guardianForm.value = {
    first_name: guardian?.first_name || '',
    last_name:  guardian?.last_name  || '',
    phone:      guardian?.phone      || '',
    email:      guardian?.email      || '',
    relationship: guardian?.relationship || 'Parent',
    address:    guardian?.address    || '',
  };
  showEditGuardianModal.value = true;
};

const openDeleteModal = (student) => {
  deletingStudent.value = student;
  deleteForm.value.reason = '';
  deleteForm.value.withdrawal_date = new Date().toISOString().split('T')[0];
  showDeleteModal.value = true;
};

// ---- Notification Modal Actions ----
const openNotifyModal = (student) => {
  notifyStudent.value = student;
  notifyForm.value.channel = 'whatsapp';
  notifyForm.value.recipient = student.guardian?.phone || '';
  notifyForm.value.subject = `Wargalin Ardayga: ${student.first_name} ${student.last_name}`;
  applyTemplate('admission', student);
  showNotifyModal.value = true;
};

const openNotifyModalFromFlash = (registeredData) => {
  notifyStudent.value = registeredData;
  notifyForm.value.channel = 'whatsapp';
  notifyForm.value.recipient = registeredData.guardian_phone || '';
  notifyForm.value.subject = `Wargalin Diwaangelin: ${registeredData.name}`;
  applyTemplate('admission', registeredData);
  showNotifyModal.value = true;
};

const applyTemplate = (type, studentObj = null) => {
  const s = studentObj || notifyStudent.value;
  if (!s) return;

  const sName = s.first_name ? `${s.first_name} ${s.last_name}` : s.name;
  const gName = s.guardian?.first_name ? `${s.guardian.first_name} ${s.guardian.last_name}` : (s.guardian_name || 'Waalid');
  const cName = s.school_class?.name || s.class_name || 'Dugsiga';
  const idNum = s.student_id_number || 'N/A';
  const feeInfo = s.fee_type === 'free' ? 'Bilaash (Scholarship)' : s.fee_type === 'half' ? 'Badh Lacag (Half Fee)' : 'Lacag Buuxda (Full Fee)';

  if (type === 'admission') {
    notifyForm.value.message = `Asc ${gName},\nWaxaan kugu wargalinaynaa in ardaygaaga ${sName} si guul leh loogu diiwaangeliyay dugsiga, fasalka ${cName}, Student ID: ${idNum}.\nNooca bixinta lacagta: ${feeInfo}.\nKu soo dhawaada dugsiga!`;
  } else if (type === 'fee') {
    notifyForm.value.message = `Asc ${gName},\nWaxaan si xushmad leh kuugu xusuusinaynaa lacagta bisha ee ardaygaaga ${sName} (ID: ${idNum}) in la bixiyo.\nFadlan la xiriir xafiiska maaliyadda. Mahadsanid!`;
  } else if (type === 'general') {
    notifyForm.value.message = `Asc ${gName},\nWaxaan kugu wargalinaynaa fariin muhiim ah oo ku saabsan ardaygaaga ${sName} (ID: ${idNum}).\nFadlan nagala soo xiriir xafiiska maamulka dugsiga.`;
  }
};

// Formatter for phone to international (Somalia +252 or clean)
const cleanPhone = (phone) => {
  if (!phone) return '';
  let p = phone.replace(/[^0-9]/g, '');
  if (p.startsWith('0')) {
    p = '252' + p.substring(1);
  } else if (p.length === 9) {
    p = '252' + p;
  }
  return p;
};

const getWhatsAppLink = () => {
  const phone = cleanPhone(notifyForm.value.recipient);
  const text = encodeURIComponent(notifyForm.value.message);
  return `https://wa.me/${phone}?text=${text}`;
};

const getGmailLink = () => {
  const email = notifyForm.value.channel === 'email' ? notifyForm.value.recipient : (notifyStudent.value?.guardian?.email || notifyStudent.value?.guardian_email || '');
  const subject = encodeURIComponent(notifyForm.value.subject || 'Wargalin Dugsiga');
  const body = encodeURIComponent(notifyForm.value.message);
  return `https://mail.google.com/mail/?view=cm&fs=1&to=${email}&su=${subject}&body=${body}`;
};

const getSmsLink = () => {
  const phone = notifyForm.value.recipient;
  const body = encodeURIComponent(notifyForm.value.message);
  return `sms:${phone}?body=${body}`;
};

const submitRegister = () => {
  router.post('/students', form.value, {
    onSuccess: () => {
      showRegisterModal.value = false;
      form.value = { first_name:'',last_name:'',gender:'male',dob:'',school_class_id:'',section_id:'',student_category_id:'',fee_type:'full',guardian_name:'',guardian_phone:'',guardian_email:'',guardian_address:'' };
    }
  });
};

const submitEditGuardian = () => {
  if (!editingGuardian.value?.id) return;
  router.put(`/guardians/${editingGuardian.value.id}`, guardianForm.value, {
    onSuccess: () => { showEditGuardianModal.value = false; }
  });
};

const submitDelete = () => {
  if (!deleteForm.value.reason.trim()) return;
  router.post(`/students/${deletingStudent.value.id}/withdraw`, deleteForm.value, {
    onSuccess: () => {
      showDeleteModal.value = false;
      deletingStudent.value = null;
    }
  });
};

const submitSaveNotification = () => {
  if (!notifyStudent.value?.id) return;
  router.post(`/students/${notifyStudent.value.id}/notify`, notifyForm.value, {
    onSuccess: () => {
      showNotifyModal.value = false;
    }
  });
};
</script>
