@extends('layouts.frontend')

@section('title', 'Application Journey — ' . $application->application_no . ' | Elbildad Services')

@section('content')
@php
    $isRejected = $application->status === 'rejected';
@endphp
<main class="pt-28 pb-20 bg-slate-50 dark:bg-darkmode min-h-screen">
    <div class="container mx-auto px-4 lg:max-w-screen-xl">
        <!-- Breadcrumb & Top Bar -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                    <a href="{{ route('scholarship.details') }}" class="hover:text-blue-600">China Scholarship Programme</a>
                    <span>&rsaquo;</span>
                    <span class="text-blue-600">Student Portal</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                    Application Journey: <span class="text-blue-600">{{ $application->application_no }}</span>
                </h1>
            </div>

            <div class="flex items-center gap-3">
                @if($isRejected)
                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300">
                        Application Rejected (Stage {{ sprintf('%02d', $application->stage) }})
                    </span>
                @else
                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                        Stage {{ sprintf('%02d', $application->stage) }} of 12: {{ $application->stage_info['title'] ?? $application->status }}
                    </span>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="mb-8 rounded-2xl bg-emerald-50 border border-emerald-200 p-5 text-sm text-emerald-800 font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-8 rounded-2xl bg-red-50 border border-red-200 p-5 text-sm text-red-800 font-medium">
                {{ session('error') }}
            </div>
        @endif
        @if(session('info'))
            <div class="mb-8 rounded-2xl bg-blue-50 border border-blue-200 p-5 text-sm text-blue-800 font-medium">
                {{ session('info') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: 12-Stage Visual Roadmap (2 cols on lg) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Active Stage / Rejection Alert Box -->
                @if($isRejected)
                <div class="bg-gradient-to-r from-red-600 to-rose-700 text-white rounded-3xl p-6 sm:p-8 shadow-lg relative overflow-hidden">
                    <div class="relative z-10">
                        <span class="text-xs font-bold uppercase tracking-wider text-red-200 block mb-1">Application Decision</span>
                        <h2 class="text-2xl font-black mb-2">Application Rejected</h2>
                        <p class="text-red-100 text-sm max-w-xl leading-relaxed">{{ $application->stage_info['description'] ?? 'Your scholarship application was not approved at this time.' }}</p>
                    </div>
                </div>
                @else
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-3xl p-6 sm:p-8 shadow-lg relative overflow-hidden">
                    <div class="relative z-10">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-200 block mb-1">Current Milestone</span>
                        <h2 class="text-2xl font-black mb-2">Stage {{ sprintf('%02d', $application->stage) }}: {{ $application->stage_info['title'] ?? '' }}</h2>
                        <p class="text-blue-100 text-sm max-w-xl leading-relaxed mb-6">{{ $application->stage_info['description'] ?? '' }}</p>

                        <!-- Action buttons for active stage payments -->
                        @if($application->stage == 2 && $application->initial_fee_status !== 'paid')
                        <a href="{{ route('scholarship.checkout', $application->tracking_token) }}" class="inline-flex items-center px-6 py-3 rounded-xl font-bold text-slate-900 bg-white hover:bg-slate-100 shadow transition">
                            Pay Initial Fee (₦100,000) with Card &rarr;
                        </a>
                        @elseif($application->stage == 4 && $application->commitment_deposit_status !== 'paid')
                        <a href="{{ route('scholarship.checkout', $application->tracking_token) }}" class="inline-flex items-center px-6 py-3 rounded-xl font-bold text-slate-900 bg-white hover:bg-slate-100 shadow transition">
                            Pay Commitment Deposit ($250) &rarr;
                        </a>
                        @elseif($application->stage == 10 && $application->final_fee_status !== 'paid')
                        <a href="{{ route('scholarship.checkout', $application->tracking_token) }}" class="inline-flex items-center px-6 py-3 rounded-xl font-bold text-slate-900 bg-white hover:bg-slate-100 shadow transition">
                            Pay Final Service Fee ($850) &rarr;
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Document Requests & Rejections -->
                @if($application->documentRequests->isNotEmpty())
                <div class="bg-white dark:bg-darklight rounded-3xl p-6 sm:p-8 shadow-sm border border-amber-200 dark:border-amber-900/60">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5 border-b border-slate-100 dark:border-gray-800 pb-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Document Requests &amp; Action Items</h3>
                            <p class="text-xs text-slate-500">Documents requested or flagged for re-upload by your Scholar Agent.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                            {{ $application->documentRequests->whereIn('status', ['pending', 'rejected'])->count() }} Action Needed
                        </span>
                    </div>

                    <div class="space-y-4">
                        @foreach($application->documentRequests as $docReq)
                        <div class="p-4 sm:p-5 rounded-2xl border {{ in_array($docReq->status, ['pending', 'rejected']) ? 'border-amber-300 bg-amber-50/40 dark:border-amber-800 dark:bg-amber-950/20' : ($docReq->status === 'approved' ? 'border-emerald-200 bg-emerald-50/30 dark:border-emerald-900 dark:bg-emerald-950/10' : 'border-blue-200 bg-blue-50/30 dark:border-blue-900 dark:bg-blue-950/10') }}">
                            <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-bold text-slate-900 dark:text-white text-sm sm:text-base">{{ $docReq->document_label }}</h4>
                                        @if($docReq->request_type === 'rejection')
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300">Rejected</span>
                                        @else
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">Requested</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        Requested {{ $docReq->created_at?->format('M d, Y') }}
                                        @if($docReq->requestedBy)
                                            by {{ $docReq->requestedBy->name }}
                                        @endif
                                    </p>
                                </div>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full
                                    @if($docReq->status === 'approved') bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                                    @elseif($docReq->status === 'uploaded') bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                    @elseif($docReq->status === 'rejected') bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300
                                    @else bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300
                                    @endif">
                                    {{ $docReq->status === 'pending' ? 'Upload Required' : ($docReq->status === 'uploaded' ? 'Uploaded (Under Review)' : ucfirst($docReq->status)) }}
                                </span>
                            </div>

                            @if($docReq->agent_note)
                                <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 bg-white/80 dark:bg-gray-900/50 p-3 rounded-xl border border-slate-200/70 dark:border-gray-800 mb-3">
                                    <span class="font-bold text-slate-800 dark:text-white">Agent Note:</span> {{ $docReq->agent_note }}
                                </p>
                            @endif

                            @if($docReq->file_path)
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs mb-3">
                                    <a href="{{ Storage::url($docReq->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 font-bold text-blue-600 dark:text-blue-400 hover:underline">
                                        View Your Uploaded File &darr;
                                    </a>
                                    @if($docReq->uploaded_at)
                                        <span class="text-slate-400">Uploaded {{ $docReq->uploaded_at->format('M d, Y g:i A') }}</span>
                                    @endif
                                </div>
                            @endif

                            @if(in_array($docReq->status, ['pending', 'rejected', 'uploaded']))
                                <form action="{{ route('scholarship.document-requests.upload', [$application->tracking_token, $docReq->id]) }}" method="POST" enctype="multipart/form-data" class="mt-2 pt-3 border-t border-slate-200/60 dark:border-gray-800 flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center">
                                    @csrf
                                    <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="flex-1 text-xs border border-slate-300 dark:border-gray-700 rounded-xl px-3 py-2 bg-white dark:bg-gray-900 text-slate-700 dark:text-slate-200">
                                    <input type="text" name="student_note" placeholder="Optional note for agent" class="sm:w-48 text-xs border border-slate-300 dark:border-gray-700 rounded-xl px-3 py-2 bg-white dark:bg-gray-900 text-slate-700 dark:text-slate-200">
                                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 transition shrink-0">
                                        {{ $docReq->file_path ? 'Replace Upload' : 'Upload Document' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- 12-Stage Timeline List -->
                <div class="bg-white dark:bg-darklight rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 dark:border-gray-800">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 border-b border-slate-100 dark:border-gray-800 pb-3">
                        Complete 12-Stage Application Roadmap
                    </h3>

                    <div class="relative pl-6 sm:pl-8 space-y-8 before:absolute before:left-3 sm:before:left-4 before:top-3 before:bottom-3 before:w-0.5 before:bg-slate-200 dark:before:bg-gray-700">
                        @foreach($stages as $num => $stage)
                        @php
                            $isPassed = $num < $application->stage;
                            $isCurrent = $num === $application->stage;
                            $isUpcoming = $num > $application->stage;
                        @endphp
                        <div class="relative">
                            <!-- Bullet -->
                            <div class="absolute -left-6 sm:-left-8 top-0.5 w-6 h-6 sm:w-8 sm:h-8 rounded-full flex items-center justify-center font-bold text-xs
                                @if($isPassed)
                                    bg-emerald-500 text-white shadow-md shadow-emerald-500/30
                                @elseif($isCurrent && $isRejected)
                                    bg-red-600 text-white ring-4 ring-red-100 dark:ring-red-900
                                @elseif($isCurrent)
                                    bg-blue-600 text-white ring-4 ring-blue-100 dark:ring-blue-900 animate-pulse
                                @else
                                    bg-slate-100 dark:bg-gray-800 text-slate-400 border border-slate-300 dark:border-gray-700
                                @endif
                            ">
                                @if($isPassed)
                                    ✓
                                @elseif($isCurrent && $isRejected)
                                    ✕
                                @else
                                    {{ sprintf('%02d', $num) }}
                                @endif
                            </div>

                            <!-- Stage Card -->
                            <div class="p-4 sm:p-5 rounded-2xl border transition
                                @if($isCurrent && $isRejected)
                                    border-red-300 dark:border-red-800 bg-red-50/60 dark:bg-red-950/20 shadow-sm
                                @elseif($isCurrent)
                                    border-blue-300 dark:border-blue-700 bg-blue-50/40 dark:bg-blue-950/20 shadow-sm
                                @elseif($isPassed)
                                    border-emerald-100 dark:border-emerald-950/30 bg-emerald-50/20 dark:bg-emerald-950/10
                                @else
                                    border-slate-100 dark:border-gray-800/80 bg-white dark:bg-darklight opacity-75
                                @endif
                            ">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                    <h4 class="font-bold text-slate-900 dark:text-white text-base">
                                        {{ $stage['title'] }}
                                    </h4>
                                    @if($isPassed)
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">Completed</span>
                                    @elseif($isCurrent && $isRejected)
                                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-red-600 text-white">Rejected at Stage {{ sprintf('%02d', $num) }}</span>
                                    @elseif($isCurrent)
                                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-blue-600 text-white">Active Stage</span>
                                    @elseif($isRejected)
                                        <span class="text-[11px] font-semibold text-slate-400">Not Reached</span>
                                    @else
                                        <span class="text-[11px] font-semibold text-slate-400">Upcoming</span>
                                    @endif
                                </div>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $stage['description'] }}</p>

                                @if(!$isRejected && $isCurrent && in_array($num, [2, 4, 10]))
                                <div class="mt-3 pt-3 border-t border-blue-200/60 dark:border-blue-900/50 flex items-center justify-between">
                                    <span class="text-xs font-semibold text-blue-700 dark:text-blue-300">Payment required to advance</span>
                                    <a href="{{ route('scholarship.checkout', $application->tracking_token) }}" class="text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-lg transition">
                                        Pay with Card &rarr;
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Student Profile, Matched Universities, Documents & Agent -->
            <div class="space-y-6">
                <!-- Assigned Agent Card -->
                <div class="bg-white dark:bg-darklight rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-gray-800 pb-2">
                        Assigned Scholar Agent
                    </h3>
                    @if($application->assignedAgent)
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-lg">
                                {{ strtoupper(substr($application->assignedAgent->name, 0, 2)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">{{ $application->assignedAgent->name }}</h4>
                                <p class="text-xs text-slate-500">Scholarship Processing Specialist</p>
                                <span class="inline-block mt-1 text-xs font-semibold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-0.5 rounded">Active Agent</span>
                            </div>
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-gray-800 text-center text-xs text-slate-500">
                            A dedicated Scholar Agent is being assigned to your application file.
                        </div>
                    @endif

                    @if($application->agent_notes_to_student)
                        <div class="mt-4 pt-4 border-t border-slate-100 dark:border-gray-800">
                            <p class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Comment from Agent:</p>
                            <p class="text-xs text-slate-600 dark:text-slate-400 bg-blue-50/50 dark:bg-blue-950/20 p-3 rounded-xl border border-blue-100 dark:border-blue-900 leading-relaxed">
                                {{ $application->agent_notes_to_student }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Matched Chinese Universities (Stage 05) -->
                <div class="bg-white dark:bg-darklight rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-gray-800 pb-2">
                        Matched Chinese Universities (3–5)
                    </h3>
                    @if(!empty($application->selected_universities) && is_array($application->selected_universities))
                        <ul class="space-y-2">
                            @foreach($application->selected_universities as $uni)
                            <li class="flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 p-2.5 rounded-xl bg-slate-50 dark:bg-gray-800">
                                <span class="text-blue-600 font-bold">🏛</span>
                                {{ is_string($uni) ? $uni : ($uni['name'] ?? 'University') }}
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Our academic team selects 3–5 top matching Chinese universities once document screening and commitment deposit (Stage 05) are reached.
                        </p>
                    @endif
                </div>

                <!-- Official Admission & Visa Documents (Stages 11 & 12) -->
                @if($application->admission_document_path || $application->jw202_document_path)
                <div class="bg-white dark:bg-darklight rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-gray-800 pb-2">
                        Official Decision Documents
                    </h3>
                    <div class="space-y-3">
                        @if($application->admission_document_path)
                        <a href="{{ Storage::url($application->admission_document_path) }}" target="_blank" class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-800 dark:text-emerald-300 text-xs font-semibold hover:bg-emerald-100 transition">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                                Download Admission Notice
                            </span>
                            <span>&darr;</span>
                        </a>
                        @endif

                        @if($application->jw202_document_path)
                        <a href="{{ Storage::url($application->jw202_document_path) }}" target="_blank" class="flex items-center justify-between p-3 rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-800 dark:text-blue-300 text-xs font-semibold hover:bg-blue-100 transition">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                                Download JW202 Visa Form
                            </span>
                            <span>&darr;</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Applicant Summary Box -->
                <div class="bg-white dark:bg-darklight rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-gray-800 pb-2">
                        Applicant Profile
                    </h3>
                    <div class="space-y-2.5 text-xs text-slate-600 dark:text-slate-400">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Name:</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $application->full_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Target Level:</span>
                            <span class="font-semibold text-slate-800 dark:text-white">{{ ucwords(str_replace('_', ' ', $application->academic_level)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Desired Major:</span>
                            <span class="font-semibold text-slate-800 dark:text-white">{{ $application->desired_field_of_study }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Passport:</span>
                            <span class="font-semibold text-slate-800 dark:text-white">{{ $application->passport_number ?: 'On file' }}</span>
                        </div>
                        @if($application->academic_publication_link)
                        <div class="flex justify-between items-center pt-1 border-t border-slate-100 dark:border-gray-800">
                            <span class="text-slate-400">Publication:</span>
                            <a href="{{ $application->academic_publication_link }}" target="_blank" class="text-emerald-600 dark:text-emerald-400 font-bold hover:underline">
                                View Research &rarr;
                            </a>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-slate-400">Instruction:</span>
                            <span class="font-semibold text-slate-800 dark:text-white">{{ $application->preferred_language }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Email:</span>
                            <span class="text-slate-800 dark:text-white">{{ $application->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Submitted:</span>
                            <span>{{ $application->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

