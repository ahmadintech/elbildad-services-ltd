@extends('layouts.frontend')

@section('title', 'Scholarship Payment Checkout — Elbildad Services')

@section('head')
<script src="https://js.zainpay.ng/v1/zainpay-inline.js"></script>
<style>
    .tab-btn.active {
        background-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37,99,235,0.25);
    }
    .tab-btn:not(.active) {
        background-color: #f1f5f9;
        color: #64748b;
    }
</style>
@endsection

@section('content')
<main class="py-12 bg-slate-50 dark:bg-darkmode min-h-screen pt-32 pb-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-darklight rounded-3xl shadow-xl overflow-hidden border border-slate-100 dark:border-gray-800">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-slate-900 px-8 py-10 text-center text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 opacity-10">
                    <svg width="150" height="150" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                </div>
                
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-blue-100 mb-3 backdrop-blur-md">
                    China Scholarship Programme Checkout
                </span>
                <h1 class="text-3xl font-extrabold tracking-tight mb-2">{{ $milestoneTitle }}</h1>
                <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base">{{ $milestoneDesc }}</p>
            </div>

            <div class="p-8 sm:p-12">
                <!-- Summary Card -->
                <div class="mb-8 bg-slate-50 dark:bg-gray-800/40 rounded-2xl p-6 border border-slate-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-200 dark:border-gray-700 pb-2">
                        Application Summary
                    </h3>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Applicant:</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $application->full_name }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Application No:</span>
                            <span class="font-mono font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 rounded">{{ $application->application_no }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Target Major:</span>
                            <span class="font-medium text-slate-800 dark:text-white">{{ $application->desired_field_of_study }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Payment Reference:</span>
                            <span class="font-mono text-xs text-slate-600 dark:text-slate-400">{{ $transaction->reference }}</span>
                        </div>

                        <div class="border-t border-slate-200 dark:border-gray-700 pt-4 mt-2 flex justify-between items-center">
                            <div>
                                <span class="text-base font-bold text-slate-800 dark:text-white block">Amount Due</span>
                                <span class="text-xs text-slate-500">Fixed at ${{ number_format($amountUsd, 2) }} USD</span>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl sm:text-3xl font-black text-blue-600 dark:text-blue-400">
                                    &#8358;{{ number_format($transaction->amount, 2) }}
                                </span>
                                <span class="text-xs text-slate-400 block">(${{ number_format($amountUsd, 2) }} USD)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Session Notifications -->
                @if(session('info'))
                    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 rounded-xl mb-6 text-sm">
                        <p class="font-bold">Notice</p>
                        <p>{{ session('info') }}</p>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 text-sm">
                        <p class="font-bold">Error</p>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif
                
                @if(session('success'))
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl mb-6 text-sm">
                        <p class="font-bold">Success</p>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Payment Method Toggle -->
                <div class="flex rounded-xl bg-slate-100 dark:bg-gray-800 p-1 mb-8">
                    <button type="button" id="tabCardBtn" onclick="switchTab('card')" class="tab-btn active flex-1 py-3 px-4 rounded-lg font-bold text-sm flex items-center justify-center gap-2 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        Pay with Card (Instant)
                    </button>
                    <button type="button" id="tabBankBtn" onclick="switchTab('bank')" class="tab-btn flex-1 py-3 px-4 rounded-lg font-bold text-sm flex items-center justify-center gap-2 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                        Pay with Bank Transfer
                    </button>
                </div>

                <!-- 1. Card Payment Tab (Zainpay Inline Card Modal) -->
                <div id="tabCardContent" class="space-y-6">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-800/60 dark:to-gray-800/30 border border-blue-100 dark:border-gray-700 rounded-2xl p-6 sm:p-8 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">Pay Securely with Card</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm max-w-md mx-auto mb-6">
                            Instant online debit or credit card checkout. Supported cards include <strong>Mastercard, Visa, and Verve</strong> issued by any bank.
                        </p>

                        <button type="button" id="payWithCardBtn" onclick="triggerZainpayCardPayment()" class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-4 rounded-xl font-extrabold text-base text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-xl shadow-blue-500/30 transition transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Pay &#8358;{{ number_format($transaction->amount, 2) }} with Card
                        </button>

                        <div class="mt-6 flex items-center justify-center gap-4 text-xs text-slate-400">
                            <span>✔ 256-Bit SSL Encrypted</span>
                            <span>•</span>
                            <span>✔ Powered by Zainpay</span>
                        </div>
                    </div>
                </div>

                <!-- 2. Bank Transfer Tab (Zainpay Dynamic Virtual Account) -->
                <div id="tabBankContent" class="space-y-6 hidden">
                    @php
                        $metadata = $transaction->metadata ?? [];
                        $accountNo = $metadata['virtual_account_number'] ?? null;
                        $bankName = $metadata['bank_name'] ?? 'Guaranty Trust Bank';
                    @endphp

                    @if($accountNo)
                    <div class="bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-gray-800/60 dark:to-gray-800/30 border border-indigo-100 dark:border-gray-700 rounded-2xl p-6 sm:p-8 text-center relative overflow-hidden">
                        <p class="text-sm text-slate-600 dark:text-slate-400 font-medium mb-1">Please transfer exactly</p>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-blue-700 dark:text-blue-400 mb-6">&#8358;{{ number_format($transaction->amount, 2) }}</h2>

                        <div class="bg-white dark:bg-darklight rounded-xl shadow-sm border border-slate-100 dark:border-gray-700 p-4 mb-4 max-w-md mx-auto">
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">Account Number</p>
                            <div class="flex items-center justify-center space-x-3">
                                <span class="text-2xl sm:text-3xl font-mono font-bold text-slate-800 dark:text-white tracking-widest select-all" id="accountNumber">{{ $accountNo }}</span>
                                <button onclick="copyAccountNo()" type="button" class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-gray-800 rounded-lg transition" title="Copy Account Number">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-darklight rounded-xl shadow-sm border border-slate-100 dark:border-gray-700 p-4 max-w-md mx-auto mb-4">
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">Bank Name</p>
                            <span class="text-lg font-semibold text-slate-700 dark:text-slate-200">{{ $bankName }}</span>
                        </div>

                        <div class="inline-flex items-center gap-2 text-amber-700 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900 py-1.5 px-3 rounded-lg text-xs font-semibold">
                            <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            This virtual account is valid for 60 minutes
                        </div>
                    </div>

                    <form action="{{ route('scholarship.verify-dva', $application->tracking_token) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex justify-center items-center py-4 px-6 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            I Have Made The Transfer
                        </button>
                    </form>
                    @else
                    <div class="p-8 text-center bg-slate-50 dark:bg-gray-800 rounded-2xl">
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">A virtual bank account is being generated. You can also pay instantly using your card above.</p>
                        <button onclick="window.location.reload()" class="px-5 py-2.5 rounded-xl bg-slate-200 text-slate-700 font-semibold text-xs hover:bg-slate-300 transition">
                            Refresh Account Generator
                        </button>
                    </div>
                    @endif
                </div>

                <!-- Auto-Verify Status Panel -->
                <div id="auto-verify-panel" class="mt-8 bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-900 rounded-2xl p-4 text-center">
                    <div class="flex items-center justify-center space-x-2 text-blue-600 dark:text-blue-400">
                        <svg id="spinner-icon" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="auto-verify-text" class="text-sm font-semibold">Checking for payment confirmation automatically…</span>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between text-xs text-slate-400 pt-4 border-t border-slate-100 dark:border-gray-800">
                    <a href="{{ route('scholarship.status', $application->tracking_token) }}" class="hover:underline">
                        View Application Status &rarr;
                    </a>
                    <span>Elbildad Services Ltd</span>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Full-screen Success Overlay -->
<div id="payment-success-overlay" class="fixed inset-0 z-[99999] flex flex-col items-center justify-center bg-white dark:bg-darkmode" style="display:none!important;">
    <div class="text-center px-6">
        <div class="mx-auto mb-6 w-24 h-24 rounded-full bg-emerald-100 text-emerald-500 flex items-center justify-center animate-bounce">
            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mb-2">Payment Confirmed!</h2>
        <p class="text-base text-slate-600 dark:text-slate-300 mb-6">&#8358;{{ number_format($transaction->amount, 2) }} received successfully.</p>
        <div class="flex items-center justify-center space-x-2 text-emerald-600 font-semibold text-sm">
            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span>Redirecting to your 12-Stage Application Journey…</span>
        </div>
    </div>
</div>

<script>
    function switchTab(tab) {
        const cardBtn = document.getElementById('tabCardBtn');
        const bankBtn = document.getElementById('tabBankBtn');
        const cardContent = document.getElementById('tabCardContent');
        const bankContent = document.getElementById('tabBankContent');

        if (tab === 'card') {
            cardBtn.classList.add('active');
            bankBtn.classList.remove('active');
            cardContent.classList.remove('hidden');
            bankContent.classList.add('hidden');
        } else {
            bankBtn.classList.add('active');
            cardBtn.classList.remove('active');
            bankContent.classList.remove('hidden');
            cardContent.classList.add('hidden');
        }
    }

    function copyAccountNo() {
        const acc = document.getElementById('accountNumber').innerText;
        navigator.clipboard.writeText(acc).then(() => {
            alert('Account number copied to clipboard!');
        });
    }

    // Trigger Zainpay Card Modal Popup
    function triggerZainpayCardPayment() {
        const paymentConfig = {
            key: "{{ $inlineKey }}",
            zainboxCode: "{{ $zainboxCode }}",
            amount: "{{ number_format($transaction->amount, 2, '.', '') }}",
            currencyCode: "NGN",
            emailAddress: "{{ $application->email }}",
            mobileNumber: "{{ $application->phone }}",
            txnRef: "{{ $transaction->reference }}",
            callBackUrl: "{{ route('webhooks.zainpay') }}",
            logoUrl: "{{ url('/images/logo/elbildad-logo.png') }}",
            onSuccess: function(response) {
                console.log("Zainpay Card payment successful:", response);
                const ref = response.txRef || response.txnRef || "{{ $transaction->reference }}";
                window.location.href = "{{ route('scholarship.verify-card', $application->tracking_token) }}?reference=" + encodeURIComponent(ref);
            },
            onClose: function() {
                console.log("Zainpay payment modal closed.");
            }
        };

        try {
            if (typeof ZainpayCheckout !== 'undefined') {
                const checkout = new ZainpayCheckout(paymentConfig);
                checkout.open();
            } else {
                console.error("ZainpayCheckout SDK not loaded yet.");
                alert("Payment gateway loading, please try again in a moment.");
            }
        } catch (e) {
            console.error("Error opening Zainpay popup:", e);
            alert("Could not open payment window: " + e.message);
        }
    }

    // Auto-poll payment status every 12 seconds
    (function pollStatus() {
        const url = "{{ route('scholarship.payment-status', $application->tracking_token) }}";
        const overlay = document.getElementById('payment-success-overlay');

        function check() {
            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    if (data.paid) {
                        overlay.style.cssText = 'display:flex!important;position:fixed;top:0;left:0;right:0;bottom:0;z-index:99999;background:white;flex-direction:column;align-items:center;justify-content:center;';
                        setTimeout(() => {
                            window.location.href = data.status_url;
                        }, 2000);
                    } else {
                        setTimeout(check, 12000);
                    }
                })
                .catch(() => setTimeout(check, 15000));
        }

        setTimeout(check, 10000);
    })();
</script>
@endsection

