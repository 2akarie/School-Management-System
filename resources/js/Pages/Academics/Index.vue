<template>
  <AdminLayout>
    <div class="space-y-6">

      <!-- Flash Alert -->
      <Transition enter-active-class="ease-out duration-200" enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0">
        <div v-if="$page.props.flash?.success" class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center gap-2 shadow-lg">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          {{ $page.props.flash.success }}
        </div>
      </Transition>

      <Transition enter-active-class="ease-out duration-200" enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0">
        <div v-if="$page.props.flash?.error" class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center gap-2 shadow-lg">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
          {{ $page.props.flash.error }}
        </div>
      </Transition>

      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/60 p-6 rounded-2xl border border-slate-800 shadow-xl">
        <div>
          <h2 class="text-2xl font-black text-slate-100 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0v-4m0 4h4"/>
            </svg>
            Academic Setup (Fasallada & Maadooyinka)
          </h2>
          <p class="text-xs text-slate-400 mt-1">
            Halkan waxaad toos kaga dari kartaa fasallo cusub, qaybaha (sections), iyo maadooyinka manhajka ee dugsiga.
          </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3">
          <button
            @click="openAddClassModal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs transition-all shadow-lg shadow-indigo-600/20"
          >
            🎓 + Ku Dar Fasal (Add Class)
          </button>
          <button
            @click="openAddSubjectModal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition-all shadow-lg shadow-emerald-600/20"
          >
            📚 + Ku Dar Maado (Add Subject)
          </button>
        </div>
      </div>

      <!-- Grid Layout for Classes & Subjects -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- ===== CLASSES & SECTIONS CARD ===== -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-5 shadow-xl space-y-4">
          <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <div class="flex items-center gap-2">
              <span class="text-xl">🎓</span>
              <h3 class="text-base font-bold text-slate-100">Active Classes & Sections (Fasallada)</h3>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs text-indigo-400 font-bold bg-indigo-500/10 px-2.5 py-1 rounded-full border border-indigo-500/20">
                {{ classes.length }} Classes
              </span>
              <button
                @click="openAddClassModal"
                class="px-2.5 py-1 rounded-lg bg-indigo-600/20 hover:bg-indigo-600/40 text-indigo-300 font-bold text-xs border border-indigo-500/30 transition-colors"
              >
                + Add
              </button>
            </div>
          </div>

          <div v-if="classes.length === 0" class="text-center py-12 text-slate-500 text-xs">
            Wali wax fasal ah lama abuurin. Taabo button-ka kore si aad u bilowdo.
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="c in classes"
              :key="c.id"
              class="bg-slate-950/60 p-4 rounded-xl border border-slate-800 hover:border-slate-700 transition-all flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
            >
              <div>
                <div class="flex items-center gap-2">
                  <h4 class="font-bold text-slate-100 text-sm">{{ c.name }}</h4>
                  <span class="text-xs font-mono font-bold text-indigo-400 bg-indigo-500/10 px-1.5 py-0.5 rounded border border-indigo-500/20">{{ c.code }}</span>
                </div>
                <p class="text-xs text-slate-400 mt-1 flex items-center gap-1.5">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                  Ardayda Dhigata: <strong class="text-slate-200">{{ c.students?.length || 0 }} arday</strong>
                </p>
              </div>

              <!-- Sections & Actions -->
              <div class="flex flex-wrap items-center gap-2">
                <!-- Sections badges -->
                <span
                  v-for="sec in c.sections"
                  :key="sec.id"
                  class="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-800 text-slate-300 border border-slate-700"
                >
                  {{ sec.name }}
                </span>

                <!-- Add Section Button -->
                <button
                  @click="openAddSectionModal(c)"
                  class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 hover:bg-indigo-600/30 text-indigo-300 border border-slate-700 transition-colors"
                  title="Ku dar Section cusub fasalkan"
                >
                  + Section
                </button>

                <!-- Delete Class Button (if 0 students) -->
                <button
                  v-if="(c.students?.length || 0) === 0"
                  @click="deleteClass(c)"
                  class="px-2 py-0.5 rounded text-[11px] font-bold bg-rose-600/20 text-rose-400 hover:bg-rose-600 hover:text-white border border-rose-500/30 transition-colors ml-1"
                  title="Tirtir fasalkan"
                >
                  🗑️
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== CURRICULUM & SUBJECTS CARD ===== -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-5 shadow-xl space-y-4">
          <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <div class="flex items-center gap-2">
              <span class="text-xl">📚</span>
              <h3 class="text-base font-bold text-slate-100">Curriculum Subjects (Maadooyinka)</h3>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-2.5 py-1 rounded-full border border-emerald-500/20">
                {{ subjects.length }} Subjects
              </span>
              <button
                @click="openAddSubjectModal"
                class="px-2.5 py-1 rounded-lg bg-emerald-600/20 hover:bg-emerald-600/40 text-emerald-300 font-bold text-xs border border-emerald-500/30 transition-colors"
              >
                + Add
              </button>
            </div>
          </div>

          <div v-if="subjects.length === 0" class="text-center py-12 text-slate-500 text-xs">
            Wali wax maaddo ah lama kordhin. Taabo button-ka sare si aad u bilowdo.
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="s in subjects"
              :key="s.id"
              class="bg-slate-950/60 p-4 rounded-xl border border-slate-800 hover:border-slate-700 transition-all flex items-center justify-between"
            >
              <div>
                <h4 class="font-bold text-slate-100 text-sm">{{ s.name }}</h4>
                <p class="text-xs font-mono text-slate-500">Code: <span class="text-slate-400">{{ s.code }}</span></p>
              </div>

              <div class="flex items-center gap-2">
                <span
                  :class="[
                    'px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider',
                    s.type === 'core'
                      ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'
                      : 'bg-amber-500/10 text-amber-400 border border-amber-500/20'
                  ]"
                >
                  {{ s.type === 'core' ? 'Core (Qasab)' : 'Elective (Ikhtiyaari)' }}
                </span>

                <!-- Delete Subject Button -->
                <button
                  @click="deleteSubject(s)"
                  class="px-2 py-1 rounded text-xs font-bold bg-rose-600/20 text-rose-400 hover:bg-rose-600 hover:text-white border border-rose-500/30 transition-colors"
                  title="Tirtir maadadan"
                >
                  🗑️
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- ===== MODAL: ADD CLASS ===== -->
      <Modal :show="showAddClassModal" title="Ku Dar Fasal Cusub (Add New Class)" @close="showAddClassModal = false">
        <form id="addClassForm" @submit.prevent="submitAddClass" class="space-y-4 text-xs">
          <div>
            <FormInput
              label="Magaca Fasalka (Class Name)"
              v-model="classForm.name"
              placeholder="e.g. Grade 4, Grade 5, ama Form 1"
              required
            />
            <span v-if="classForm.errors.name" class="text-rose-400 text-[11px] mt-1 block">{{ classForm.errors.name }}</span>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <FormInput
                label="Class Code (Gaaban)"
                v-model="classForm.code"
                placeholder="e.g. G4 ama F1 (Optional)"
              />
              <span v-if="classForm.errors.code" class="text-rose-400 text-[11px] mt-1 block">{{ classForm.errors.code }}</span>
            </div>
            <div>
              <FormInput
                label="Heerka Fasalka (Numeric Grade)"
                type="number"
                v-model="classForm.numeric_grade"
                placeholder="e.g. 4 (Optional)"
              />
              <span v-if="classForm.errors.numeric_grade" class="text-rose-400 text-[11px] mt-1 block">{{ classForm.errors.numeric_grade }}</span>
            </div>
          </div>

          <div>
            <FormInput
              label="Qaybaha Hore Loo Abuurayo (Default Sections)"
              v-model="classForm.sections"
              placeholder="e.g. A, B ama Section A, Section B"
            />
            <p class="text-[11px] text-slate-500 mt-1">Kala saar comma (,), tusaale: A, B (Nidaamku wuxuu si toos ah u abuurayaa Section A iyo Section B).</p>
          </div>
        </form>

        <template #footer>
          <button @click="showAddClassModal = false" type="button" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button
            type="submit"
            form="addClassForm"
            :disabled="classForm.processing || !classForm.name"
            class="px-4 py-2 text-xs font-bold bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 text-white rounded-lg shadow-lg shadow-indigo-600/20 flex items-center gap-1.5"
          >
            <span v-if="classForm.processing">Saving...</span>
            <span v-else>Abuur Fasalka (Save Class)</span>
          </button>
        </template>
      </Modal>

      <!-- ===== MODAL: ADD SUBJECT ===== -->
      <Modal :show="showAddSubjectModal" title="Ku Dar Maado Cusub (Add New Subject)" @close="showAddSubjectModal = false">
        <form id="addSubjectForm" @submit.prevent="submitAddSubject" class="space-y-4 text-xs">
          <div>
            <FormInput
              label="Magaca Maadada (Subject Name)"
              v-model="subjectForm.name"
              placeholder="e.g. Islamic Studies / Tarbiya, Somali, Geography..."
              required
            />
            <span v-if="subjectForm.errors.name" class="text-rose-400 text-[11px] mt-1 block">{{ subjectForm.errors.name }}</span>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <FormInput
                label="Subject Code"
                v-model="subjectForm.code"
                placeholder="e.g. ISL-01, SOM-01 (Optional)"
              />
              <span v-if="subjectForm.errors.code" class="text-rose-400 text-[11px] mt-1 block">{{ subjectForm.errors.code }}</span>
            </div>
            <div>
              <FormSelect
                label="Nooca Maadada (Type)"
                v-model="subjectForm.type"
                :options="[
                  { value: 'core', label: 'Core (Maaddo Qasab Ah)' },
                  { value: 'elective', label: 'Elective (Ikhtiyaari)' },
                ]"
                required
              />
            </div>
          </div>
        </form>

        <template #footer>
          <button @click="showAddSubjectModal = false" type="button" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button
            type="submit"
            form="addSubjectForm"
            :disabled="subjectForm.processing || !subjectForm.name"
            class="px-4 py-2 text-xs font-bold bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-white rounded-lg shadow-lg shadow-emerald-600/20 flex items-center gap-1.5"
          >
            <span v-if="subjectForm.processing">Saving...</span>
            <span v-else>Abuur Maadada (Save Subject)</span>
          </button>
        </template>
      </Modal>

      <!-- ===== MODAL: ADD SECTION ===== -->
      <Modal :show="showAddSectionModal" title="Ku Dar Section Fasalka" @close="showAddSectionModal = false">
        <form id="addSectionForm" @submit.prevent="submitAddSection" class="space-y-4 text-xs">
          <div class="bg-slate-950 p-3 rounded-xl border border-slate-800">
            <span class="text-slate-400">Fasalka:</span>
            <strong class="text-indigo-400 ml-1">{{ selectedClassForSection?.name }} ({{ selectedClassForSection?.code }})</strong>
          </div>

          <div>
            <FormInput
              label="Magaca Section-ka"
              v-model="sectionForm.name"
              placeholder="e.g. Section C ama C"
              required
            />
            <span v-if="sectionForm.errors.name" class="text-rose-400 text-[11px] mt-1 block">{{ sectionForm.errors.name }}</span>
          </div>

          <div>
            <FormInput
              label="Capacity (Tirada Ardayda)"
              type="number"
              v-model="sectionForm.capacity"
              placeholder="40"
            />
          </div>
        </form>

        <template #footer>
          <button @click="showAddSectionModal = false" type="button" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-slate-200">Cancel</button>
          <button
            type="submit"
            form="addSectionForm"
            :disabled="sectionForm.processing || !sectionForm.name"
            class="px-4 py-2 text-xs font-bold bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 text-white rounded-lg shadow-lg shadow-indigo-600/20"
          >
            <span v-if="sectionForm.processing">Saving...</span>
            <span v-else>Ku Dar Section</span>
          </button>
        </template>
      </Modal>

    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Modal from '@/Components/Modal.vue';
