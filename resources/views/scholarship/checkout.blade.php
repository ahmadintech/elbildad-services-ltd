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

    /* Fix Zainpay InlineJS modal z-index, mobile layout, and close/cancel button */
    #zainpay-modal.zainpay-modal-wrapper {
        z-index: 99990 !important;
        padding: 16px 12px 32px !important;
        background-color: rgba(15, 23, 42, 0.65) !important;
        backdrop-filter: blur(2px) !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
    #zainpay-modal .zainpay-modal-content {
        position: relative !important;
        width: 100% !important;
        max-width: 440px !important;
        margin: 12px auto 14px !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35) !important;
    }
    #zainpay-modal .zainpay-custom-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        background: #0f172a;
        color: #ffffff;
    }
    #zainpay-modal .zainpay-custom-topbar-title {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #f8fafc;
        letter-spacing: 0.01em;
    }
    #zainpay-modal .zainpay-custom-close-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 12px;
        min-height: 34px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    #zainpay-modal .zainpay-custom-close-btn:hover,
    #zainpay-modal .zainpay-custom-close-btn:active {
        background: #dc2626;
        border-color: #dc2626;
    }
    #zainpay-modal .zainpay-modal-header {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        padding: 12px 14px !important;
        gap: 10px !important;
        border-top-left-radius: 0 !important;
        border-top-right-radius: 0 !important;
    }
    #zainpay-modal .modal-header__user-info {
        order: 0 !important;
        width: auto !important;
        text-align: right !important;
        white-space: normal !important;
        word-break: break-word !important;
        font-size: 13px !important;
    }
    #zainpay-modal .zainpay-close {
        position: static !important;
        right: auto !important;
        top: auto !important;
        width: 30px !important;
        height: 30px !important;
        float: none !important;
        margin: 0 0 4px auto !important;
        cursor: pointer !important;
        object-fit: contain !important;
    }
    #zainpay-modal.zainpay-has-close-bar .zainpay-close {
        display: none !important;
    }
    #zainpay-modal > p {
        color: #e2e8f0 !important;
    }
    #zainpay-modal > p a {
        color: #93c5fd !important;
    }
</style>
@endsection

