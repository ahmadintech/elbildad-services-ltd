<template>
  <AdminLayout>
    <Head title="China Scholarship Programme Dashboard" />
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90">China Scholarship Programme</h2>
        </div>
        <div class="flex items-center gap-3">
          <a
            href="/scholarships/apply"
            target="_blank"
            class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600 transition"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Application Link
          </a>
        </div>
      </div>

      <!-- KPI Stats -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6 md:gap-5">
        <div
          v-for="(stat, index) in stats"
          :key="index"
          class="relative overflow-hidden rounded-2xl border border-gray-200/80 bg-white p-5 dark:border-gray-800 dark:bg-gray-900/60 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group"
        >
          <!-- Top Accent Color Bar -->
          <div
            :class="[
              'absolute top-0 left-0 right-0 h-1.5',
              stat.color === 'blue' ? 'bg-blue-500' :
              stat.color === 'orange' ? 'bg-amber-500' :
              stat.color === 'purple' ? 'bg-purple-500' :
              stat.color === 'indigo' ? 'bg-indigo-500' :
              stat.color === 'red' ? 'bg-red-500' :
              'bg-emerald-500'
            ]"
          ></div>

          <div class="flex items-start justify-between gap-3 pt-1">
            <div class="space-y-1">
              <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                {{ stat.title }}
              </p>
              <h3 class="text-3xl font-black tracking-tight text-gray-900 dark:text-white">
                {{ stat.value }}
              </h3>
            </div>
            <div
              :class="[
                'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-transform group-hover:scale-110',
                stat.color === 'blue' ? 'bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400' :
                stat.color === 'orange' ? 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400' :
                stat.color === 'purple' ? 'bg-purple-50 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400' :
                stat.color === 'indigo' ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400' :
                stat.color === 'red' ? 'bg-red-50 text-red-600 dark:bg-red-950/60 dark:text-red-400' :
                'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400'
              ]"
            >
              <!-- Total Applications Icon -->
              <svg v-if="stat.icon === 'total'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
              <!-- Screening & Pending Icon -->
              <svg v-else-if="stat.icon === 'pending'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
              <!-- University Review Icon -->
              <svg v-else-if="stat.icon === 'progress'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
              <!-- Interview Phase Icon -->
              <svg v-else-if="stat.icon === 'interview'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
              <!-- Rejected Icon -->
              <svg v-else-if="stat.icon === 'rejected'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <!-- Admitted & Visa Ready Icon -->
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters & Search -->
      <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="flex flex-1 flex-col sm:flex-row gap-3 w-full">
          <div class="relative flex-1">
            <input
              v-model="searchQuery"
              @keyup.enter="applyFilters"
              type="text"
              placeholder="Search by student name, email, app no, or major..."
              class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm text-gray-800 dark:text-white placeholder-gray-400 focus:outline-none focus:border-brand-500"
            />
          </div>
          <select
            v-model="selectedStage"
            @change="applyFilters"
            class="rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm text-gray-800 dark:text-white focus:outline-none focus:border-brand-500"
          >
            <option value="">All 12 Stages</option>
            <option v-for="(stageItem, num) in stages" :key="num" :value="num">
              Stage {{ String(num).padStart(2, '0') }}: {{ stageItem.title }}
            </option>
            <option value="rejected">Application Rejected</option>
          </select>
        </div>

        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
          <button
            @click="applyFilters"
            class="rounded-xl bg-brand-500 text-white px-5 py-2.5 text-sm font-semibold hover:bg-brand-600 transition shadow-xs"
          >
            Filter
          </button>
        </div>
      </div>

      <!-- Applications Table -->
      <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            Applicant Dossiers ({{ applications.length }})
          </h3>
        </div>
        <div class="max-w-full overflow-x-auto custom-scrollbar">
          <table class="min-w-full text-left">
            <thead>
              <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 text-xs font-semibold uppercase text-gray-500">
                <th class="px-5 py-3.5">Student / Contact</th>
                <th class="px-5 py-3.5">Level &amp; Major</th>
                <th class="px-5 py-3.5">Current Journey Stage</th>
                <th class="px-5 py-3.5">Milestone Fees</th>
                <th class="px-5 py-3.5">Date</th>
                <th class="px-5 py-3.5 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-sm">
              <tr
                v-for="app in applications"
                :key="app.id"
                class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors"
              >
                <!-- Student -->
                <td class="px-5 py-4">
                  <p class="font-bold text-gray-900 dark:text-white">{{ app.full_name }}</p>
                  <p class="text-xs text-brand-600 font-mono">{{ app.application_no }}</p>
                  <p class="text-xs text-gray-500">{{ app.email }} • {{ app.phone }}</p>
                </td>

                <!-- Major -->
                <td class="px-5 py-4">
                  <p class="font-medium text-gray-800 dark:text-gray-200">{{ app.desired_field_of_study }}</p>
                  <span class="inline-block text-[11px] font-semibold text-gray-500 capitalize">
                    {{ formatLevel(app.academic_level) }} • {{ app.preferred_language }}
                  </span>
                </td>

                <!-- Stage -->
                <td class="px-5 py-4">
                  <div class="flex flex-col items-start gap-1.5">
                    <span
                      v-if="app.status === 'rejected'"
                      class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold bg-red-100 text-red-800 dark:bg-red-950/60 dark:text-red-300"
                    >
                      Rejected (Stage {{ String(app.stage).padStart(2, '0') }})
                    </span>
                    <span
                      v-else
                      :class="[
                        'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold',
                        app.stage <= 3 ? 'bg-orange-100 text-orange-800 dark:bg-orange-950/40 dark:text-orange-300' :
                        app.stage <= 7 ? 'bg-purple-100 text-purple-800 dark:bg-purple-950/40 dark:text-purple-300' :
                        app.stage <= 9 ? 'bg-blue-100 text-blue-800 dark:bg-blue-950/40 dark:text-blue-300' :
                        'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300'
                      ]"
                    >
                      Stage {{ String(app.stage).padStart(2, '0') }}: {{ getStageTitle(app.stage) }}
                    </span>
                    <span
                      v-if="countDocActions(app) > 0"
                      class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300"
                    >
                      {{ countDocActions(app) }} Doc Request(s)
                    </span>
                  </div>
                </td>

                <!-- Milestone Fees (₦100k, $250, $850) -->
                <td class="px-5 py-4">
                  <div class="flex flex-col gap-1 text-[11px]">
                    <div class="flex items-center gap-1.5">
                      <span class="font-semibold text-gray-500">Initial (₦100k):</span>
                      <span :class="app.initial_fee_status === 'paid' ? 'text-emerald-600 font-bold' : 'text-amber-600'">
                        {{ app.initial_fee_status === 'paid' ? '✓ Paid' : 'Pending' }}
                      </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                      <span class="font-semibold text-gray-500">Deposit ($250):</span>
                      <span :class="app.commitment_deposit_status === 'paid' ? 'text-emerald-600 font-bold' : 'text-slate-400'">
                        {{ app.commitment_deposit_status === 'paid' ? '✓ Paid' : 'Unpaid' }}
                      </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                      <span class="font-semibold text-gray-500">Final ($850):</span>
                      <span :class="app.final_fee_status === 'paid' ? 'text-emerald-600 font-bold' : 'text-slate-400'">
                        {{ app.final_fee_status === 'paid' ? '✓ Paid' : 'Unpaid' }}
                      </span>
                    </div>
                  </div>
                </td>

                <!-- Date -->
                <td class="px-5 py-4 text-xs text-gray-500">
                  {{ formatDate(app.created_at) }}
                </td>

                <!-- Actions -->
                <td class="px-5 py-4 text-right">
                  <button
                    @click="openModal(app)"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 px-3 py-1.5 text-xs font-bold hover:bg-brand-100 transition"
                  >
                    Manage &amp; Advance
                  </button>
                </td>
              </tr>
              <tr v-if="applications.length === 0">
                <td colspan="6" class="px-5 py-12 text-center text-gray-500 dark:text-gray-400">
                  No scholarship applications found matching your criteria.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Application Detail & Stage Management Modal -->
    <div
      v-if="isModalOpen && selectedApp"
      class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity"
    >
      <div class="relative w-full max-w-4xl overflow-y-auto rounded-3xl bg-white p-6 dark:bg-gray-900 lg:p-8 max-h-[92vh] shadow-2xl custom-scrollbar space-y-6">
        <!-- Close Button -->
        <button
          @click="isModalOpen = false"
          class="absolute right-5 top-5 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 hover:bg-gray-200 transition"
        >
          ✕
        </button>

        <!-- Modal Header -->
        <div class="border-b border-gray-100 dark:border-gray-800 pb-4">
          <div class="flex items-center gap-2 text-xs font-bold text-brand-600 uppercase tracking-wider mb-1">
            <span>{{ selectedApp.application_no }}</span>
            <span>•</span>
            <span v-if="selectedApp.status === 'rejected'" class="text-red-600">Application Rejected (Stage {{ selectedApp.stage }})</span>
            <span v-else class="text-emerald-600">Stage {{ selectedApp.stage }} of 12</span>
          </div>
          <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white">
            {{ selectedApp.full_name }}
          </h3>
          <p class="text-sm sm:text-base font-semibold text-gray-700 dark:text-gray-300 mt-2 flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 text-gray-800 dark:text-gray-200">
              <svg class="w-4 h-4 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
              {{ selectedApp.email }}
            </span>
            <span class="text-gray-300 dark:text-gray-700">•</span>
            <span class="inline-flex items-center gap-1.5 text-gray-800 dark:text-gray-200">
              <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
              {{ selectedApp.phone }}
            </span>
            <span class="text-gray-300 dark:text-gray-700">•</span>
            <span class="inline-flex items-center gap-1.5 text-gray-800 dark:text-gray-200">
              <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              {{ selectedApp.residential_address || 'No address' }}
            </span>
          </p>

          <!-- Academic & Publication Bar -->
          <div class="mt-3.5 p-3 rounded-xl bg-slate-50 dark:bg-gray-800/60 border border-slate-200/80 dark:border-gray-700 text-xs flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
              <span class="font-bold text-gray-900 dark:text-white">{{ selectedApp.desired_field_of_study }}</span>
              <span class="text-gray-500">({{ formatLevel(selectedApp.academic_level) }} • {{ selectedApp.preferred_language || 'English' }})</span>
              <span class="text-gray-300 dark:text-gray-700">•</span>
              <span class="text-gray-600 dark:text-gray-300">Prev: {{ selectedApp.previous_course || 'N/A' }} @ {{ selectedApp.previous_institution || 'N/A' }}</span>
              <span v-if="selectedApp.gpa_or_grade" class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 font-bold">
                {{ selectedApp.gpa_or_grade }}
              </span>
            </div>
            <div v-if="selectedApp.academic_publication_link">
              <a :href="selectedApp.academic_publication_link" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View Academic Publication &rarr;
              </a>
            </div>
          </div>
        </div>

        <!-- 1. Interactive Stage Selector -->
        <div :class="[
          'rounded-2xl border p-5 space-y-4',
          selectedApp.status === 'rejected'
            ? 'border-red-200 dark:border-red-900 bg-red-50/50 dark:bg-red-950/20'
            : 'border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/20'
        ]">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h4 :class="selectedApp.status === 'rejected' ? 'font-bold text-red-950 dark:text-red-100 text-lg' : 'font-bold text-blue-950 dark:text-blue-100 text-lg'">Update Journey Stage</h4>
            </div>
            <span v-if="selectedApp.status === 'rejected'" class="text-xs font-bold px-3 py-1.5 rounded-full bg-red-600 text-white shadow-xs">
              Currently: Application Rejected
            </span>
            <span v-else class="text-xs font-bold px-3 py-1.5 rounded-full bg-blue-600 text-white shadow-xs">
              Currently: Stage {{ selectedApp.stage }}
            </span>
          </div>

          <form @submit.prevent="submitStatusUpdate" class="space-y-4">
            <div>
              <label class="block text-sm sm:text-base font-bold text-gray-800 dark:text-gray-100 mb-1.5">Select Stage (1 to 12) or Reject</label>
              <select
                v-model="stageSelection"
                @change="onStageChange"
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-sm sm:text-base font-semibold text-gray-800 dark:text-white focus:outline-none focus:border-brand-500 shadow-xs"
              >
                <option v-for="(stageItem, num) in stages" :key="num" :value="Number(num)">
                  Stage {{ String(num).padStart(2, '0') }}: {{ stageItem.title }}
                </option>
                <option value="rejected" class="text-red-600 font-bold">
                  Rejected — Reject Entire Scholarship Application
                </option>
              </select>
              <p v-if="stageSelection === 'rejected'" class="mt-1.5 text-xs font-semibold text-red-600 dark:text-red-400">
                Selecting Rejected will mark the entire scholarship application as rejected and notify the student. Please include the rejection reason in the Comment box below.
              </p>
            </div>

            <div>
              <label class="block text-sm sm:text-base font-bold text-gray-800 dark:text-gray-100 mb-0.5">Comment</label>
              <p class="text-xs text-blue-700 dark:text-blue-300 mb-1.5">This comment will be visible on the student dashboard.</p>
              <textarea
                v-model="statusForm.agent_notes_to_student"
                rows="3"
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-3.5 text-sm sm:text-base leading-relaxed text-gray-800 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"
                placeholder="Sample: We have shortlisted 4 premier science and technology universities for your portfolio. We are currently packaging your application for formal submission."
              ></textarea>
            </div>

            <div>
              <label class="block text-sm sm:text-base font-bold text-gray-800 dark:text-gray-100 mb-1.5">Internal Staff / Agent Notes</label>
              <textarea
                v-model="statusForm.internal_notes"
                rows="3"
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-3.5 text-sm sm:text-base leading-relaxed text-gray-800 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"
                placeholder="Internal records, interview dates, professor contacts, etc."
              ></textarea>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="statusProcessing"
                :class="[
                  'rounded-xl px-6 py-2.5 text-sm font-bold text-white transition',
                  stageSelection === 'rejected'
                    ? 'bg-red-600 hover:bg-red-700'
                    : 'bg-blue-600 hover:bg-blue-700'
                ]"
              >
                {{ statusProcessing ? 'Saving...' : (stageSelection === 'rejected' ? 'Reject Application' : 'Update Application Stage') }}
              </button>
            </div>
          </form>
        </div>

        <!-- 2. University Matching (Stage 05) -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/20 p-5 space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h4 class="font-bold text-gray-800 dark:text-white text-base">Stage 05: University Selection (3–5 Chinese Universities)</h4>
              <p class="text-xs text-gray-500">Record identified matching universities based on student qualifications.</p>
            </div>
          </div>

          <div class="space-y-2">
            <div v-for="(uni, idx) in universityList" :key="idx" class="flex gap-2">
              <input
                type="text"
                v-model="universityList[idx]"
                placeholder="e.g. Zhejiang University / Tsinghua University"
                class="flex-1 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3.5 py-2 text-xs text-gray-800 dark:text-white"
              />
              <button
                type="button"
                @click="removeUniversity(idx)"
                class="px-3 py-1.5 rounded-xl text-xs font-bold bg-red-50 text-red-600 hover:bg-red-100"
              >
                ✕
              </button>
            </div>

            <div class="flex gap-3 pt-2">
              <button
                type="button"
                @click="addUniversity"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-2 text-xs font-bold text-gray-600 hover:bg-gray-100"
              >
                + Add University
              </button>
              <button
                type="button"
                @click="saveUniversities"
                class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-bold text-white hover:bg-emerald-700 transition"
              >
                Save Universities
              </button>
            </div>
          </div>
        </div>

        <!-- 3. Payment Milestones Management -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/20 p-5 space-y-4">
          <h4 class="font-bold text-gray-800 dark:text-white text-base">Payment Milestones</h4>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <!-- Milestone 1 -->
            <div class="p-3.5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-2">
              <div class="flex justify-between items-center">
                <span class="font-bold text-gray-800 dark:text-white">Initial Fee (₦100,000)</span>
                <span :class="selectedApp.initial_fee_status === 'paid' ? 'text-emerald-600 font-bold' : 'text-amber-600 font-semibold'">
                  {{ selectedApp.initial_fee_status }}
                </span>
              </div>
              <p class="text-[11px] text-gray-400">Non-refundable application fee</p>
              <button
                type="button"
                @click="toggleMilestone('initial_fee', selectedApp.initial_fee_status === 'paid' ? 'unpaid' : 'paid')"
                class="w-full py-1.5 rounded-lg border border-gray-200 text-xs font-bold hover:bg-gray-100"
              >
                {{ selectedApp.initial_fee_status === 'paid' ? 'Mark Unpaid' : 'Mark as Paid' }}
              </button>
            </div>

            <!-- Milestone 2 -->
            <div class="p-3.5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-2">
              <div class="flex justify-between items-center">
                <span class="font-bold text-gray-800 dark:text-white">Commitment Deposit ($250)</span>
                <span :class="selectedApp.commitment_deposit_status === 'paid' ? 'text-emerald-600 font-bold' : 'text-amber-600 font-semibold'">
                  {{ selectedApp.commitment_deposit_status }}
                </span>
              </div>
              <p class="text-[11px] text-gray-400">Refundable commitment deposit</p>
              <button
                type="button"
                @click="toggleMilestone('commitment_deposit', selectedApp.commitment_deposit_status === 'paid' ? 'unpaid' : 'paid')"
                class="w-full py-1.5 rounded-lg border border-gray-200 text-xs font-bold hover:bg-gray-100"
              >
                {{ selectedApp.commitment_deposit_status === 'paid' ? 'Mark Unpaid' : 'Mark as Paid' }}
              </button>
            </div>

            <!-- Milestone 3 -->
            <div class="p-3.5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 space-y-2">
              <div class="flex justify-between items-center">
                <span class="font-bold text-gray-800 dark:text-white">Final Fee ($850)</span>
                <span :class="selectedApp.final_fee_status === 'paid' ? 'text-emerald-600 font-bold' : 'text-amber-600 font-semibold'">
                  {{ selectedApp.final_fee_status }}
                </span>
              </div>
              <p class="text-[11px] text-gray-400">Due after interview / review</p>
              <button
                type="button"
                @click="toggleMilestone('final_fee', selectedApp.final_fee_status === 'paid' ? 'unpaid' : 'paid')"
                class="w-full py-1.5 rounded-lg border border-gray-200 text-xs font-bold hover:bg-gray-100"
              >
                {{ selectedApp.final_fee_status === 'paid' ? 'Mark Unpaid' : 'Mark as Paid' }}
              </button>
            </div>
          </div>
        </div>

        <!-- 4. Uploaded Requirements & Documents (10 Requirements) -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3">
          <h4 class="font-bold text-gray-800 dark:text-white text-base">Submitted Academic Documents</h4>
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 text-xs">
            <!-- 1. Passport -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">1. Passport Data Page</p>
                <span class="text-[10px] text-gray-400">No: {{ selectedApp.passport_number || 'Awaiting' }}</span>
                <span v-if="latestDocStatus('passport_data_page')" :class="docStatusBadgeClass(latestDocStatus('passport_data_page'))" class="ml-1 inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('passport_data_page')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.passport_data_page_path" :href="'/storage/' + selectedApp.passport_data_page_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('passport_data_page', !!selectedApp.passport_data_page_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.passport_data_page_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 2. Academic Cert -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">2. Academic Certificate</p>
                <span class="text-[10px] text-gray-400">Grad: {{ selectedApp.graduation_year || '-' }}</span>
                <span v-if="latestDocStatus('academic_certificate')" :class="docStatusBadgeClass(latestDocStatus('academic_certificate'))" class="ml-1 inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('academic_certificate')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.academic_certificate_path" :href="'/storage/' + selectedApp.academic_certificate_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('academic_certificate', !!selectedApp.academic_certificate_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.academic_certificate_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 3. Transcript -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">3. Academic Transcript</p>
                <span class="text-[10px] text-gray-400">GPA: {{ selectedApp.gpa_or_grade || '-' }}</span>
                <span v-if="latestDocStatus('academic_transcript')" :class="docStatusBadgeClass(latestDocStatus('academic_transcript'))" class="ml-1 inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('academic_transcript')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.academic_transcript_path" :href="'/storage/' + selectedApp.academic_transcript_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('academic_transcript', !!selectedApp.academic_transcript_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.academic_transcript_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 4. CV -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">4. Updated CV</p>
                <span v-if="latestDocStatus('cv')" :class="docStatusBadgeClass(latestDocStatus('cv'))" class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('cv')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.cv_path" :href="'/storage/' + selectedApp.cv_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('cv', !!selectedApp.cv_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.cv_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 5. Study Plan -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">5. Study Plan</p>
                <span v-if="latestDocStatus('study_plan_file')" :class="docStatusBadgeClass(latestDocStatus('study_plan_file'))" class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('study_plan_file')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.study_plan_path" :href="'/storage/' + selectedApp.study_plan_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else-if="selectedApp.study_plan_text" class="text-brand-600 font-semibold cursor-pointer" @click="showText(selectedApp.study_plan_text)">
                  Read Text
                </span>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('study_plan_file', !!selectedApp.study_plan_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.study_plan_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 6. Photo -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">6. Passport Photo</p>
                <span v-if="latestDocStatus('passport_photo')" :class="docStatusBadgeClass(latestDocStatus('passport_photo'))" class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('passport_photo')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.passport_photo_path" :href="'/storage/' + selectedApp.passport_photo_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('passport_photo', !!selectedApp.passport_photo_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.passport_photo_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 7. Recommendations -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">7. Recommendations</p>
                <span v-if="latestDocStatus('recommendation_letters')" :class="docStatusBadgeClass(latestDocStatus('recommendation_letters'))" class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('recommendation_letters')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <div v-if="selectedApp.recommendation_letters_paths && selectedApp.recommendation_letters_paths.length">
                  <a
                    v-for="(path, i) in selectedApp.recommendation_letters_paths"
                    :key="i"
                    :href="'/storage/' + path"
                    target="_blank"
                    class="text-brand-600 font-bold hover:underline mr-1"
                  >
                    [{{ i+1 }}]
                  </a>
                </div>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('recommendation_letters', !!(selectedApp.recommendation_letters_paths && selectedApp.recommendation_letters_paths.length))" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ (selectedApp.recommendation_letters_paths && selectedApp.recommendation_letters_paths.length) ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 8. Physical Exam -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">8. Physical Exam</p>
                <span v-if="latestDocStatus('physical_exam')" :class="docStatusBadgeClass(latestDocStatus('physical_exam'))" class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('physical_exam')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.physical_exam_path" :href="'/storage/' + selectedApp.physical_exam_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('physical_exam', !!selectedApp.physical_exam_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.physical_exam_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 9. Police Character Certificate -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-gray-800 dark:text-white truncate">9. Police Character</p>
                <span v-if="latestDocStatus('police_character_certificate')" :class="docStatusBadgeClass(latestDocStatus('police_character_certificate'))" class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold">
                  {{ formatDocStatus(latestDocStatus('police_character_certificate')) }}
                </span>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a v-if="selectedApp.police_character_certificate_path" :href="'/storage/' + selectedApp.police_character_certificate_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                  View &darr;
                </a>
                <span v-else class="text-gray-400">None</span>
                <button type="button" @click="prefillDocAction('police_character_certificate', !!selectedApp.police_character_certificate_path)" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 hover:bg-amber-200 text-[10px] font-bold">
                  {{ selectedApp.police_character_certificate_path ? 'Reject' : 'Request' }}
                </button>
              </div>
            </div>

            <!-- 10. Video -->
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 flex items-center justify-between gap-2">
              <div>
                <p class="font-bold text-gray-800 dark:text-white">10. Intro Video</p>
              </div>
              <a v-if="selectedApp.intro_video_path" :href="'/storage/' + selectedApp.intro_video_path" target="_blank" class="text-brand-600 font-bold hover:underline">
                Play &darr;
              </a>
              <a v-else-if="selectedApp.intro_video_url" :href="selectedApp.intro_video_url" target="_blank" class="text-brand-600 font-bold hover:underline">
                Open URL
              </a>
              <span v-else class="text-gray-400">None</span>
            </div>
          </div>
        </div>

        <!-- 5. Document Requests & Rejections (Visible to Student & Agent) -->
        <div ref="docRequestSection" class="rounded-2xl border border-amber-200 dark:border-amber-900/60 bg-amber-50/40 dark:bg-amber-950/10 p-5 space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h4 class="font-bold text-gray-900 dark:text-white text-base">Document Requests &amp; Rejections</h4>
              <p class="text-xs text-gray-500">Reject a submitted document or request a new document from the student. Both you and the student will see all items and uploads here.</p>
            </div>
          </div>

          <form @submit.prevent="submitDocumentRequest" class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div>
              <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Action Type</label>
              <select v-model="docRequestForm.request_type" class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-xs font-semibold text-gray-800 dark:text-white">
                <option value="request">Request New / Missing Document</option>
                <option value="rejection">Reject Submitted Document (Re-upload)</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Document</label>
              <select v-model="docRequestForm.document_key" @change="onDocKeyChange" class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-xs font-semibold text-gray-800 dark:text-white">
                <option v-for="(cfg, key) in documentTypes" :key="key" :value="key">{{ cfg.label }}</option>
                <option value="custom">Custom / Other Document</option>
              </select>
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Document Title</label>
              <input
                type="text"
                v-model="docRequestForm.document_label"
                required
                placeholder="e.g. Police Character Certificate or Notarized Birth Certificate"
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-xs text-gray-800 dark:text-white"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Reason / Instructions (Visible to Student)</label>
              <textarea
                v-model="docRequestForm.agent_note"
                rows="2"
                required
                placeholder="e.g. The uploaded passport scan is blurry. Please upload a clearer colour copy showing all corners."
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-xs text-gray-800 dark:text-white"
              ></textarea>
            </div>

            <div class="sm:col-span-2 flex justify-end">
              <button
                type="submit"
                :disabled="docRequestProcessing"
                class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-bold text-white hover:bg-amber-700 transition"
              >
                {{ docRequestProcessing ? 'Sending...' : (docRequestForm.request_type === 'rejection' ? 'Reject & Request Re-upload' : 'Send Document Request') }}
              </button>
            </div>
          </form>

          <!-- Document Request History -->
          <div v-if="selectedApp.document_requests && selectedApp.document_requests.length" class="space-y-2.5">
            <div
              v-for="req in selectedApp.document_requests"
              :key="req.id"
              class="p-3.5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 space-y-2 text-xs"
            >
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="font-bold text-gray-900 dark:text-white">{{ req.document_label }}</span>
                  <span
                    :class="req.request_type === 'rejection' ? 'bg-red-100 text-red-700 dark:bg-red-950/60 dark:text-red-300' : 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300'"
                    class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                  >
                    {{ req.request_type === 'rejection' ? 'Rejected' : 'Requested' }}
                  </span>
                  <span :class="docStatusBadgeClass(req.status)" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase">
                    {{ formatDocStatus(req.status) }}
                  </span>
                </div>
                <span class="text-[11px] text-gray-400">{{ formatDate(req.created_at) }}</span>
              </div>

              <p class="text-gray-600 dark:text-gray-300 bg-gray-50 dark:bg-gray-800/60 p-2.5 rounded-lg">
                <strong class="text-gray-800 dark:text-white">Note:</strong> {{ req.agent_note }}
              </p>

              <div v-if="req.file_path" class="flex flex-wrap items-center justify-between gap-2 pt-1">
                <a :href="'/storage/' + req.file_path" target="_blank" class="inline-flex items-center gap-1 text-brand-600 font-bold hover:underline">
                  View Student Uploaded Document &darr;
                </a>
                <span v-if="req.student_note" class="text-[11px] text-gray-500">Student note: "{{ req.student_note }}"</span>
              </div>

              <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                <button
                  v-if="req.file_path && req.status !== 'approved'"
                  type="button"
                  @click="updateDocRequestStatus(req, 'approved')"
                  class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-bold hover:bg-emerald-700 text-[11px]"
                >
                  Approve
                </button>
                <button
                  v-if="req.status !== 'rejected'"
                  type="button"
                  @click="updateDocRequestStatus(req, 'rejected')"
                  class="px-3 py-1 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-bold text-[11px]"
                >
                  Reject
                </button>
                <button
                  type="button"
                  @click="deleteDocRequest(req)"
                  class="px-3 py-1 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 font-bold text-[11px]"
                >
                  Delete
                </button>
              </div>
            </div>
          </div>
        </div>


        <!-- 6. Upload Decision Documents (Stage 11 Admission, Stage 12 JW202) -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/20 p-5 space-y-4">
          <h4 class="font-bold text-gray-800 dark:text-white text-base">Upload Official Decision Documents (Stages 11 &amp; 12)</h4>
          <form @submit.prevent="submitDecisionDocs" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Admission Notice / Offer Letter</label>
              <input type="file" ref="admissionFile" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs" />
              <a v-if="selectedApp.admission_document_path" :href="'/storage/' + selectedApp.admission_document_path" target="_blank" class="text-xs text-emerald-600 font-bold block mt-1 hover:underline">
                Current: Download Admission Letter
              </a>
            </div>

            <div>
              <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">JW202 Visa Form</label>
              <input type="file" ref="jw202File" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs" />
              <a v-if="selectedApp.jw202_document_path" :href="'/storage/' + selectedApp.jw202_document_path" target="_blank" class="text-xs text-blue-600 font-bold block mt-1 hover:underline">
                Current: Download JW202
              </a>
            </div>

            <div class="sm:col-span-2 flex justify-end">
              <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2 text-xs font-bold text-white hover:bg-indigo-700">
                Upload Decision Document(s)
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/components/layout/AdminLayout.vue';

const props = defineProps({
  applications: Array,
  stats: Array,
  agents: Array,
  stages: Object,
  documentTypes: {
    type: Object,
    default: () => ({}),
  },
  currentUser: Object,
  filters: Object,
});

const searchQuery = ref(props.filters.search || '');
const selectedStage = ref(props.filters.stage || '');

const isModalOpen = ref(false);
const selectedApp = ref(null);
const statusProcessing = ref(false);
const docRequestProcessing = ref(false);
const docRequestSection = ref(null);
const stageSelection = ref(1);

const statusForm = reactive({
  stage: 1,
  status: '',
  agent_notes_to_student: '',
  internal_notes: '',
});

const docRequestForm = reactive({
  request_type: 'request',
  document_key: 'police_character_certificate',
  document_label: 'Police Character Certificate',
  agent_note: '',
});

watch(
  () => props.applications,
  (newApps) => {
    if (selectedApp.value && Array.isArray(newApps)) {
      const updated = newApps.find((a) => a.id === selectedApp.value.id);
      if (updated) {
        selectedApp.value = updated;
      }
    }
  },
  { deep: true }
);

const universityList = ref([]);
const admissionFile = ref(null);
const jw202File = ref(null);

function applyFilters() {
  router.get(
    '/admin/scholarships',
    {
      search: searchQuery.value || undefined,
      stage: selectedStage.value || undefined,
    },
    { preserveState: true, replace: true }
  );
}

function onStageChange() {
  if (stageSelection.value === 'rejected') {
    statusForm.status = 'rejected';
    return;
  }
  const num = Number(stageSelection.value);
  statusForm.stage = num;
  if (props.stages && props.stages[num]) {
    statusForm.status = props.stages[num].key;
  }
}

function openModal(app) {
  selectedApp.value = app;
  statusForm.stage = app.stage || 1;
  statusForm.status = app.status || props.stages?.[app.stage]?.key || 'processing';
  stageSelection.value = app.status === 'rejected' ? 'rejected' : Number(app.stage || 1);
  statusForm.agent_notes_to_student = app.agent_notes_to_student || '';
  statusForm.internal_notes = app.internal_notes || '';
  universityList.value = Array.isArray(app.selected_universities) ? [...app.selected_universities] : [];
  isModalOpen.value = true;
}

function submitStatusUpdate() {
  if (!selectedApp.value) return;
  statusProcessing.value = true;
  router.patch(
    `/admin/scholarships/${selectedApp.value.id}/status`,
    statusForm,
    {
      onSuccess: () => {
        statusProcessing.value = false;
        selectedApp.value.stage = statusForm.stage;
        selectedApp.value.status = statusForm.status;
        selectedApp.value.agent_notes_to_student = statusForm.agent_notes_to_student;
        selectedApp.value.internal_notes = statusForm.internal_notes;
      },
      onError: () => {
        statusProcessing.value = false;
      },
    }
  );
}

function addUniversity() {
  universityList.value.push('');
}

function removeUniversity(idx) {
  universityList.value.splice(idx, 1);
}

function saveUniversities() {
  if (!selectedApp.value) return;
  const filtered = universityList.value.filter((u) => u && u.trim() !== '');
  router.patch(
    `/admin/scholarships/${selectedApp.value.id}/universities`,
    { selected_universities: filtered },
    {
      onSuccess: () => {
        selectedApp.value.selected_universities = filtered;
      },
    }
  );
}

function toggleMilestone(milestone, status) {
  if (!selectedApp.value) return;
  router.patch(
    `/admin/scholarships/${selectedApp.value.id}/payment-milestone`,
    { milestone, status },
    {
      onSuccess: () => {
        selectedApp.value[`${milestone}_status`] = status;
      },
    }
  );
}

function submitDecisionDocs() {
  if (!selectedApp.value) return;
  const formData = new FormData();
  if (admissionFile.value?.files?.[0]) {
    formData.append('admission_document', admissionFile.value.files[0]);
  }
  if (jw202File.value?.files?.[0]) {
    formData.append('jw202_document', jw202File.value.files[0]);
  }

  router.post(`/admin/scholarships/${selectedApp.value.id}/decision-documents`, formData);
}

function onDocKeyChange() {
  if (docRequestForm.document_key === 'custom') {
    docRequestForm.document_label = '';
  } else if (props.documentTypes && props.documentTypes[docRequestForm.document_key]) {
    docRequestForm.document_label = props.documentTypes[docRequestForm.document_key].label;
  }
}

function prefillDocAction(docKey, isUploaded) {
  docRequestForm.request_type = isUploaded ? 'rejection' : 'request';
  docRequestForm.document_key = docKey;
  onDocKeyChange();
  docRequestForm.agent_note = '';
  if (docRequestSection.value) {
    docRequestSection.value.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
}

function submitDocumentRequest() {
  if (!selectedApp.value) return;
  docRequestProcessing.value = true;
  router.post(
    `/admin/scholarships/${selectedApp.value.id}/document-requests`,
    docRequestForm,
    {
      preserveScroll: true,
      onSuccess: () => {
        docRequestProcessing.value = false;
        docRequestForm.agent_note = '';
      },
      onError: () => {
        docRequestProcessing.value = false;
      },
    }
  );
}

function updateDocRequestStatus(req, newStatus) {
  if (!selectedApp.value) return;
  let note = undefined;
  if (newStatus === 'rejected') {
    const reason = prompt('Please enter a reason for rejecting this uploaded document:', req.agent_note || '');
    if (reason === null) return;
    note = reason;
  }
  router.patch(
    `/admin/scholarships/${selectedApp.value.id}/document-requests/${req.id}`,
    { status: newStatus, agent_note: note },
    { preserveScroll: true }
  );
}

function deleteDocRequest(req) {
  if (!selectedApp.value) return;
  if (!confirm(`Remove document request "${req.document_label}"?`)) return;
  router.delete(`/admin/scholarships/${selectedApp.value.id}/document-requests/${req.id}`, {
    preserveScroll: true,
  });
}

function countDocActions(app) {
  if (!app || !Array.isArray(app.document_requests)) return 0;
  return app.document_requests.filter((r) => ['pending', 'rejected', 'uploaded'].includes(r.status)).length;
}

function latestDocStatus(docKey) {
  if (!selectedApp.value || !Array.isArray(selectedApp.value.document_requests)) return null;
  const found = selectedApp.value.document_requests.find((r) => r.document_key === docKey);
  return found ? found.status : null;
}

function formatDocStatus(status) {
  if (status === 'pending') return 'Upload Pending';
  if (status === 'uploaded') return 'Re-uploaded';
  if (status === 'approved') return 'Approved';
  if (status === 'rejected') return 'Rejected';
  return status || '';
}

function docStatusBadgeClass(status) {
  if (status === 'approved') return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300';
  if (status === 'uploaded') return 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300';
  if (status === 'rejected') return 'bg-red-100 text-red-700 dark:bg-red-950/60 dark:text-red-300';
  return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300';
}

function showText(text) {
  alert(text);
}

function getStageTitle(stageNum) {
  return props.stages[stageNum]?.title || 'Processing';
}

function formatLevel(lvl) {
  if (!lvl) return 'Undergraduate';
  return lvl.replace('_', ' ');
}

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
</script>
