@extends('layouts.frontend')

@section('title', 'Apply for China Scholarship Programme — Elbildad Services')

@section('head')
<style>
    .form-input {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 0.75rem;
        background-color: #fff;
        font-size: 0.875rem;
        color: #1e293b;
        transition: all 0.2s ease;
        outline: none;
    }
    .form-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
    }
    .form-label {
        display: block;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.375rem;
    }
    .step-item.active .step-circle {
        background-color: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37,99,235,0.15);
    }
    .step-item.completed .step-circle {
        background-color: #059669;
        color: #ffffff;
        border-color: #059669;
    }
</style>
@endsection

@section('content')
<main class="pt-28 pb-20 bg-slate-50 dark:bg-darkmode min-h-screen">
    <div class="container mx-auto px-4 lg:max-w-screen-lg">
        
        <!-- Light Header -->
        <div class="mb-8 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800/60 mb-3">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>Stage 01 • Online Registration
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">China Scholarship Application</h1>
            <p class="text-slate-600 dark:text-slate-400 text-sm sm:text-base mt-2 max-w-xl mx-auto">
                Follow our 4 simple steps to submit your profile and credentials for university matching.
            </p>
        </div>

        @if($errors->any())
        <div class="mb-8 rounded-2xl bg-red-50 border border-red-200 p-5 text-sm text-red-700">
            <p class="font-bold mb-2 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                Please correct the following errors before proceeding:
            </p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Multi-Step Stepper -->
        <div class="bg-white dark:bg-darklight rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80 dark:border-gray-800 mb-8" id="formContainer">
            <div class="mb-8">
                <!-- Stepper Progress Bar (Desktop) -->
                <div class="hidden sm:grid grid-cols-4 gap-4 relative">
                    <!-- Step 1 -->
                    <div class="step-item text-center active" id="stepIndicator1">
                        <div class="step-circle w-10 h-10 rounded-full border-2 border-slate-300 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 font-bold flex items-center justify-center mx-auto mb-2 text-sm transition-all">
                            1
                        </div>
                        <span class="text-xs font-bold text-slate-800 dark:text-white block">Personal Details</span>
                        <span class="text-[11px] text-slate-400">Identity &amp; Contact</span>
                    </div>

                    <!-- Step 2 -->
                    <div class="step-item text-center" id="stepIndicator2">
                        <div class="step-circle w-10 h-10 rounded-full border-2 border-slate-300 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 font-bold flex items-center justify-center mx-auto mb-2 text-sm transition-all">
                            2
                        </div>
                        <span class="text-xs font-bold text-slate-800 dark:text-white block">Academic Profile</span>
                        <span class="text-[11px] text-slate-400">Target Level &amp; Major</span>
                    </div>

                    <!-- Step 3 -->
                    <div class="step-item text-center" id="stepIndicator3">
                        <div class="step-circle w-10 h-10 rounded-full border-2 border-slate-300 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 font-bold flex items-center justify-center mx-auto mb-2 text-sm transition-all">
                            3
                        </div>
                        <span class="text-xs font-bold text-slate-800 dark:text-white block">Document Uploads</span>
                        <span class="text-[11px] text-slate-400">Passport &amp; Certificates</span>
                    </div>

                    <!-- Step 4 -->
                    <div class="step-item text-center" id="stepIndicator4">
                        <div class="step-circle w-10 h-10 rounded-full border-2 border-slate-300 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 font-bold flex items-center justify-center mx-auto mb-2 text-sm transition-all">
                            4
                        </div>
                        <span class="text-xs font-bold text-slate-800 dark:text-white block">Review &amp; Submit</span>
                        <span class="text-[11px] text-slate-400">Declaration &amp; Next Stage</span>
                    </div>
                </div>

                <!-- Mobile Progress Bar -->
                <div class="sm:hidden flex items-center justify-between bg-slate-50 dark:bg-slate-800/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-800">
                    <div>
                        <span class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-wider" id="mobileStepText">Step 1 of 4</span>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white" id="mobileStepTitle">Personal Details</h4>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm" id="mobileStepNumber">
                        1/4
                    </div>
                </div>
            </div>

            <!-- Draft Restored Banner -->
            <div id="draftRestoredBanner" class="hidden mb-6 p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900/60 text-xs sm:text-sm text-amber-800 dark:text-amber-200 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>Draft Restored:</strong> We restored your previously entered application fields and documents.</span>
                </div>
                <button type="button" onclick="clearFormDraft()" class="text-xs font-bold text-amber-900 dark:text-amber-100 underline hover:no-underline shrink-0">
                    Start Fresh
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('scholarship.store') }}" method="POST" enctype="multipart/form-data" id="scholarshipForm" novalidate>
                @csrf

                <!-- ================= STEP 1: Personal Information ================= -->
                <div class="step-content space-y-6" id="step1">
                    <div class="pb-3 border-b border-slate-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Step 1: Personal &amp; Contact Information</h2>
                        <p class="text-xs text-slate-500">Please provide your legal names as they appear on your international passport.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="form-label">Full Legal Name (as written on International Passport) <span class="text-red-500">*</span></label>
                            <input type="text" name="full_name" id="fullNameInput" value="{{ old('full_name', auth()->user()?->name) }}" required class="form-input" placeholder="e.g. John Chukwuemeka Doe">
                        </div>

                        <div>
                            <label class="form-label">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="emailInput" value="{{ old('email', auth()->user()?->email) }}" required class="form-input" placeholder="applicant@example.com">
                            <span class="text-[11px] text-slate-400 mt-1 block">Your tracking token and admission updates will be sent here.</span>
                        </div>

                        <div>
                            <label class="form-label">Phone Number (Call) <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" id="phoneInput" value="{{ old('phone') }}" required class="form-input" placeholder="+234 801 234 5678">
                        </div>

                        <div>
                            <label class="form-label">WhatsApp Number <span class="text-red-500">*</span></label>
                            <input type="tel" name="whatsapp" id="whatsappInput" value="{{ old('whatsapp') }}" required class="form-input" placeholder="+234 801 234 5678">
                        </div>

                        <div>
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" value="{{ old('dob') }}" class="form-input">
                        </div>

                        <div>
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-input">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Nationality</label>
                            <input type="text" name="nationality" value="{{ old('nationality', 'Nigerian') }}" class="form-input">
                        </div>

                        <!-- Passport Fields -->
                        <div id="passportFields" class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Passport Number <span class="text-red-500">*</span></label>
                                <input type="text" name="passport_number" id="passportNumberInput" value="{{ old('passport_number') }}" required class="form-input" placeholder="e.g. A12345678">
                            </div>

                            <div>
                                <label class="form-label">Passport Expiry Date</label>
                                <input type="date" name="passport_expiry_date" value="{{ old('passport_expiry_date') }}" class="form-input">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="form-label">Residential Address</label>
                            <textarea name="residential_address" rows="2" class="form-input" placeholder="City, State, Country">{{ old('residential_address') }}</textarea>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 dark:border-gray-800 flex justify-end">
                        <button type="button" onclick="nextStep(2)" class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition text-sm">
                            Next: Academic Details &rarr;
                        </button>
                    </div>
                </div>

                <!-- ================= STEP 2: Academic Profile ================= -->
                <div class="step-content space-y-6 hidden" id="step2">
                    <div class="pb-3 border-b border-slate-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Step 2: Academic Background &amp; Programme Choice</h2>
                        <p class="text-xs text-slate-500">Specify your desired degree level, preferred major, and previous academic history.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Target Academic Level <span class="text-red-500">*</span></label>
                            <select name="academic_level" id="academicLevel" required class="form-input" onchange="toggleAcademicNotes(this.value)">
                                <option value="">Select Target Level</option>
                                <option value="undergraduate" {{ old('academic_level') == 'undergraduate' ? 'selected' : '' }}>Undergraduate (Bachelor's Degree)</option>
                                <option value="postgraduate_masters" {{ old('academic_level') == 'postgraduate_masters' ? 'selected' : '' }}>Postgraduate (Master's Degree)</option>
                                <option value="postgraduate_phd" {{ old('academic_level') == 'postgraduate_phd' ? 'selected' : '' }}>Postgraduate (PhD / Doctorate)</option>
                                <option value="chinese_language" {{ old('academic_level') == 'chinese_language' ? 'selected' : '' }}>Non-Degree (Chinese Language & Culture)</option>
                                <option value="other" {{ old('academic_level') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Desired Major / Field of Study <span class="text-red-500">*</span></label>
                            <input type="text" name="desired_field_of_study" id="desiredMajorInput" value="{{ old('desired_field_of_study') }}" required class="form-input" placeholder="e.g. Computer Science, MBBS, Civil Engineering, Finance">
                        </div>

                        <div id="academicLevelNote" class="sm:col-span-2 p-3.5 rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-800 dark:text-blue-300 text-xs">
                            <strong>Requirement notice:</strong> Undergraduates require a secondary school certificate (WAEC/NECO). Postgraduates require their Bachelor's degree and transcripts.
                        </div>

                        <div>
                            <label class="form-label">Preferred Medium of Instruction</label>
                            <select name="preferred_language" class="form-input">
                                <option value="English" {{ old('preferred_language') == 'English' ? 'selected' : '' }}>English Taught</option>
                                <option value="Chinese" {{ old('preferred_language') == 'Chinese' ? 'selected' : '' }}>Chinese Taught</option>
                                <option value="Bilingual" {{ old('preferred_language') == 'Bilingual' ? 'selected' : '' }}>Bilingual</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Graduation Year (Most Recent)</label>
                            <input type="text" name="graduation_year" value="{{ old('graduation_year') }}" class="form-input" placeholder="e.g. 2024">
                        </div>

                        <div>
                            <label class="form-label">Previous Institution / School Attended</label>
                            <input type="text" name="previous_institution" value="{{ old('previous_institution') }}" class="form-input" placeholder="e.g. University of Lagos / Federal Government College">
                        </div>

                        <div>
                            <label class="form-label">Previous Course Studied</label>
                            <input type="text" name="previous_course" value="{{ old('previous_course') }}" class="form-input" placeholder="e.g. Science / Computer Science">
                        </div>

                        <div>
                            <label class="form-label">GPA or Grade Obtained</label>
                            <input type="text" name="gpa_or_grade" value="{{ old('gpa_or_grade') }}" class="form-input" placeholder="e.g. 4.2/5.0, First Class, 2:1, or WASSCE 5 Credits">
                        </div>

                        <div>
                            <label class="form-label">Scholarship Category Interest</label>
                            <select name="scholarship_category_interest" class="form-input">
                                <option value="Full Scholarship (CSC / Chinese Government)" {{ old('scholarship_category_interest') == 'Full Scholarship (CSC / Chinese Government)' ? 'selected' : '' }}>Full Scholarship (CSC / Chinese Government)</option>
                                <option value="Provincial Government Scholarship" {{ old('scholarship_category_interest') == 'Provincial Government Scholarship' ? 'selected' : '' }}>Provincial Government Scholarship</option>
                                <option value="University Presidential Scholarship" {{ old('scholarship_category_interest') == 'University Presidential Scholarship' ? 'selected' : '' }}>University Presidential Scholarship</option>
                                <option value="Partial / Tuition Fee Waiver" {{ old('scholarship_category_interest') == 'Partial / Tuition Fee Waiver' ? 'selected' : '' }}>Partial / Tuition Fee Waiver</option>
                                <option value="Any Suitable Opportunity" {{ old('scholarship_category_interest') == 'Any Suitable Opportunity' ? 'selected' : '' }}>Any Suitable Opportunity</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="form-label">Preferred Chinese Cities / Universities (If Any)</label>
                            <input type="text" name="preferred_cities" value="{{ old('preferred_cities') }}" class="form-input" placeholder="e.g. Beijing, Shanghai, Guangzhou, or leave blank for our team to match 3–5 top universities">
                        </div>

                        <!-- Recommended Academic Publication link (Masters & PhD) -->
                        <div class="sm:col-span-2 p-4 rounded-2xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50/50 dark:bg-emerald-950/20 transition-all duration-300" id="publicationSection">
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label font-bold text-slate-900 dark:text-white mb-0">
                                    Previous Academic Publication / Research Link
                                    <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-100 dark:bg-emerald-900/60 px-2.5 py-0.5 rounded-full ml-1.5">Recommended for Master's &amp; PhD</span>
                                </label>
                            </div>
                            <input type="url" name="academic_publication_link" id="publicationLinkInput" value="{{ old('academic_publication_link') }}" class="form-input" placeholder="e.g. https://doi.org/... or Google Scholar profile, conference paper, or university repository URL">
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 mt-1.5 block">
                                Provide links to your published journal articles, conference papers, undergraduate thesis, or Google Scholar profile. Highly advantageous for Master's and PhD scholarship admissions.
                            </span>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 dark:border-gray-800 flex items-center justify-between">
                        <button type="button" onclick="prevStep(1)" class="px-6 py-3 rounded-xl font-semibold text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            &larr; Previous
                        </button>
                        <button type="button" onclick="nextStep(3)" class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition text-sm">
                            Next: Document Uploads &rarr;
                        </button>
                    </div>
                </div>

                <!-- ================= STEP 3: Document Uploads ================= -->
                <div class="step-content space-y-6 hidden" id="step3">
                    <div class="pb-3 border-b border-slate-100 dark:border-gray-800">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Step 3: Document Uploads (10 Requirements)</h2>
                                <p class="text-xs text-slate-500">Accepted formats: PDF, JPG, PNG (Max 4MB each). Documents marked with <span class="text-red-500">*</span> are required for initial screening.</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-[11px] font-bold text-emerald-700 dark:text-emerald-300 self-start sm:self-auto">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Camera Auto-Compression Active
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- 1. International Passport -->
                        <div id="passportUploadBox">
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">1. International Passport Data Page <span class="text-red-500">*</span></label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="passport_data_page" id="passportFile" required accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs" onchange="handleFileSelection(this, 'passport_data_page')">
                            <input type="hidden" name="temp_passport_data_page" id="temp_passport_data_page">
                            <div id="upload_status_passport_data_page" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Clear colour scan of your valid international passport data page</span>
                        </div>

                        <!-- 2. Academic Certificate -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">2. Academic Certificate <span class="text-red-500">*</span></label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="academic_certificate" id="certFile" required accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs" onchange="handleFileSelection(this, 'academic_certificate')">
                            <input type="hidden" name="temp_academic_certificate" id="temp_academic_certificate">
                            <div id="upload_status_academic_certificate" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Secondary school (WAEC/NECO) or Bachelor's degree</span>
                        </div>

                        <!-- 3. Academic Transcript -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-1.5">
                                    <label class="form-label mb-0">3. Academic Transcript</label>
                                    <button type="button" onclick="openTranscriptSampleModal()" title="View Sample Academic Transcript" class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900/50 dark:text-blue-300 transition-colors focus:outline-none" aria-label="View Academic Transcript Sample">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="academic_transcript" id="transcriptFile" accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs" onchange="handleFileSelection(this, 'academic_transcript')">
                            <input type="hidden" name="temp_academic_transcript" id="temp_academic_transcript">
                            <div id="upload_status_academic_transcript" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Official statement of results or transcripts (click info icon for sample)</span>
                        </div>

                        <!-- 4. Updated CV -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">4. Updated CV / Resume <span class="text-red-500">*</span></label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="cv" id="cvFile" required accept=".pdf,.doc,.docx" class="form-input text-xs" onchange="handleFileSelection(this, 'cv')">
                            <input type="hidden" name="temp_cv" id="temp_cv">
                            <div id="upload_status_cv" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Your current academic &amp; personal CV</span>
                        </div>

                        <!-- 5. Passport Photo -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">5. Passport Photograph <span class="text-red-500">*</span></label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="passport_photo" id="photoFile" required accept=".jpg,.jpeg,.png" class="form-input text-xs" onchange="handleFileSelection(this, 'passport_photo')">
                            <input type="hidden" name="temp_passport_photo" id="temp_passport_photo">
                            <div id="upload_status_passport_photo" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">White background, colour photograph</span>
                        </div>

                        <!-- 6. Study Plan File -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">6. Study Plan / Personal Statement File</label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="study_plan_file" id="studyPlanFile" accept=".pdf,.doc,.docx" class="form-input text-xs" onchange="handleFileSelection(this, 'study_plan_file')">
                            <input type="hidden" name="temp_study_plan_file" id="temp_study_plan_file">
                            <div id="upload_status_study_plan_file" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Upload your Study Plan or Personal Statement (PDF or Word document)</span>
                        </div>

                        <!-- 7. Recommendation Letters -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">7. Recommendation Letters (For Master's/PhD)</label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB per letter</span>
                            </div>
                            <input type="file" name="recommendation_letters[]" id="recLettersFile" multiple accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs" onchange="handleMultipleFilesSelection(this, 'recommendation_letters')">
                            <input type="hidden" name="temp_recommendation_letters" id="temp_recommendation_letters">
                            <div id="upload_status_recommendation_letters" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Up to 2 recommendation letters from lecturers</span>
                        </div>

                        <!-- 8. Physical Examination Report -->
                        <div class="sm:col-span-2 p-4 rounded-2xl border border-slate-200 dark:border-gray-700 bg-slate-50/80 dark:bg-slate-900/40 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <label class="form-label mb-0 font-bold text-sm text-slate-900 dark:text-white">
                                        8. Physical Examination Report for Foreigners (Medical Form)
                                    </label>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Standard Chinese university/visa medical examination form. Optional at initial submission; required prior to departure.
                                    </p>
                                </div>
                                <a href="{{ route('scholarship.download-physical-exam') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-blue-700 dark:text-blue-300 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900/50 dark:hover:bg-blue-800/50 transition-colors shrink-0 shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Download Official Medical Form (PDF) &darr;
                                </a>
                            </div>
                            <div>
                                <input type="file" name="physical_exam" id="physicalExamFile" accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs" onchange="handleFileSelection(this, 'physical_exam')">
                                <input type="hidden" name="temp_physical_exam" id="temp_physical_exam">
                                <div id="upload_status_physical_exam" class="text-[11px] mt-1 font-semibold"></div>
                                <span class="text-[11px] text-slate-400 mt-1 block">Download the form above, have it completed, signed, and stamped by a licensed hospital/physician, then upload the stamped scan here.</span>
                            </div>
                        </div>

                        <!-- 9. Police Character Certificate -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="form-label mb-0">9. Police Character Certificate</label>
                                <span class="text-[10px] text-slate-400 font-medium">Max 4MB</span>
                            </div>
                            <input type="file" name="police_character_certificate" id="policeCertFile" accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs" onchange="handleFileSelection(this, 'police_character_certificate')">
                            <input type="hidden" name="temp_police_character_certificate" id="temp_police_character_certificate">
                            <div id="upload_status_police_character_certificate" class="text-[11px] mt-1 font-semibold"></div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Non-criminal record / Police Character Clearance Certificate</span>
                        </div>

                        <!-- 10. Video Link -->
                        <div class="sm:col-span-2">
                            <label class="form-label font-bold text-slate-900 dark:text-white">10. Video Link (YouTube or Google Drive)</label>
                            <input type="url" name="intro_video_url" id="introVideoUrlInput" value="{{ old('intro_video_url') }}" class="form-input" placeholder="https://youtube.com/... or Google Drive link">
                            <span class="text-[11px] text-slate-400 mt-1 block">Optional: 1–2 min self-introduction video in English hosted on YouTube or Google Drive (significantly strengthens scholarship selection chances).</span>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 dark:border-gray-800 flex items-center justify-between">
                        <button type="button" onclick="prevStep(2)" class="px-6 py-3 rounded-xl font-semibold text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            &larr; Previous
                        </button>
                        <button type="button" onclick="nextStep(4)" class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition text-sm">
                            Next: Review &amp; Submit &rarr;
                        </button>
                    </div>
                </div>

                <!-- ================= STEP 4: Review & Confirmation ================= -->
                <div class="step-content space-y-6 hidden" id="step4">
                    <div class="pb-3 border-b border-slate-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Step 4: Review Details &amp; Confirmation</h2>
                        <p class="text-xs text-slate-500">Please confirm your application summary and accept terms before final submission.</p>
                    </div>

                    <!-- Summary Card -->
                    <div class="bg-slate-50 dark:bg-slate-800/40 rounded-2xl p-5 border border-slate-200/80 dark:border-gray-700 text-xs sm:text-sm space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="text-slate-400 block text-[11px] uppercase font-bold">Applicant Name</span>
                                <span class="font-bold text-slate-800 dark:text-white text-sm" id="summaryName">—</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[11px] uppercase font-bold">Email Address</span>
                                <span class="font-bold text-slate-800 dark:text-white text-sm" id="summaryEmail">—</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[11px] uppercase font-bold">Phone Number</span>
                                <span class="font-bold text-slate-800 dark:text-white text-sm" id="summaryPhone">—</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[11px] uppercase font-bold">Target Programme</span>
                                <span class="font-bold text-slate-800 dark:text-white text-sm" id="summaryProgramme">—</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stage 02 Next Step Info -->
                    <div class="p-4 rounded-2xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-900 text-xs sm:text-sm text-blue-900 dark:text-blue-200 leading-relaxed">
                        <p class="font-bold mb-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                            Stage 02 Notice: Initial Application Fee (₦100,000)
                        </p>
                        <p>After clicking <strong>Submit Application</strong>, your tracking number will be generated and you will be directed to the secure payment checkout to complete the initial screening fee.</p>
                    </div>

                    <!-- Terms Checkbox -->
                    <label class="flex items-start gap-3 cursor-pointer pt-2">
                        <input type="checkbox" name="terms_accepted" id="termsAccepted" required class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs sm:text-sm text-slate-700 dark:text-slate-300">
                            I declare that all documents and information provided are true, authentic, and accurate. I understand the 12-stage application journey and agree to Elbildad Services terms.
                        </span>
                    </label>

                    <div class="pt-6 border-t border-slate-100 dark:border-gray-800 flex items-center justify-between">
                        <button type="button" onclick="prevStep(3)" class="px-6 py-3 rounded-xl font-semibold text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            &larr; Previous
                        </button>
                        <button type="submit" id="submitBtn" class="inline-flex items-center justify-center px-9 py-4 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-lg shadow-blue-500/20 transition transform hover:-translate-y-0.5 text-sm sm:text-base">
                            <span id="btnText">Submit Application</span>
                            <svg id="btnSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- Sample Academic Transcript Modal -->
<div id="transcriptSampleModal" class="hidden fixed inset-0 z-[99999] items-center justify-center p-4 bg-black/70 backdrop-blur-sm" onclick="if (event.target === this) closeTranscriptSampleModal()">
    <div class="relative w-full max-w-2xl bg-white dark:bg-darklight rounded-3xl shadow-2xl border border-slate-200 dark:border-gray-700 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-gray-800">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Sample Academic Transcript</h3>
                <p class="text-xs text-slate-500">Reference guide showing an example official academic transcript layout</p>
            </div>
            <button type="button" onclick="closeTranscriptSampleModal()" class="w-9 h-9 rounded-full bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 flex items-center justify-center font-bold transition" aria-label="Close modal">
                ✕
            </button>
        </div>
        <div class="p-4 sm:p-6 max-h-[75vh] overflow-y-auto bg-slate-50 dark:bg-gray-900/50 text-center">
            <img src="{{ asset('images/scholarship/academic-transcript-sample.png') }}" alt="Sample Academic Transcript" class="mx-auto rounded-xl shadow-md max-w-full h-auto border border-slate-200 dark:border-gray-700">
        </div>
        <div class="px-6 py-3 bg-white dark:bg-darklight border-t border-slate-100 dark:border-gray-800 flex items-center justify-between text-xs">
            <a href="{{ asset('images/scholarship/academic-transcript-sample.png') }}" target="_blank" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">
                Open Full Image &nearr;
            </a>
            <button type="button" onclick="closeTranscriptSampleModal()" class="px-4 py-2 rounded-xl bg-slate-900 text-white dark:bg-slate-700 font-bold hover:bg-slate-800 transition">
                Close
            </button>
        </div>
    </div>
</div>

<script>
    let currentStep = 1;

    const stepTitles = {
        1: 'Personal Details',
        2: 'Academic Profile',
        3: 'Document Uploads',
        4: 'Review & Submit'
    };

    function showStep(step) {
        currentStep = step;

        // Hide all steps
        for (let i = 1; i <= 4; i++) {
            const stepEl = document.getElementById('step' + i);
            const indicatorEl = document.getElementById('stepIndicator' + i);
            if (stepEl) {
                if (i === step) {
                    stepEl.classList.remove('hidden');
                } else {
                    stepEl.classList.add('hidden');
                }
            }
            if (indicatorEl) {
                indicatorEl.classList.remove('active', 'completed');
                if (i === step) {
                    indicatorEl.classList.add('active');
                } else if (i < step) {
                    indicatorEl.classList.add('completed');
                }
            }
        }

        // Mobile progress
        const mobileStepText = document.getElementById('mobileStepText');
        const mobileStepTitle = document.getElementById('mobileStepTitle');
        const mobileStepNumber = document.getElementById('mobileStepNumber');
        if (mobileStepText) mobileStepText.innerText = 'Step ' + step + ' of 4';
        if (mobileStepTitle) mobileStepTitle.innerText = stepTitles[step] || '';
        if (mobileStepNumber) mobileStepNumber.innerText = step + '/4';

        // Update Summary if on step 4
        if (step === 4) {
            const name = document.getElementById('fullNameInput')?.value || '—';
            const email = document.getElementById('emailInput')?.value || '—';
            const phone = document.getElementById('phoneInput')?.value || '—';
            const level = document.getElementById('academicLevel')?.selectedOptions[0]?.text || '';
            const major = document.getElementById('desiredMajorInput')?.value || '';

            const summaryName = document.getElementById('summaryName');
            const summaryEmail = document.getElementById('summaryEmail');
            const summaryPhone = document.getElementById('summaryPhone');
            const summaryProg = document.getElementById('summaryProgramme');

            if (summaryName) summaryName.innerText = name;
            if (summaryEmail) summaryEmail.innerText = email;
            if (summaryPhone) summaryPhone.innerText = phone;
            if (summaryProg) summaryProg.innerText = (major ? major + ' • ' : '') + level;
        }

        // Scroll to container top
        const container = document.getElementById('formContainer');
        if (container) {
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    const MAX_FILE_SIZE_BYTES = 4 * 1024 * 1024; // 4MB maximum
    const MAX_IMAGE_DIMENSION = 1600; // max dimension for camera photos
    const JPEG_QUALITY = 0.82;
    const DRAFT_KEY = 'scholarship_apply_form_draft_v3';
    let saveDraftTimer = null;

    /**
     * Client-side Canvas Image Compression
     * Downscales phone camera photos (often 10MB-25MB) to <600KB while preserving text sharpness.
     */
    function compressImage(file) {
        return new Promise((resolve) => {
            if (!file.type || !file.type.startsWith('image/') || file.type === 'image/svg+xml') {
                resolve(file);
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    let width = img.width;
                    let height = img.height;

                    if (width > MAX_IMAGE_DIMENSION || height > MAX_IMAGE_DIMENSION) {
                        if (width > height) {
                            height = Math.round((height * MAX_IMAGE_DIMENSION) / width);
                            width = MAX_IMAGE_DIMENSION;
                        } else {
                            width = Math.round((width * MAX_IMAGE_DIMENSION) / height);
                            height = MAX_IMAGE_DIMENSION;
                        }
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    canvas.toBlob((blob) => {
                        if (!blob) {
                            resolve(file);
                            return;
                        }
                        const cleanName = (file.name || 'photo').replace(/\.[^/.]+$/, "") + ".jpg";
                        const compressedFile = new File([blob], cleanName, {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });
                        resolve(compressedFile);
                    }, 'image/jpeg', JPEG_QUALITY);
                };
                img.onerror = () => resolve(file);
                img.src = e.target.result;
            };
            reader.onerror = () => resolve(file);
            reader.readAsDataURL(file);
        });
    }

    /**
     * Background Temporary Upload Handler with client compression & 4MB limit check
     */
    async function handleFileSelection(inputEl, fieldName) {
        const statusEl = document.getElementById('upload_status_' + fieldName);
        const tempInput = document.getElementById('temp_' + fieldName);
        if (!inputEl.files || !inputEl.files[0]) return;

        let file = inputEl.files[0];

        // Non-image check (PDF/Doc)
        if (!file.type.startsWith('image/') && file.size > MAX_FILE_SIZE_BYTES) {
            alert(`The file "${file.name}" is ${(file.size / (1024 * 1024)).toFixed(1)}MB, which exceeds the 4MB limit. Please upload a smaller document.`);
            inputEl.value = '';
            if (statusEl) statusEl.innerHTML = `<span class="text-red-500">❌ Exceeds 4MB limit (${(file.size / (1024 * 1024)).toFixed(1)}MB). Please select a file under 4MB.</span>`;
            return;
        }

        if (statusEl) {
            statusEl.innerHTML = `<span class="text-blue-600 dark:text-blue-400 flex items-center gap-1.5"><svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Optimizing &amp; uploading document...</span>`;
        }

        try {
            // Compress image if camera photo
            if (file.type.startsWith('image/')) {
                file = await compressImage(file);
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    inputEl.files = dt.files;
                } catch (err) {
                    console.warn("DataTransfer update omitted", err);
                }
            }

            if (file.size > MAX_FILE_SIZE_BYTES) {
                alert(`The optimized file is ${(file.size / (1024 * 1024)).toFixed(1)}MB, which exceeds 4MB.`);
                inputEl.value = '';
                if (statusEl) statusEl.innerHTML = `<span class="text-red-500">❌ Exceeds 4MB limit.</span>`;
                return;
            }

            // Upload asynchronously to temp storage
            const formData = new FormData();
            formData.append('file', file);
            formData.append('field_name', fieldName);
            formData.append('_token', '{{ csrf_token() }}');

            const response = await fetch("{{ route('scholarship.temp-upload') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();
            if (response.ok && data.success) {
                if (tempInput) tempInput.value = data.temp_key;
                inputEl.removeAttribute('required'); // Temp upload is saved on server, file input no longer strictly required
                if (statusEl) {
                    statusEl.innerHTML = `<span class="text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-1">✓ Uploaded &amp; Saved (${data.size_formatted})</span>`;
                }
                saveFormDraft();
            } else {
                console.warn("Temp upload error", data);
                if (statusEl) statusEl.innerHTML = `<span class="text-amber-600 font-medium">⚠️ Temporary upload failed. File will upload upon form submission.</span>`;
            }
        } catch (error) {
            console.warn("Upload error", error);
            if (statusEl) statusEl.innerHTML = `<span class="text-amber-600 font-medium">⚠️ Offline. File will upload upon form submission.</span>`;
        }
    }

    /**
     * Multiple files background uploader for recommendation letters
     */
    async function handleMultipleFilesSelection(inputEl, fieldName) {
        const statusEl = document.getElementById('upload_status_' + fieldName);
        const tempInput = document.getElementById('temp_' + fieldName);
        if (!inputEl.files || inputEl.files.length === 0) return;

        let files = Array.from(inputEl.files);
        let uploadedKeys = [];

        if (statusEl) {
            statusEl.innerHTML = `<span class="text-blue-600 dark:text-blue-400 flex items-center gap-1.5"><svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Optimizing &amp; uploading letters...</span>`;
        }

        for (let i = 0; i < files.length; i++) {
            let file = files[i];
            if (file.type.startsWith('image/')) {
                file = await compressImage(file);
            }
            if (file.size > MAX_FILE_SIZE_BYTES) {
                alert(`File #${i+1} (${file.name}) exceeds 4MB limit.`);
                inputEl.value = '';
                if (statusEl) statusEl.innerHTML = `<span class="text-red-500">❌ One of the letters exceeds 4MB.</span>`;
                return;
            }

            const formData = new FormData();
            formData.append('file', file);
            formData.append('field_name', fieldName);
            formData.append('_token', '{{ csrf_token() }}');

            try {
                const res = await fetch("{{ route('scholarship.temp-upload') }}", {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    uploadedKeys.push(data.temp_key);
                }
            } catch (err) {
                console.warn("Failed uploading letter", err);
            }
        }

        if (uploadedKeys.length > 0) {
            if (tempInput) tempInput.value = JSON.stringify(uploadedKeys);
            if (statusEl) {
                statusEl.innerHTML = `<span class="text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-1">✓ ${uploadedKeys.length} letter(s) uploaded &amp; saved</span>`;
            }
            saveFormDraft();
        }
    }

    /**
     * LocalStorage Auto-Save & Draft Recovery
     */
    function saveFormDraft() {
        const form = document.getElementById('scholarshipForm');
        if (!form) return;

        const draft = {};
        const fields = [
            'full_name', 'email', 'phone', 'whatsapp', 'dob', 'gender', 'nationality', 'residential_address',
            'passport_number', 'passport_expiry_date',
            'academic_level', 'desired_field_of_study', 'preferred_language', 'previous_institution',
            'previous_course', 'graduation_year', 'gpa_or_grade', 'scholarship_category_interest',
            'preferred_cities', 'academic_publication_link', 'intro_video_url',
            'temp_passport_data_page', 'temp_academic_certificate',
            'temp_academic_transcript', 'temp_cv', 'temp_study_plan_file',
            'temp_passport_photo', 'temp_physical_exam', 'temp_police_character_certificate', 'temp_recommendation_letters'
        ];

        fields.forEach(f => {
            const el = form.elements[f];
            if (el) {
                if (el.type === 'radio') {
                    const checked = form.querySelector(`input[name="${f}"]:checked`);
                    if (checked) draft[f] = checked.value;
                } else if (el.type !== 'file') {
                    draft[f] = el.value;
                }
            }
        });

        try {
            localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
        } catch (e) {
            console.warn('Could not save draft', e);
        }
    }

    function debouncedSaveDraft() {
        clearTimeout(saveDraftTimer);
        saveDraftTimer = setTimeout(saveFormDraft, 300);
    }

    function restoreFormDraft() {
        let raw = null;
        try {
            raw = localStorage.getItem(DRAFT_KEY);
        } catch (e) {
            return;
        }
        if (!raw) return;

        try {
            const draft = JSON.parse(raw);
            const form = document.getElementById('scholarshipForm');
            if (!form) return;

            let hasRestoredAny = false;

            Object.keys(draft).forEach(f => {
                const val = draft[f];
                if (!val) return;

                const el = form.elements[f];
                if (el) {
                    if (el.type === 'radio') {
                        const radio = form.querySelector(`input[name="${f}"][value="${val}"]`);
                        if (radio) {
                            radio.checked = true;
                            hasRestoredAny = true;
                        }
                    } else if (el.type !== 'file') {
                        if (!el.value || el.name.startsWith('temp_')) {
                            el.value = val;
                            hasRestoredAny = true;
                        }
                    }
                }

                // If temp token was restored, update visual indicator
                if (f.startsWith('temp_') && val) {
                    const fieldName = f.replace('temp_', '');
                    const statusEl = document.getElementById('upload_status_' + fieldName);
                    const fileInput = form.elements[fieldName];
                    if (fileInput) fileInput.removeAttribute('required');
                    if (statusEl) {
                        statusEl.innerHTML = `<span class="text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-1">✓ Document saved on server</span>`;
                    }
                }
            });

            if (hasRestoredAny) {
                const banner = document.getElementById('draftRestoredBanner');
                if (banner) banner.classList.remove('hidden');
            }

            const academicLevel = document.getElementById('academicLevel');
            if (academicLevel && academicLevel.value) toggleAcademicNotes(academicLevel.value);

        } catch (e) {
            console.warn('Error restoring draft', e);
        }
    }

    function clearFormDraft() {
        try {
            localStorage.removeItem(DRAFT_KEY);
            window.location.reload();
        } catch (e) {}
    }

    function openTranscriptSampleModal() {
        const modal = document.getElementById('transcriptSampleModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeTranscriptSampleModal() {
        const modal = document.getElementById('transcriptSampleModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTranscriptSampleModal();
        }
    });

    function normalizeUrlInput(el) {
        if (!el) return;
        const val = (el.value || '').trim();
        if (val && !/^https?:\/\//i.test(val)) {
            el.value = 'https://' + val;
        }
    }

    function syncTempFileRequirements() {
        const fieldIds = {
            passport_data_page: 'passportFile',
            academic_certificate: 'certFile',
            cv: 'cvFile',
            passport_photo: 'photoFile'
        };
        Object.keys(fieldIds).forEach(f => {
            const tempVal = document.getElementById('temp_' + f)?.value;
            const fileInput = document.getElementById(fieldIds[f]);
            if (tempVal && fileInput) {
                fileInput.removeAttribute('required');
            }
        });
    }

    function validateStepFields(stepNum) {
        if (stepNum === 1) {
            const step1Ids = ['fullNameInput', 'emailInput', 'phoneInput', 'whatsappInput', 'passportNumberInput'];
            for (const id of step1Ids) {
                const el = document.getElementById(id);
                if (el && !el.checkValidity()) {
                    if (currentStep !== 1) showStep(1);
                    el.reportValidity();
                    return false;
                }
            }
        }

        if (stepNum === 2) {
            const pubLink = document.getElementById('publicationLinkInput');
            normalizeUrlInput(pubLink);
            const step2Ids = ['academicLevel', 'desiredMajorInput', 'publicationLinkInput'];
            for (const id of step2Ids) {
                const el = document.getElementById(id);
                if (el && !el.checkValidity()) {
                    if (currentStep !== 2) showStep(2);
                    el.reportValidity();
                    return false;
                }
            }
        }

        if (stepNum === 3) {
            syncTempFileRequirements();
            const videoInput = document.getElementById('introVideoUrlInput');
            normalizeUrlInput(videoInput);

            const requiredDocs = [
                { tempId: 'temp_passport_data_page', fileId: 'passportFile' },
                { tempId: 'temp_academic_certificate', fileId: 'certFile' },
                { tempId: 'temp_cv', fileId: 'cvFile' },
                { tempId: 'temp_passport_photo', fileId: 'photoFile' }
            ];

            for (const doc of requiredDocs) {
                const tempVal = document.getElementById(doc.tempId)?.value;
                const fileEl = document.getElementById(doc.fileId);
                if (!tempVal && fileEl && !fileEl.checkValidity()) {
                    if (currentStep !== 3) showStep(3);
                    fileEl.reportValidity();
                    return false;
                }
            }

            if (videoInput && !videoInput.checkValidity()) {
                if (currentStep !== 3) showStep(3);
                videoInput.reportValidity();
                return false;
            }
        }

        return true;
    }

    function nextStep(target) {
        if (!validateStepFields(currentStep)) {
            return;
        }
        showStep(target);
    }

    function prevStep(target) {
        showStep(target);
    }

    function toggleAcademicNotes(level) {
        const note = document.getElementById('academicLevelNote');
        const pubSection = document.getElementById('publicationSection');

        if (note) {
            if (level === 'undergraduate') {
                note.innerHTML = '<strong>Undergraduate Stream:</strong> Secondary school certificate (WAEC/NECO/High School) is required. Minimum age is typically 18 at university matriculation.';
            } else if (level === 'postgraduate_masters' || level === 'postgraduate_phd') {
                note.innerHTML = '<strong>Postgraduate Stream:</strong> Bachelor\'s degree certificate, academic transcripts, and 2 academic recommendation letters are required.';
            } else {
                note.innerHTML = '<strong>Requirement notice:</strong> Requirements depend on the university, scholarship category, and programme. Our team will screen your qualifications accordingly.';
            }
        }

        if (pubSection) {
            if (level === 'postgraduate_masters' || level === 'postgraduate_phd') {
                pubSection.classList.add('ring-2', 'ring-emerald-500/50', 'shadow-md');
            } else {
                pubSection.classList.remove('ring-2', 'ring-emerald-500/50', 'shadow-md');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        restoreFormDraft();

        const form = document.getElementById('scholarshipForm');
        if (form) {
            form.addEventListener('input', debouncedSaveDraft);
            form.addEventListener('change', debouncedSaveDraft);
        }

        const academicLevel = document.getElementById('academicLevel');
        if (academicLevel && academicLevel.value) {
            toggleAcademicNotes(academicLevel.value);
        }
    });

    document.getElementById('scholarshipForm').addEventListener('submit', function(e) {
        if (!validateStepFields(1) || !validateStepFields(2) || !validateStepFields(3)) {
            e.preventDefault();
            return;
        }

        const terms = document.getElementById('termsAccepted');
        if (terms && !terms.checked) {
            e.preventDefault();
            terms.reportValidity();
            return;
        }

        // Avoid re-uploading files that are already saved via temp_* tokens
        const allTempMap = {
            passport_data_page: 'passportFile',
            academic_certificate: 'certFile',
            academic_transcript: 'transcriptFile',
            cv: 'cvFile',
            study_plan_file: 'studyPlanFile',
            passport_photo: 'photoFile',
            physical_exam: 'physicalExamFile',
            police_character_certificate: 'policeCertFile'
        };
        Object.keys(allTempMap).forEach(f => {
            const tempVal = document.getElementById('temp_' + f)?.value;
            const fileInput = document.getElementById(allTempMap[f]);
            if (tempVal && fileInput) {
                fileInput.removeAttribute('required');
                try { fileInput.value = ''; } catch (err) {}
            }
        });
        const tempRecs = document.getElementById('temp_recommendation_letters')?.value;
        const recInput = document.getElementById('recLettersFile');
        if (tempRecs && recInput) {
            try { recInput.value = ''; } catch (err) {}
        }

        // Clear local draft upon submission
        try {
            localStorage.removeItem(DRAFT_KEY);
        } catch (err) {}

        const btn = document.getElementById('submitBtn');
        const text = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        btn.disabled = true;
        text.innerText = 'Submitting Application...';
        spinner.classList.remove('hidden');
    });
</script>
@endsection
