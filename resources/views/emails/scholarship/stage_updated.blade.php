@component('mail::message')
# Application Stage Update: Stage {{ sprintf('%02d', $newStage) }}

Dear **{{ $application->full_name }}**,

Your application for the **China Scholarship Programme** (Ref: `{{ $application->application_no }}`) has advanced to the next milestone on your journey!

---

### **New Journey Stage: Stage {{ sprintf('%02d', $newStage) }}**
**{{ $application->stage_info['title'] ?? 'Journey Update' }}**

{{ $application->stage_info['description'] ?? '' }}

---

@if(!empty($application->agent_notes_to_student))
### **Personalized Guidance Note from Your Scholar Agent:**
> {!! nl2br(e($application->agent_notes_to_student)) !!}

---
@endif

### **Application Overview**

| | |
|---|---|
| **Application No** | `{{ $application->application_no }}` |
| **Programme** | {{ ucwords(str_replace('_', ' ', $application->academic_level)) }} — {{ $application->desired_field_of_study }} |
| **Current Stage** | Stage {{ sprintf('%02d', $newStage) }} of 12 |

---

@if($newStage == 2 && $application->initial_fee_status !== 'paid')
### **Action Required: Initial Application Payment ($200)**
Please complete the Stage 02 initial processing fee to initiate official academic screening:
@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/checkout'), 'color' => 'blue'])
Pay Initial Fee ($200) &rarr;
@endcomponent
@elseif($newStage == 4 && $application->commitment_deposit_status !== 'paid')
### **Action Required: Commitment Deposit ($250)**
Please complete the Stage 04 student commitment deposit before university matching submissions begin:
@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/checkout'), 'color' => 'blue'])
Pay Commitment Deposit ($250) &rarr;
@endcomponent
@elseif($newStage == 10 && $application->final_fee_status !== 'paid')
### **Action Required: Final Agency Service Fee ($850)**
Congratulations on completing the interview and assessment phase! Please complete the Stage 10 final fee:
@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/checkout'), 'color' => 'blue'])
Pay Final Service Fee ($850) &rarr;
@endcomponent
@elseif($newStage == 11 && !empty($application->admission_document_path))
### **Congratulations! Admission Notice Ready**
Your official Admission Notice from the Chinese university has been received. You can view and download it directly from your portal.
@endif

@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/status'), 'color' => 'green'])
View Live Student Portal &amp; Roadmap
@endcomponent

You can also log in to your account dashboard at any time at [{{ url('/dashboard') }}]({{ url('/dashboard') }}) using your email **{{ $application->email }}**.

Warm regards,  
**Scholarship Division**  
**Elbildad Services Ltd**
@endcomponent

