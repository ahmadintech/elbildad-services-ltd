@extends('layouts.frontend')

@section('title', 'China Scholarship Programme — Student Application Journey | Elbildad Services')

@section('content')
<main class="pt-24 pb-20 bg-slate-50 dark:bg-darkmode min-h-screen">
    <!-- Hero Section with Academic & World Network Constellation Animation -->
    <section class="relative py-20 lg:py-28 overflow-hidden text-white" style="background: radial-gradient(circle at 75% 25%, #1e1b4b 0%, #0c1222 55%, #030712 100%);">
        
        <!-- Interactive Scientific Constellation Network Canvas -->
        <canvas id="scholarshipHeroCanvas" class="absolute inset-0 w-full h-full pointer-events-none z-0"></canvas>

        <!-- World Points & Flight Trajectory SVG Overlay -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-25 z-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600" preserveAspectRatio="none">
            <defs>
                <linearGradient id="flightGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.2"/>
                    <stop offset="50%" stop-color="#fbbf24" stop-opacity="0.85"/>
                    <stop offset="100%" stop-color="#34d399" stop-opacity="0.2"/>
                </linearGradient>
                <radialGradient id="hubGlow" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.9"/>
                    <stop offset="100%" stop-color="#38bdf8" stop-opacity="0"/>
                </radialGradient>
            </defs>

            <!-- Coordinate Grid Lines -->
            <line x1="0" y1="150" x2="1200" y2="150" stroke="#38bdf8" stroke-width="0.5" stroke-dasharray="4 8" opacity="0.3"/>
            <line x1="0" y1="300" x2="1200" y2="300" stroke="#38bdf8" stroke-width="0.5" stroke-dasharray="4 8" opacity="0.3"/>
            <line x1="0" y1="450" x2="1200" y2="450" stroke="#38bdf8" stroke-width="0.5" stroke-dasharray="4 8" opacity="0.3"/>

            <!-- Flight Arcs: Nigeria to China -->
            <path d="M 460 380 Q 690 110 930 200" fill="none" stroke="url(#flightGrad)" stroke-width="2.5" stroke-dasharray="6 6">
                <animate attributeName="stroke-dashoffset" from="100" to="0" dur="4s" repeatCount="indefinite"/>
            </path>
            <path d="M 460 380 Q 670 170 890 290" fill="none" stroke="url(#flightGrad)" stroke-width="2" stroke-dasharray="4 4" opacity="0.75">
                <animate attributeName="stroke-dashoffset" from="100" to="0" dur="5s" repeatCount="indefinite"/>
            </path>

            <!-- Nigeria Node -->
            <circle cx="460" cy="380" r="16" fill="url(#hubGlow)" opacity="0.6"/>
            <circle cx="460" cy="380" r="5" fill="#38bdf8"/>
            <text x="455" y="408" fill="#93c5fd" font-size="11" font-weight="700" letter-spacing="1">NIGERIA</text>

            <!-- China Nodes -->
            <circle cx="930" cy="200" r="22" fill="url(#hubGlow)" opacity="0.7"/>
            <circle cx="930" cy="200" r="6" fill="#fbbf24"/>
            <text x="925" y="185" fill="#fde047" font-size="11" font-weight="700" letter-spacing="1">BEIJING</text>

            <circle cx="890" cy="290" r="5" fill="#34d399"/>
            <text x="905" y="295" fill="#6ee7b7" font-size="10" font-weight="600">SHANGHAI</text>
        </svg>

        <div class="container mx-auto px-4 lg:max-w-screen-xl relative z-10">
            <div class="max-w-3xl">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight mb-6">
                    <span class="text-amber-400 font-extrabold drop-shadow-[0_2px_14px_rgba(251,191,36,0.5)]">China Scholarship</span> 
                    <span class="text-white font-extrabold">Programme</span>
                </h1>
                <p class="text-lg sm:text-xl text-slate-300 mb-8 leading-relaxed">
                    A comprehensive, guided pathway to fully-funded and partial scholarship opportunities in world-class Chinese universities. We match your academic background with 3–5 top institutions and support you through every stage from registration to departure.
                </p>
                <div class="flex flex-wrap gap-4 items-center">
                    <a href="{{ route('scholarship.apply') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-xl text-base font-bold text-slate-900 bg-gradient-to-r from-emerald-400 to-teal-400 hover:from-emerald-300 hover:to-teal-300 shadow-lg shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5">
                        Apply Now
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('scholarship.track') }}" class="inline-flex items-center justify-center px-7 py-4 rounded-xl text-base font-semibold text-white bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md transition-all">
                        Track My Application
                    </a>
                    <a href="#journey" class="text-sm font-medium text-slate-300 hover:text-white underline underline-offset-4 ml-2">
                        View 12-Stage Journey &darr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Highlights / Value Props -->
    <section class="container mx-auto px-4 lg:max-w-screen-xl -mt-8 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-darklight p-5 rounded-2xl shadow-lg border border-slate-100 dark:border-gray-800 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white text-base sm:text-lg">Tailored University Matching</h3>
            </div>

            <div class="bg-white dark:bg-darklight p-5 rounded-2xl shadow-lg border border-slate-100 dark:border-gray-800 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white text-base sm:text-lg">Transparent 12-Stage Journey</h3>
            </div>

            <div class="bg-white dark:bg-darklight p-5 rounded-2xl shadow-lg border border-slate-100 dark:border-gray-800 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 dark:text-white text-base sm:text-lg">Milestone-Based Payments</h3>
            </div>
        </div>
    </section>

    <!-- Basic Requirements Section -->
    <section class="py-16">
        <div class="container mx-auto px-4 lg:max-w-screen-xl">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Required Documents &amp; Eligibility</h2>
            </div>

            <!-- 9 Documents Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- 1 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">01</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Mandatory</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">International Passport</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Clear scanned copy of your valid international passport data page with at least 1 year validity (compulsory for application).</p>
                </div>

                <!-- 2 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">02</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Mandatory</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Academic Certificates</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">WAEC / NECO / High School certificate for <strong class="font-bold text-slate-900 dark:text-white">undergraduates</strong>, or Bachelor's Degree certificate for <strong class="font-bold text-slate-900 dark:text-white">postgraduates</strong>.</p>
                </div>

                <!-- 3 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">03</span>
                        <button type="button" onclick="openDetailsTranscriptSampleModal()" title="View Sample Academic Transcript" class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-300 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Sample
                        </button>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Academic Transcripts</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Official statement of results or semester transcripts showing academic performance and course breakdown.</p>
                </div>

                <!-- 4 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">04</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Mandatory</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Updated CV / Resume</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Chronological summary of your education, awards, projects, leadership, internships, and work experience.</p>
                </div>

                <!-- 5 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">05</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Mandatory</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Study Plan / Statement</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Written statement explaining your reasons for choosing China, desired major, and future professional goals.</p>
                </div>

                <!-- 6 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">06</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Mandatory</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Passport Photograph</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Recent white-background passport-sized photograph showing clear facial features without headwear.</p>
                </div>

                <!-- 7 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">07</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">Programme Specific</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Recommendation Letters</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Two signed letters of recommendation from professors or associate professors (required for Master's/PhD).</p>
                </div>

                <!-- 8 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">08</span>
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">When Requested</span>
                        </div>
                        <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Physical Examination</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Foreigner Physical Examination Form completed by a recognized hospital (can be completed after screening).</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-gray-800/80">
                        <a href="{{ route('scholarship.download-physical-exam') }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download Medical Form (PDF) &darr;
                        </a>
                    </div>
                </div>

                <!-- 9 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">09</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">Required Clearance</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Police Character Certificate</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Official Police Character Clearance / Non-Criminal Record Certificate required for Chinese university admission and visa processing.</p>
                </div>

                <!-- 10 -->
                <div class="p-6 rounded-2xl bg-white dark:bg-darklight border border-slate-200/80 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 flex items-center justify-center font-bold text-sm">10</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">Recommended</span>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">Introduction Video (Link)</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">A short 1–2 minute video introducing yourself in English (YouTube or Google Drive link). Highly boosts university scholarship selection chances.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 12-Stage Application Journey -->
    <section id="journey" class="py-20 bg-white dark:bg-darklight border-y border-slate-200/80 dark:border-gray-800">
        <div class="container mx-auto px-4 lg:max-w-screen-xl">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold tracking-widest uppercase text-blue-600 dark:text-blue-400 mb-2 block">Student Application Journey</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mb-4">Your Guided Admission &amp; Visa Pathway</h2>
                <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg">
                    Every application follows a transparent, structured pathway from initial submission to university admission and visa departure.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($stages as $num => $stage)
                <div class="relative p-6 rounded-2xl border transition-all hover:shadow-lg
                    @if(in_array($num, [2, 4, 10]))
                        border-indigo-300 dark:border-indigo-700 bg-gradient-to-br from-indigo-50/60 to-white dark:from-indigo-950/20 dark:to-gray-900
                    @else
                        border-slate-200 dark:border-gray-800 bg-slate-50/50 dark:bg-gray-900/40
                    @endif
                ">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono">
                            {{ sprintf('%02d', $num) }}
                        </span>
                        @if(isset($stage['amount_ngn']))
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                            Fee: ₦{{ number_format($stage['amount_ngn']) }}
                        </span>
                        @elseif(isset($stage['amount_usd']))
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                            Fee: ${{ $stage['amount_usd'] }} (~₦{{ number_format($stage['amount_usd'] * $exchangeRate) }})
                        </span>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-2">{{ $stage['title'] }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $stage['description'] }}</p>
                </div>
                @endforeach
            </div>

            <!-- Start Application Now Button -->
            <div class="mt-14 text-center">
                <a href="{{ route('scholarship.apply') }}" class="inline-flex items-center justify-center px-10 py-4 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-xl shadow-blue-500/20 transition-all transform hover:-translate-y-0.5 text-base">
                    Start Application Now &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 bg-slate-50 dark:bg-darkmode">
        <div class="container mx-auto px-4 lg:max-w-screen-xl">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mb-3">Frequently Asked Questions</h2>
                <p class="text-slate-600 dark:text-slate-400 text-sm sm:text-base">Everything you need to know about studying in China with a scholarship.</p>
            </div>

            <div class="max-w-3xl mx-auto space-y-4">
                <details class="bg-white dark:bg-darklight p-6 rounded-2xl border border-slate-200 dark:border-gray-800 cursor-pointer">
                    <summary class="font-bold text-slate-900 dark:text-white text-base">Can I study in English in China?</summary>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Yes! Many top Chinese universities offer undergraduate, master's, and doctorate degrees completely taught in English, including Medicine (MBBS), Computer Science, Civil Engineering, and International Business.</p>
                </details>

                <details class="bg-white dark:bg-darklight p-6 rounded-2xl border border-slate-200 dark:border-gray-800 cursor-pointer">
                    <summary class="font-bold text-slate-900 dark:text-white text-base">What types of scholarships are available?</summary>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Scholarships range from Full Scholarships (CSC / Chinese Government Scholarship covering 100% tuition, free accommodation, health insurance, and monthly living stipends) to Provincial Government Scholarships and University Presidential Scholarships.</p>
                </details>

                <details class="bg-white dark:bg-darklight p-6 rounded-2xl border border-slate-200 dark:border-gray-800 cursor-pointer">
                    <summary class="font-bold text-slate-900 dark:text-white text-base">What is the JW202 form?</summary>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">The JW202 is the official Visa Application for Study in China document issued by the Chinese Ministry of Education. It is the primary document required to apply for your X1/X2 student visa at the Chinese Embassy.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Bar -->
    <section class="py-12 bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-center">
        <div class="container mx-auto px-4">
            <h3 class="text-2xl sm:text-3xl font-extrabold mb-3">Ready to Start Your Journey to China?</h3>
            <p class="text-blue-100 max-w-xl mx-auto mb-6 text-sm sm:text-base">Complete your online registration now and let our dedicated scholarship team guide you every step of the way.</p>
            <a href="{{ route('scholarship.apply') }}" class="inline-flex items-center px-8 py-4 rounded-xl font-bold text-slate-900 bg-white hover:bg-slate-100 shadow-xl transition transform hover:-translate-y-0.5">
                Begin Application Online &rarr;
            </a>
        </div>
    </section>
</main>

<!-- Sample Academic Transcript Modal -->
<div id="detailsTranscriptSampleModal" class="hidden fixed inset-0 z-[99999] items-center justify-center p-4 bg-black/70 backdrop-blur-sm" onclick="if (event.target === this) closeDetailsTranscriptSampleModal()">
    <div class="relative w-full max-w-2xl bg-white dark:bg-darklight rounded-3xl shadow-2xl border border-slate-200 dark:border-gray-700 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-gray-800">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Sample Academic Transcript</h3>
                <p class="text-xs text-slate-500">Reference guide showing an example official academic transcript layout</p>
            </div>
            <button type="button" onclick="closeDetailsTranscriptSampleModal()" class="w-9 h-9 rounded-full bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 flex items-center justify-center font-bold transition" aria-label="Close modal">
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
            <button type="button" onclick="closeDetailsTranscriptSampleModal()" class="px-4 py-2 rounded-xl bg-slate-900 text-white dark:bg-slate-700 font-bold hover:bg-slate-800 transition">
                Close
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openDetailsTranscriptSampleModal() {
        const modal = document.getElementById('detailsTranscriptSampleModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }
    function closeDetailsTranscriptSampleModal() {
        const modal = document.getElementById('detailsTranscriptSampleModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDetailsTranscriptSampleModal();
    });
</script>
<script>
    (function() {
        const canvas = document.getElementById('scholarshipHeroCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let width, height;
        let particles = [];
        const particleCount = 45;
        const maxDist = 110;

        function resize() {
            const rect = canvas.getBoundingClientRect();
            width = canvas.width = rect.width;
            height = canvas.height = rect.height;
        }
        window.addEventListener('resize', resize);
        resize();

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 0.45;
                this.vy = (Math.random() - 0.5) * 0.45;
                this.radius = Math.random() * 1.8 + 1;
                this.color = Math.random() > 0.3 ? '#38bdf8' : (Math.random() > 0.5 ? '#fbbf24' : '#34d399');
                this.pulse = Math.random() * Math.PI * 2;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                this.pulse += 0.03;
                if (this.x < 0) this.x = width;
                if (this.x > width) this.x = 0;
                if (this.y < 0) this.y = height;
                if (this.y > height) this.y = 0;
            }
            draw() {
                const currentRadius = this.radius + Math.sin(this.pulse) * 0.5;
                ctx.beginPath();
                ctx.arc(this.x, this.y, Math.max(0.8, currentRadius), 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                ctx.shadowBlur = 8;
                ctx.shadowColor = this.color;
                ctx.fill();
                ctx.shadowBlur = 0;
            }
        }

        // Global University Hub Points
        const hubs = [
            { xRatio: 0.38, yRatio: 0.65, label: 'Lagos/Abuja', color: '#38bdf8' },
            { xRatio: 0.78, yRatio: 0.35, label: 'Beijing', color: '#fbbf24' },
            { xRatio: 0.74, yRatio: 0.48, label: 'Shanghai', color: '#34d399' },
            { xRatio: 0.68, yRatio: 0.42, label: 'Wuhan', color: '#a78bfa' }
        ];

        let pulseStep = 0;

        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            pulseStep += 0.02;

            // Draw Constellation Lines
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < maxDist) {
                        const alpha = (1 - dist / maxDist) * 0.22;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(56, 189, 248, ${alpha})`;
                        ctx.lineWidth = 0.8;
                        ctx.stroke();
                    }
                }
            }

            // Draw and Update Particles
            particles.forEach(p => {
                p.update();
                p.draw();
            });

            // Draw Scientific Hub Radar Pulses
            hubs.forEach((hub, idx) => {
                const hx = hub.xRatio * width;
                const hy = hub.yRatio * height;
                const r = ((pulseStep * 20 + idx * 15) % 45);
                const alpha = Math.max(0, 1 - r / 45) * 0.4;

                ctx.beginPath();
                ctx.arc(hx, hy, r, 0, Math.PI * 2);
                ctx.strokeStyle = hub.color;
                ctx.lineWidth = 1;
                ctx.globalAlpha = alpha;
                ctx.stroke();
                ctx.globalAlpha = 1.0;

                ctx.beginPath();
                ctx.arc(hx, hy, 4, 0, Math.PI * 2);
                ctx.fillStyle = hub.color;
                ctx.shadowBlur = 12;
                ctx.shadowColor = hub.color;
                ctx.fill();
                ctx.shadowBlur = 0;
            });

            requestAnimationFrame(animate);
        }

        animate();
    })();
</script>
@endsection

