{{-- Expiry + license access fields. Optional: $school (Company) when editing. --}}
@php
    $licenses = \App\Models\License::active()->get();
    $currentSections = old('sections', isset($school) ? $school->licenses->pluck('key')->all() : []);
    $currentExpiry = old('expires_at', isset($school) && $school->expires_at ? $school->expires_at->format('Y-m-d\TH:i') : '');
@endphp

<div class="col-md-6">
    <label for="expires_at" class="form-label">Access Expires On <span class="text-danger">*</span></label>
    <input type="datetime-local" class="form-control" id="expires_at" name="expires_at"
        value="{{ $currentExpiry }}" required>
    <small class="text-muted">After this date and time the school can still log in, but every section is locked.</small>
</div>

<div class="col-12">
    <label class="form-label d-block">Licenses this school can access</label>
    <div class="d-flex flex-wrap gap-4">
        @foreach ($licenses as $license)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="sections[]" id="section_{{ $license->key }}"
                    value="{{ $license->key }}" {{ in_array($license->key, $currentSections, true) ? 'checked' : '' }}>
                <label class="form-check-label" for="section_{{ $license->key }}">{{ $license->label }}</label>
            </div>
        @endforeach
    </div>
</div>
