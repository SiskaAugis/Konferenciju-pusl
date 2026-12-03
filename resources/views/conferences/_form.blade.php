{{-- Form fields shared by the create and edit pages. Expects an optional $conference. --}}
@php($conference = $conference ?? new \App\Models\Conference())

<div class="mb-3">
    <label for="title" class="form-label">{{ __('conferences.fields.title') }}</label>
    <input type="text" id="title" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $conference->title) }}"
           placeholder="{{ __('conferences.placeholders.title') }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ __('conferences.fields.description') }}</label>
    <textarea id="description" name="description" rows="5"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="{{ __('conferences.placeholders.description') }}">{{ old('description', $conference->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="date" class="form-label">{{ __('conferences.fields.date') }}</label>
    <input type="date" id="date" name="date"
           class="form-control @error('date') is-invalid @enderror"
           value="{{ old('date', $conference->date?->format('Y-m-d')) }}">
    @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">{{ __('conferences.fields.address') }}</label>
    <input type="text" id="address" name="address"
           class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $conference->address) }}"
           placeholder="{{ __('conferences.placeholders.address') }}">
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="country" class="form-label">{{ __('conferences.fields.country') }}</label>
    <select id="country" name="country" class="form-select @error('country') is-invalid @enderror">
        <option value="">{{ __('conferences.placeholders.country') }}</option>
        @foreach (__('conferences.countries') as $code => $name)
            <option value="{{ $code }}" @selected(old('country', $conference->country) === $code)>{{ $name }}</option>
        @endforeach
    </select>
    @error('country')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="participants_count" class="form-label">{{ __('conferences.fields.participants_count') }}</label>
    <input type="number" id="participants_count" name="participants_count" min="1"
           class="form-control @error('participants_count') is-invalid @enderror"
           value="{{ old('participants_count', $conference->participants_count) }}"
           placeholder="{{ __('conferences.placeholders.participants_count') }}">
    @error('participants_count')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
