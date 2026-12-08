@component('mail::message')
# {{ $documentRequest->request_type === 'rejection' ? 'Document Rejected: Re-upload Required' : 'Additional Document Requested' }}

Dear **{{ $application->full_name }}**,

Your Scholar Agent has reviewed your **China Scholarship Programme** application (`{{ $application->application_no }}`) and {{ $documentRequest->request_type === 'rejection' ? 'rejected the following submitted document' : 'requested that you upload the following document' }}:

---

### **Document Details**
- **Document:** {{ $documentRequest->document_label }}
- **Action Type:** {{ $documentRequest->request_type === 'rejection' ? 'Rejected — Replacement Needed' : 'New Document Requested' }}

@if($documentRequest->agent_note)
### **Agent Comment / Reason:**
> {!! nl2br(e($documentRequest->agent_note)) !!}
@endif

---

Please log in to your student dashboard or open your Student Portal link below to upload the requested document:

@component('mail::button', ['url' => url('/scholarships/' . $application->tracking_token . '/status'), 'color' => 'blue'])
Upload Document on Student Portal
@endcomponent

You can also upload directly from your dashboard at [{{ url('/dashboard') }}]({{ url('/dashboard') }}) using your email **{{ $application->email }}**.

Warm regards,  
**Scholarship Division**  
**Elbildad Services Ltd**
@endcomponent