import FormInput from '@/Components/FormInput.vue';
import FormSelect from '@/Components/FormSelect.vue';

const props = defineProps({
  classes: Array,
  subjects: Array,
  academicYears: Array,
});

// Modals
const showAddClassModal = ref(false);
const showAddSubjectModal = ref(false);
const showAddSectionModal = ref(false);

const selectedClassForSection = ref(null);

// Forms using Inertia useForm
const classForm = useForm({
  name: '',
  code: '',
  numeric_grade: '',
  sections: 'A, B',
});

const subjectForm = useForm({
  name: '',
  code: '',
  type: 'core',
});

const sectionForm = useForm({
  name: '',
  capacity: 40,
});

// Open modal triggers
const openAddClassModal = () => {
  classForm.reset();
  classForm.clearErrors();
  classForm.sections = 'A, B';
  showAddClassModal.value = true;
};

const openAddSubjectModal = () => {
  subjectForm.reset();
  subjectForm.clearErrors();
  subjectForm.type = 'core';
  showAddSubjectModal.value = true;
};

const openAddSectionModal = (schoolClass) => {
  selectedClassForSection.value = schoolClass;
  sectionForm.reset();
  sectionForm.clearErrors();
  sectionForm.capacity = 40;
  showAddSectionModal.value = true;
};

