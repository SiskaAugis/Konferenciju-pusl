{{-- Date tile used on the list and detail pages. Expects $conference. --}}
<time class="agenda-date" datetime="{{ $conference->date->format('Y-m-d') }}">
    <span class="day">{{ $conference->date->format('j') }}</span>
    <span class="month">{{ __('conferences.months.' . $conference->date->month) }}</span>
    <span class="year">{{ $conference->date->format('Y') }}</span>
</time>
