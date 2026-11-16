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

            <!-- Form -->
            <form action="{{ route('scholarship.store') }}" method="POST" enctype="multipart/form-data" id="scholarshipForm">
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
                            <label class="form-label">WhatsApp Number</label>
                            <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" class="form-input" placeholder="+234 801 234 5678">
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

                        <div>
                            <label class="form-label">Passport Number (Optional if awaiting issuance)</label>
                            <input type="text" name="passport_number" value="{{ old('passport_number') }}" class="form-input" placeholder="e.g. A12345678">
                        </div>

                        <div>
                            <label class="form-label">Passport Expiry Date</label>
                            <input type="date" name="passport_expiry_date" value="{{ old('passport_expiry_date') }}" class="form-input">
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
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Step 3: Document Uploads (9 Requirements)</h2>
                        <p class="text-xs text-slate-500">Accepted formats: PDF, JPG, PNG (Max 5MB each). Documents marked with <span class="text-red-500">*</span> are mandatory for initial screening.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- 1. International Passport -->
                        <div>
                            <label class="form-label">1. International Passport Data Page <span class="text-red-500">*</span></label>
                            <input type="file" name="passport_data_page" id="passportFile" required accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Clear colour scan of the photo data page</span>
                        </div>

                        <!-- 2. Academic Certificate -->
                        <div>
                            <label class="form-label">2. Academic Certificate <span class="text-red-500">*</span></label>
                            <input type="file" name="academic_certificate" id="certFile" required accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Secondary school (WAEC/NECO) or Bachelor's degree</span>
                        </div>

                        <!-- 3. Academic Transcript -->
                        <div>
                            <label class="form-label">3. Academic Transcript <span class="text-red-500">*</span></label>
                            <input type="file" name="academic_transcript" id="transcriptFile" required accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Official statement of results or transcripts</span>
                        </div>

                        <!-- 4. Updated CV -->
                        <div>
                            <label class="form-label">4. Updated CV / Resume <span class="text-red-500">*</span></label>
                            <input type="file" name="cv" id="cvFile" required accept=".pdf,.doc,.docx" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Your current academic &amp; personal CV</span>
                        </div>

                        <!-- 5. Passport Photo -->
                        <div>
                            <label class="form-label">5. Passport Photograph <span class="text-red-500">*</span></label>
                            <input type="file" name="passport_photo" id="photoFile" required accept=".jpg,.jpeg,.png" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">White background, colour photograph</span>
                        </div>

                        <!-- 6. Study Plan File -->
                        <div>
                            <label class="form-label">6. Study Plan / Personal Statement File</label>
                            <input type="file" name="study_plan_file" accept=".pdf,.doc,.docx" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Or type it directly in the text box below</span>
                        </div>

                        <!-- 7. Recommendation Letters -->
                        <div>
                            <label class="form-label">7. Recommendation Letters (For Master's/PhD)</label>
                            <input type="file" name="recommendation_letters[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Up to 2 recommendation letters from lecturers</span>
                        </div>

                        <!-- 8. Physical Examination Report -->
                        <div>
                            <label class="form-label">8. Physical Examination Report (When requested)</label>
                            <input type="file" name="physical_exam" accept=".pdf,.jpg,.jpeg,.png" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">Optional at registration; can be uploaded later</span>
                        </div>

                        <!-- 9. Introduction Video -->
                        <div>
                            <label class="form-label">9. Introduction Video File (Optional, Max 25MB)</label>
                            <input type="file" name="intro_video_file" accept=".mp4,.mov,.webm" class="form-input text-xs">
                            <span class="text-[11px] text-slate-400 mt-1 block">1–2 min video in English (strengthens scholarship chances)</span>
                        </div>

                        <div>
                            <label class="form-label">9b. Video Link (YouTube or Google Drive)</label>
                            <input type="url" name="intro_video_url" value="{{ old('intro_video_url') }}" class="form-input" placeholder="https://youtube.com/... or Google Drive link">
                        </div>

                        <!-- Text Study Plan -->
                        <div class="sm:col-span-2">
                            <label class="form-label">Study Plan / Personal Statement (Text)</label>
                            <textarea name="study_plan_text" rows="3" class="form-input" placeholder="Explain your academic background, reasons for wanting to study in China, and career aspirations...">{{ old('study_plan_text') }}</textarea>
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
                            Stage 02 Notice: Initial Application Fee ($200)
                        </p>
                        <p>After clicking <strong>Submit Application</strong>, your tracking number will be generated and you will be directed to the secure payment checkout to complete the initial screening fee via Zainpay Card or Bank Transfer.</p>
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
                            <span id="btnText">Submit Application &amp; Proceed to Payment ($200) &rarr;</span>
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

    function nextStep(target) {
        // Validation for step 1
        if (currentStep === 1) {
            const name = document.getElementById('fullNameInput');
            const email = document.getElementById('emailInput');
            const phone = document.getElementById('phoneInput');

            if (!name.checkValidity()) {
                name.reportValidity();
                return;
            }
            if (!email.checkValidity()) {
                email.reportValidity();
                return;
            }
            if (!phone.checkValidity()) {
                phone.reportValidity();
                return;
            }
        }

        // Validation for step 2
        if (currentStep === 2) {
            const level = document.getElementById('academicLevel');
            const major = document.getElementById('desiredMajorInput');

            if (!level.checkValidity()) {
                level.reportValidity();
                return;
            }
            if (!major.checkValidity()) {
                major.reportValidity();
                return;
            }
        }

        // Validation for step 3
        if (currentStep === 3) {
            const passport = document.getElementById('passportFile');
            const cert = document.getElementById('certFile');
            const transcript = document.getElementById('transcriptFile');
            const cv = document.getElementById('cvFile');
            const photo = document.getElementById('photoFile');

            if (passport && !passport.checkValidity()) {
                passport.reportValidity();
                return;
            }
            if (cert && !cert.checkValidity()) {
                cert.reportValidity();
                return;
            }
            if (transcript && !transcript.checkValidity()) {
                transcript.reportValidity();
                return;
            }
            if (cv && !cv.checkValidity()) {
                cv.reportValidity();
                return;
            }
            if (photo && !photo.checkValidity()) {
                photo.reportValidity();
                return;
            }
        }

        showStep(target);
    }

    function prevStep(target) {
        showStep(target);
    }

    function toggleAcademicNotes(level) {
        const note = document.getElementById('academicLevelNote');
        if (!note) return;
        if (level === 'undergraduate') {
            note.innerHTML = '<strong>Undergraduate Stream:</strong> Secondary school certificate (WAEC/NECO/High School) is required. Minimum age is typically 18 at university matriculation.';
        } else if (level === 'postgraduate_masters' || level === 'postgraduate_phd') {
            note.innerHTML = '<strong>Postgraduate Stream:</strong> Bachelor\'s degree certificate, academic transcripts, and 2 academic recommendation letters are required.';
        } else {
            note.innerHTML = '<strong>Requirement notice:</strong> Requirements depend on the university, scholarship category, and programme. Our team will screen your qualifications accordingly.';
        }
    }

    document.getElementById('scholarshipForm').addEventListener('submit', function(e) {
        const terms = document.getElementById('termsAccepted');
        if (terms && !terms.checked) {
            e.preventDefault();
            terms.reportValidity();
            return;
        }

        const btn = document.getElementById('submitBtn');
        const text = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        btn.disabled = true;
        text.innerText = 'Submitting Application & Uploading Files...';
        spinner.classList.remove('hidden');
    });
</script>
@endsection