@section('content')
<main class="py-8 sm:py-12 bg-slate-50 dark:bg-darkmode min-h-screen pt-24 sm:pt-32 pb-16 sm:pb-24">
    <div class="max-w-3xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-darklight rounded-2xl sm:rounded-3xl shadow-xl overflow-hidden border border-slate-100 dark:border-gray-800">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-slate-900 px-4 py-7 sm:px-8 sm:py-10 text-center text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 opacity-10">
                    <svg width="150" height="150" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                </div>
                
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-blue-100 mb-3 backdrop-blur-md">
                    China Scholarship Programme Checkout
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-2">{{ $milestoneTitle }}</h1>
                <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base">{{ $milestoneDesc }}</p>
            </div>

            <div class="p-4 sm:p-10">
                <!-- Summary Card -->
                <div class="mb-6 sm:mb-8 bg-slate-50 dark:bg-gray-800/40 rounded-2xl p-4 sm:p-6 border border-slate-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-200 dark:border-gray-700 pb-2">
                        Application Summary
                    </h3>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-slate-500 shrink-0">Applicant:</span>
                            <span class="font-bold text-slate-800 dark:text-white text-right truncate">{{ $application->full_name }}</span>
                        </div>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-slate-500 shrink-0">Application No:</span>
                            <span class="font-mono font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 rounded">{{ $application->application_no }}</span>
                        </div>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-slate-500 shrink-0">Target Major:</span>
                            <span class="font-medium text-slate-800 dark:text-white text-right">{{ $application->desired_field_of_study }}</span>
                        </div>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-slate-500 shrink-0">Payment Reference:</span>
                            <span id="payment-ref-display" class="font-mono text-xs text-slate-600 dark:text-slate-400 truncate">{{ $transaction->reference }}</span>
                        </div>

                        <div class="border-t border-slate-200 dark:border-gray-700 pt-4 mt-2 flex justify-between items-center">
                            <div>
                                <span class="text-base font-bold text-slate-800 dark:text-white block">Amount Due</span>
                                @if(!empty($isNgnFixed))
                                    <span class="text-xs text-slate-500">Fixed Initial Application Fee</span>
                                @else
                                    <span class="text-xs text-slate-500">Fixed at ${{ number_format($amountUsd, 2) }} USD</span>
                                @endif
                            </div>
                            <div class="text-right">
                                <span class="text-2xl sm:text-3xl font-black text-blue-600 dark:text-blue-400">
                                    &#8358;{{ number_format($transaction->amount, 2) }}
                                </span>
                                @if(empty($isNgnFixed) && $amountUsd)
                                    <span class="text-xs text-slate-400 block">(${{ number_format($amountUsd, 2) }} USD)</span>
                                @endif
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

                <!-- Payment Section (Card & Bank Transfer via Zainpay InlineJS) -->
                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-800/60 dark:to-gray-800/30 border border-blue-100 dark:border-gray-700 rounded-2xl p-4 sm:p-8 text-center">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/20">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800 dark:text-white mb-2">Pay Securely Online</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm max-w-md mx-auto mb-5 sm:mb-6">
                            Complete payment securely via <strong>Card (Mastercard, Visa, Verve)</strong> or <strong>Instant Bank Transfer</strong> inside our checkout modal.
                        </p>

                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                            <button type="button" id="payWithCardBtn" onclick="triggerZainpayCardPayment()" class="w-full sm:w-auto inline-flex items-center justify-center px-5 sm:px-10 py-3.5 sm:py-4 rounded-xl font-extrabold text-sm sm:text-base whitespace-nowrap text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-xl shadow-blue-500/30 transition transform hover:-translate-y-0.5 disabled:opacity-60 disabled:cursor-not-allowed">
                                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span id="payBtnText">Pay &#8358;{{ number_format($transaction->amount, 2) }} Now</span>
                            </button>

                            <button type="button" onclick="verifyCurrentPayment()" class="w-full sm:w-auto inline-flex items-center justify-center px-4 sm:px-6 py-3.5 sm:py-4 rounded-xl font-bold text-xs sm:text-sm whitespace-nowrap text-blue-700 dark:text-blue-300 bg-white dark:bg-gray-900 border border-blue-200 dark:border-blue-800 hover:bg-blue-50 dark:hover:bg-gray-800 transition">
                                Verify Payment
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Auto-Verify Status Panel -->
                <div id="auto-verify-panel" class="mt-6 bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-900 rounded-2xl p-3 sm:p-4 text-center">
                    <div class="flex items-center justify-center space-x-2 text-blue-600 dark:text-blue-400">
                        <svg id="spinner-icon" class="animate-spin h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="auto-verify-text" class="text-xs sm:text-sm font-semibold">Auto-verifying payment…</span>
                    </div>
                </div>

                <!-- WhatsApp Contact for More Info -->
                <div class="mt-5 rounded-2xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50/70 dark:bg-emerald-950/20 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">Need More Info or Having Payment Issues?</h4>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                            Chat directly with our scholarship support team on WhatsApp (<span class="font-semibold">+8613113897115</span>) for immediate assistance.
                        </p>
                    </div>
                    <a
                        href="https://wa.me/8613113897115?text={{ urlencode("Hello Elbildad Services, I need more information regarding my China Scholarship Application ({$application->application_no}) - {$milestoneTitle}.") }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-bold text-xs sm:text-sm whitespace-nowrap text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-600/20 transition shrink-0"
                    >
                        <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .16 5.33.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.88 11.88 0 005.73 1.46h.01c6.57 0 11.9-5.33 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.79h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.76.98 1-3.66-.24-.38a9.85 9.85 0 01-1.51-5.24c0-5.45 4.44-9.89 9.91-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.89 7c0 5.45-4.44 9.88-9.87 9.88zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                        Contact Us on WhatsApp
                    </a>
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

