@component('mail::message')
# Payment Confirmed: {{ $milestoneTitle }}

Dear **{{ $application->full_name }}**,

We have successfully confirmed your payment of **₦{{ number_format($transaction->amount, 2) }}** for the **China Scholarship Programme**.

---

### **Payment Summary**

| | |
|---|---|
| **Application No** | `{{ $application->application_no }}` |
| **Milestone** | {{ $milestoneTitle }} |
| **Payment Reference** | `{{ $transaction->reference }}` |
| **Amount Paid** | ₦{{ number_format($transaction->amount, 2) }} |
| **Status** | Successful (Verified via Zainpay) |
| **Current Stage** | Stage {{ sprintf('%02d', $application->stage) }}: {{ $application->stage_info['title'] ?? $application->status }} |

---

### **What Happens Next?**
Our scholarship evaluation team will proceed with the next phase of your journey: **{{ $application->stage_info['title'] ?? '' }}**. You will receive ongoing updates via email, and our assigned Scholar Agent will keep you informed every step of the way.

@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/status'), 'color' => 'green'])
View Live Application Journey
@endcomponent

Thank you for choosing **Elbildad Services Ltd** as your trusted educational pathway to China.

Warm regards,  
**Scholarship Division**  
**Elbildad Services Ltd**
@endcomponent

