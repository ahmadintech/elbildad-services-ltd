@extends('layouts.frontend')

@section('title', 'Track Scholarship Application — Elbildad Services')

@section('content')
<main class="pt-32 pb-24 bg-slate-50 dark:bg-darkmode min-h-screen">
    <div class="max-w-xl mx-auto px-4 sm:px-6">
        <div class="bg-white dark:bg-darklight rounded-3xl p-8 sm:p-10 shadow-xl border border-slate-200 dark:border-gray-800 text-center">
            <div class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white mb-2">Track Your Scholarship Journey</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 mb-8">
                Enter your <strong>Application Number</strong> (e.g. <code>SCH-2026-XXXX</code>) or registered <strong>Email Address</strong> to view your live progress.
            </p>

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 text-xs sm:text-sm font-medium border border-red-200 text-left">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('scholarship.track') }}" method="GET" class="space-y-4">
                <div>
                    <input type="text" name="q" required class="w-full px-4 py-3.5 rounded-xl border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Enter Application No or Email Address" autofocus>
                </div>
                <button type="submit" class="w-full py-4 px-6 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition">
                    Find My Application &rarr;
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-gray-800 flex justify-between text-xs text-slate-500">
                <a href="{{ route('scholarship.apply') }}" class="text-blue-600 hover:underline">Start New Application</a>
                <a href="{{ route('scholarship.details') }}" class="hover:underline">View 12-Stage Breakdown</a>
            </div>
        </div>
    </div>
</main>
@endsection

