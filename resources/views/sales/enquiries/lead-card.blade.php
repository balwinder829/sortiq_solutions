@php
    $digits = preg_replace('/\D/', '', (string) $lead->mobile);
    $phone = null;
    if (preg_match('/^[6-9][0-9]{9}$/', $digits)) {
        $phone = '91'.$digits;
    } elseif (preg_match('/^91[6-9][0-9]{9}$/', $digits)) {
        $phone = $digits;
    } elseif (preg_match('/^0[6-9][0-9]{9}$/', $digits)) {
        $phone = '91'.substr($digits, 1);
    }
    $url = route('sales.enquiries.show', $lead->id);
    $status = ucfirst($lead->lead_status ?? 'new');
@endphp
<article class="crm-lead">
    <div class="crm-lead-head">
        <div class="crm-avatar" aria-hidden="true"><i class="fa-solid fa-user"></i></div>
        <div class="crm-lead-identity"><a href="{{ $url }}">{{ $lead->name }}</a><span>{{ $lead->mobile ?? 'No mobile number' }}</span></div>
        <span class="crm-status">{{ $status }}</span>
    </div>
    <div class="crm-lead-meta">
        <span><i class="fa-solid fa-building-columns"></i> {{ $lead->collegeData->FUllName ?? 'College not available' }}</span>
        <span>{{ $lead->is_passout ? 'Passout' : 'Enquiry' }}</span>
        @if($lead->next_followup_at)
            <span class="{{ $lead->next_followup_at->isToday() ? 'text-warning-emphasis' : ($lead->next_followup_at->isPast() ? 'text-danger' : 'text-success') }}"><i class="fa-regular fa-calendar"></i> {{ $lead->next_followup_at->isToday() ? 'Due today' : ($lead->next_followup_at->isPast() ? 'Overdue' : 'Next follow-up') }} · {{ $lead->next_followup_at->format('j M Y') }}</span>
        @else
            <span>Next follow-up: Not set</span>
        @endif
    </div>
    <div class="crm-actions">
        @if($phone)
            <a class="crm-call" href="tel:+{{ $phone }}"><i class="fa-solid fa-phone"></i> Call</a>
            <a class="crm-chat" href="https://wa.me/{{ $phone }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
        @else
            <span class="crm-invalid">No valid Indian mobile number</span>
        @endif
        @if(empty($detail))<a class="crm-open" href="{{ $url }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open</a>@endif
    </div>
</article>