<!-- Payment Cancelled / Notice Modal -->
<div id="paymentNoticeModal" class="hidden fixed inset-0 z-[99999] items-center justify-center p-4 bg-black/60 backdrop-blur-sm" onclick="if (event.target === this) closePaymentNoticeModal()">
    <div class="relative w-full max-w-md bg-white dark:bg-darklight rounded-3xl shadow-2xl border border-slate-200 dark:border-gray-700 overflow-hidden p-6 sm:p-8 text-center">
        <button type="button" onclick="closePaymentNoticeModal()" class="absolute right-4 top-4 w-9 h-9 rounded-full bg-slate-100 dark:bg-gray-800 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold transition" aria-label="Close modal">
            ✕
        </button>

        <div id="noticeModalIcon" class="mx-auto mb-4 w-16 h-16 rounded-full bg-amber-100 text-amber-600 dark:bg-amber-900/40 dark:text-amber-400 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>

        <h3 id="noticeModalTitle" class="text-xl font-extrabold text-slate-900 dark:text-white mb-2">Payment Cancelled</h3>
        <p id="noticeModalMessage" class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
            You closed the payment window before completing your payment. No charges were made.
        </p>

        <div class="flex flex-col gap-2.5">
            <button type="button" onclick="closePaymentNoticeModal(); triggerZainpayCardPayment();" class="w-full py-3 px-5 rounded-xl font-bold text-sm text-white bg-blue-600 hover:bg-blue-700 transition">
                Try Payment Again
            </button>
            <button type="button" onclick="verifyCurrentPayment()" class="w-full py-2.5 px-5 rounded-xl font-bold text-xs sm:text-sm text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/40 hover:bg-blue-100 transition">
                Already Completed Payment? Verify Now
            </button>
            <a
                href="https://wa.me/8613113897115?text={{ urlencode("Hello Elbildad Services, I need help completing payment for my China Scholarship Application ({$application->application_no}).") }}"
                target="_blank"
                rel="noopener"
                class="w-full py-2.5 px-5 rounded-xl font-bold text-xs sm:text-sm text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/40 hover:bg-emerald-100 transition"
            >
                Chat with Support on WhatsApp
            </a>
            <button type="button" onclick="closePaymentNoticeModal()" class="w-full py-2 text-xs font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400">
                Close
            </button>
        </div>
    </div>
</div>

