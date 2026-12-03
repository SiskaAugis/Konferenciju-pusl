@extends('layouts.app')

@section('title', $conference->title)

@section('content')
    <div class="panel">
        <div class="conference-hero">
            @include('conferences._date_tile')
            <h1>{{ $conference->title }}</h1>
        </div>

        <dl class="facts">
            <dt>{{ __('conferences.fields.address') }}</dt>
            <dd>{{ $conference->address }}</dd>

            <dt>{{ __('conferences.fields.country') }}</dt>
            <dd>{{ __('conferences.countries.' . $conference->country) }}</dd>

            <dt>{{ __('conferences.fields.participants_count') }}</dt>
            <dd>{{ $conference->participants_count }}</dd>

            <dt>{{ __('conferences.fields.description') }}</dt>
            <dd class="conference-description">{{ $conference->description }}</dd>
        </dl>

        <a href="{{ route('conferences.index') }}" class="btn btn-outline-secondary">
            {{ __('common.actions.back_to_list') }}
        </a>
    </div>
@endsection
