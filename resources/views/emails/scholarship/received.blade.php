@component('mail::message')
# Application Received: China Scholarship Programme

Dear **{{ $application->full_name }}**,

Thank you for applying for the **China Scholarship Programme** through **Elbildad Services Ltd**. We have received your application and academic credentials.

---

### **Application Summary**

| | |
|---|---|
| **Application No** | `{{ $application->application_no }}` |
| **Tracking Token** | `{{ $application->tracking_token }}` |
| **Target Level** | {{ ucwords(str_replace('_', ' ', $application->academic_level)) }} |
| **Desired Field** | {{ $application->desired_field_of_study }} |
| **Current Stage** | Stage 01: Online Registration |

---

### **Next Step: Initial Application Payment (₦100,000)**
To initiate document screening and formal evaluation, please complete the non-refundable initial application & processing fee of **₦{{ number_format($application->initial_fee_amount >= 1000 ? $application->initial_fee_amount : config('services.scholarship.initial_fee_ngn', 100000), 2) }}**.

@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/checkout'), 'color' => 'blue'])
Complete Initial Payment
@endcomponent

You can also view your 12-stage application journey and progress at any time:

@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/status'), 'color' => 'green'])
Track Application Status
@endcomponent

If you have any questions, our dedicated scholarship team is here to assist you.

Warm regards,  
**Scholarship Division**  
**Elbildad Services Ltd**
@endcomponent