<script>
    let currentTxnRef = @json($transaction->reference);
    const verifyUrl = @json(route('scholarship.verify-card', $application->tracking_token));
    const paymentSessionUrl = @json(route('scholarship.payment-session', $application->tracking_token));
    const defaultPayBtnLabel = "Pay \u20A6{{ number_format($transaction->amount, 2) }} Now";
    let activeCancelFallback = null;

    function restoreBodyScroll() {
        document.body.style.overflow = '';
    }

    function safeCloseZainpayModal(fallbackCancelled) {
        const modalEl = document.getElementById('zainpay-modal');
        const hostEl = (modalEl && modalEl.parentElement && modalEl.parentElement !== document.body)
            ? modalEl.parentElement
            : null;

        try {
            if (typeof window.closeZainpayModal === 'function') {
                window.closeZainpayModal();
            }
        } catch (e) {
            console.warn('Zainpay closeZainpayModal error:', e);
        }

        const leftoverModal = document.getElementById('zainpay-modal');
        if (leftoverModal && leftoverModal.parentNode) {
            leftoverModal.parentNode.removeChild(leftoverModal);
        }

        document.querySelectorAll('style[data-zainpay-modal]').forEach(function (styleEl) {
            if (styleEl.parentNode) styleEl.parentNode.removeChild(styleEl);
        });

        if (hostEl && hostEl.dataset.zainpayHost === 'true' && hostEl.parentNode) {
            hostEl.parentNode.removeChild(hostEl);
        }

        restoreBodyScroll();

        const cb = typeof fallbackCancelled === 'function' ? fallbackCancelled : activeCancelFallback;
        setTimeout(function () {
            if (typeof cb === 'function') cb();
        }, 60);
    }

    function enhanceZainpayModal(fallbackCancelled) {
        const modalEl = document.getElementById('zainpay-modal');
        const contentEl = modalEl ? modalEl.querySelector('.zainpay-modal-content') : null;
        if (!modalEl || !contentEl) return;

        if (modalEl.parentElement && modalEl.parentElement !== document.body) {
            modalEl.parentElement.dataset.zainpayHost = 'true';
        }

        activeCancelFallback = fallbackCancelled;
        document.body.style.overflow = 'hidden';

        if (!contentEl.querySelector('.zainpay-custom-topbar')) {
            const topBar = document.createElement('div');
            topBar.className = 'zainpay-custom-topbar';
            topBar.innerHTML =
                '<span class="zainpay-custom-topbar-title">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>' +
                    'Zainpay Secure Checkout' +
                '</span>' +
                '<button type="button" class="zainpay-custom-close-btn" aria-label="Cancel and close payment modal">Cancel <span aria-hidden="true">&times;</span></button>';

            const closeBtn = topBar.querySelector('.zainpay-custom-close-btn');
            if (closeBtn) {
                closeBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    safeCloseZainpayModal(fallbackCancelled);
                });
            }

            contentEl.insertBefore(topBar, contentEl.firstChild);
        }

        modalEl.classList.add('zainpay-has-close-bar');

        if (!modalEl.dataset.backdropBound) {
            modalEl.dataset.backdropBound = 'true';
            modalEl.addEventListener('click', function (e) {
                if (e.target === modalEl) {
                    safeCloseZainpayModal(fallbackCancelled);
                }
            });
        }

        modalEl.querySelectorAll('.zainpay-close').forEach(function (nativeClose) {
            if (!nativeClose.dataset.safeBound) {
                nativeClose.dataset.safeBound = 'true';
                nativeClose.removeAttribute('onclick');
                nativeClose.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    safeCloseZainpayModal(fallbackCancelled);
                });
            }
        });
    }

    function showPaymentNoticeModal(type, title, message) {
        const modal = document.getElementById('paymentNoticeModal');
        const iconEl = document.getElementById('noticeModalIcon');
        const titleEl = document.getElementById('noticeModalTitle');
        const msgEl = document.getElementById('noticeModalMessage');

        if (titleEl) titleEl.textContent = title;
        if (msgEl) msgEl.textContent = message;

        if (iconEl) {
            if (type === 'error') {
                iconEl.className = 'mx-auto mb-4 w-16 h-16 rounded-full bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400 flex items-center justify-center';
                iconEl.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            } else {
                iconEl.className = 'mx-auto mb-4 w-16 h-16 rounded-full bg-amber-100 text-amber-600 dark:bg-amber-900/40 dark:text-amber-400 flex items-center justify-center';
                iconEl.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
            }
        }

        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closePaymentNoticeModal() {
        const modal = document.getElementById('paymentNoticeModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (document.getElementById('zainpay-modal')) {
                safeCloseZainpayModal(activeCancelFallback);
            } else {
                closePaymentNoticeModal();
            }
        }
    });

    function verifyCurrentPayment() {
        window.location.href = verifyUrl + "?reference=" + encodeURIComponent(currentTxnRef);
    }

    // Trigger Zainpay InlineJS Card / Bank Transfer Modal with a fresh unique txnRef every attempt
    async function triggerZainpayCardPayment() {
        const publicKey = @json($inlineKey);
        const defaultZainboxCode = @json($zainboxCode);
        const mode = @json($zainpayMode ?? 'live');
        const payBtn = document.getElementById('payWithCardBtn');
        const payBtnText = document.getElementById('payBtnText');

        if (!publicKey || !defaultZainboxCode) {
            showPaymentNoticeModal('error', 'Gateway Configuration Error', 'Payment gateway is not configured yet (missing Zainpay public key or Zainbox code). Please contact support.');
            return;
        }

        if (typeof zainpayInitPayment !== 'function') {
            console.error("Zainpay InlineJS SDK (zainpayInitPayment) not loaded yet.");
            showPaymentNoticeModal('error', 'Payment Gateway Unavailable', 'The payment script did not finish loading or was blocked by your browser. Please refresh the page and try again.');
            return;
        }

        if (payBtn) payBtn.disabled = true;
        if (payBtnText) payBtnText.textContent = 'Preparing secure session...';

        let sessionData = null;
        try {
            const res = await fetch(paymentSessionUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({})
            });
            sessionData = await res.json();
            if (!res.ok || !sessionData.success) {
                throw new Error(sessionData.message || 'Could not initialize a fresh payment session.');
            }
        } catch (err) {
            console.error("Failed to create payment session:", err);
            if (payBtn) payBtn.disabled = false;
            if (payBtnText) payBtnText.textContent = defaultPayBtnLabel;
            showPaymentNoticeModal('error', 'Session Error', err.message || 'Could not start a new payment session. Please refresh the page and try again.');
            return;
        }

        currentTxnRef = sessionData.txnRef;
        const refDisplay = document.getElementById('payment-ref-display');
        if (refDisplay) refDisplay.textContent = currentTxnRef;

        if (payBtn) payBtn.disabled = false;
        if (payBtnText) payBtnText.textContent = defaultPayBtnLabel;

        const paymentConfig = {
            amount: sessionData.amount,
            txnRef: currentTxnRef,
            mobileNumber: @json($application->phone),
            zainboxCode: sessionData.zainboxCode || defaultZainboxCode,
            emailAddress: @json($application->email),
            callBackUrl: sessionData.callBackUrl || verifyUrl,
            allowRecurringPayment: false,
            paymentChannels: ["card", "bank_transfer"],
            currencyCode: "NGN",
            logoUrl: @json(url('/images/logo/elbildad-logo.png'))
        };

        let handled = false;
        const onFallbackCancelled = function() {
            if (handled) return;
            handled = true;
            restoreBodyScroll();
            activeCancelFallback = null;
            showPaymentNoticeModal('cancelled', 'Payment Cancelled', 'You closed the payment window before completing your payment. No charges were made.');
        };

        function handleZainpayCallback(response) {
            if (handled) return;
            console.log("Zainpay payment response:", response);
            const status = String(response?.status || response?.data?.status || '').toLowerCase();
            if (status === 'success' || status === 'successful' || status === 'completed' || response?.code === '00') {
                handled = true;
                restoreBodyScroll();
                activeCancelFallback = null;
                const ref = response.txnRef || response.txRef || response.reference || currentTxnRef;
                window.location.href = verifyUrl + "?reference=" + encodeURIComponent(ref);
            } else if (status === 'cancelled' || status === 'canceled') {
                handled = true;
                restoreBodyScroll();
                activeCancelFallback = null;
                showPaymentNoticeModal('cancelled', 'Payment Cancelled', 'You cancelled the payment before completion. No charges were made.');
            } else if (status === 'failed') {
                handled = true;
                restoreBodyScroll();
                activeCancelFallback = null;
                showPaymentNoticeModal('error', 'Payment Failed', response?.description || response?.message || 'Your payment could not be completed. Please try again or use another method.');
            }
        }

        try {
            const promise = zainpayInitPayment(paymentConfig, handleZainpayCallback, publicKey, mode);
            enhanceZainpayModal(onFallbackCancelled);
            requestAnimationFrame(function () {
                enhanceZainpayModal(onFallbackCancelled);
            });
            if (promise && typeof promise.then === 'function') {
                promise.then(handleZainpayCallback).catch(function(err) {
                    console.warn("Zainpay payment modal closed or rejected:", err);
                    if (handled) return;
                    const desc = String(err?.description || err?.message || '');
                    if (desc.includes('A new payment was started')) return;
                    handled = true;
                    restoreBodyScroll();
                    activeCancelFallback = null;
                    const errStatus = String(err?.status || '').toLowerCase();
                    if (errStatus === 'cancelled' || errStatus === 'canceled' || desc.toLowerCase().includes('closed')) {
                        showPaymentNoticeModal('cancelled', 'Payment Cancelled', 'You closed the payment window before completing your payment. No charges were made.');
                    } else {
                        showPaymentNoticeModal('error', 'Payment Interrupted', desc || 'The payment could not be completed. Please try again.');
                    }
                });
            }
        } catch (e) {
            console.error("Error opening Zainpay popup:", e);
            restoreBodyScroll();
            activeCancelFallback = null;
            showPaymentNoticeModal('error', 'Payment Error', 'Could not open payment window: ' + e.message);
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