// Form Submissions
const submitAddClass = () => {
  classForm.post('/academics/classes', {
    preserveScroll: true,
    onSuccess: () => {
      showAddClassModal.value = false;
      classForm.reset();
    },
  });
};

const submitAddSubject = () => {
  subjectForm.post('/academics/subjects', {
    preserveScroll: true,
    onSuccess: () => {
      showAddSubjectModal.value = false;
      subjectForm.reset();
    },
  });
};

const submitAddSection = () => {
  if (!selectedClassForSection.value?.id) return;
  sectionForm.post(`/academics/classes/${selectedClassForSection.value.id}/sections`, {
    preserveScroll: true,
    onSuccess: () => {
      showAddSectionModal.value = false;
      selectedClassForSection.value = null;
      sectionForm.reset();
    },
  });
};

const deleteClass = (schoolClass) => {
  if (confirm(`Ma hubtaa inaad tirtirto fasalka '${schoolClass.name}'?`)) {
    router.delete(`/academics/classes/${schoolClass.id}`, {
      preserveScroll: true,
    });
  }
};

const deleteSubject = (subject) => {
  if (confirm(`Ma hubtaa inaad tirtirto maadada '${subject.name}'?`)) {
    router.delete(`/academics/subjects/${subject.id}`, {
      preserveScroll: true,
    });
  }
};
</script>
