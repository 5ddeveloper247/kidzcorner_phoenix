@php
    $dashboardLicenses = \App\Models\License::active()->get();
    $schoolCompany = (int) optional(Auth::user())->role_id === 2 ? Auth::user()->company : null;
    $schoolCompany?->loadMissing('licenses');
@endphp

<style>
    .license-card-img {
        max-width: 85%;
        max-height: 110px;
        object-fit: contain;
        position: relative;
        z-index: 2;
    }

    .license-card-label {
        font-weight: 700;
        font-size: 1.5rem;
        color: #5a3e1b;
        text-align: center;
        padding: 0 12px;
        position: relative;
        z-index: 2;
    }
</style>

<div class="row">
    @forelse ($dashboardLicenses as $license)
        @php
            $isSchool = (int) optional(Auth::user())->role_id === 2;
            $open = !$isSchool || ($schoolCompany && !$schoolCompany->isExpired() && $schoolCompany->hasSection($license->key));
            $href = $open ? url($license->url) : 'javascript:void(0)';
            $imageUrl = $license->imageUrl();
        @endphp
        <div class="col-12 col-lg-3 position-relative mb-3">
            <a href="{{ $href }}" @class(['pe-none' => !$open])>
                <div class="card radius-15 overflow-hidden" style="min-height: 170px; background: #f2e9cc">
                    @unless ($open)
                        <div class="upper-blur d-flex align-items-center justify-content-center">
                            <i class="bx bx-lock-alt text-secondary" style="font-size:2.2rem;"></i>
                        </div>
                    @endunless
                    <div class="card-body d-flex justify-content-center align-items-center mascot-container">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $license->label }}" class="license-card-img">
                        @else
                            <div class="license-card-label">{{ $license->label }}</div>
                        @endif
                        <img src="{{ asset('assets/images/pptimages/leaf15.png') }}" class="position-absolute top-0" style="width: 2.5vw; right:4.5vw;">
                        <img src="{{ asset('assets/images/pptimages/leaf3.png') }}" class="position-absolute top-0 end-0" style="width: 3vw;">
                        <img src="{{ asset('assets/images/pptimages/leaf8.png') }}" class="position-absolute top-0" style="width: 3vw; left:3.5vw;">
                        <img src="{{ asset('assets/images/pptimages/bg-leaf-1.png') }}" class="position-absolute top-0 start-0" style="width: 3vw;">
                        <img src="{{ asset('assets/images/pptimages/bg-leaf-2.png') }}" class="position-absolute top-0" style="width: 2.5vw; right:11vw;">
                        <img src="{{ asset('assets/images/pptimages/leaf15.png') }}" class="position-absolute bottom-0" style="width: 2.5vw; transform:rotate(180deg);">
                        <img src="{{ asset('assets/images/pptimages/leaf1.png') }}" class="position-absolute start-0" style="width: 2vw; bottom:-.5vw;">
                        <img src="{{ asset('assets/images/pptimages/leaf11.png') }}" class="position-absolute end-0 left-tilt" style="width: 2.5vw; bottom:-1vw; z-index:10;">
                        <img src="{{ asset('assets/images/pptimages/mascot.png') }}" class="position-absolute mascot-img" style="width: 3.5vw; bottom:-2.9vw; right:-1vw; transform:rotate(-25deg)">
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info mb-0">No licenses are available yet.</div>
        </div>
    @endforelse
</div>
