@extends('admin.layout.master')

@section('title', 'School Dashboard')

@push('styles')
    <style>
        .mascot-container:hover .left-tilt {
            transform: rotate(-13deg);
        }

        .mascot-container2:hover .right-tilt {
            transform: rotate(15deg);
            top: -7px !important;
        }

        .mascot-img {
            transition: all 700ms ease-in-out;
        }

        .mascot-container:hover .mascot-img {
            bottom: .1vw !important;
            right: 1vw;
        }

        .mascot-container2:hover .mascot-img2 {
            top: -15px !important;
            transition: 700ms ease-in;
        }

        .teddy-img {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 200px;
            pointer-events: none;
            z-index: 100
        }

        .leaf-img {
            position: fixed;
            top: 0;
            left: 0;
            width: 200px;
            pointer-events: none;
            z-index: 100
        }

        .leaf-img2 {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 200px;
            pointer-events: none;
            z-index: 100
        }

        .card {
            background-color: #fff6da !important;
        }

        .upper-blur {
            position: absolute;
            inset: 0;
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.2);
            z-index: 11;
        }
    </style>
@endpush

@section('content')
    <div class="page-container">
        <img src="{{ asset('assets/images/pptimages/teacher1.png') }}" class="teddy-img" alt="">
        <img class="leaf-img" src="{{ asset('assets/images/pptimages/bg-leaf-1.png') }}" />
        <img class="leaf-img2" src="{{ asset('assets/images/pptimages/leaf10.png') }}" />

        <div class="page-content">
            <div class="page-wrapper">
                <div class="page-content-wrapper">
                    <div class="page-content">
                        @if (session('access_error'))
                            <div class="alert alert-danger">{{ session('access_error') }}</div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @php
                            $company = Auth::user()->company;
                        @endphp
                        @if ($company?->isExpired())
                            <div class="alert alert-warning">
                                Your license has expired. Please contact the administrator to renew it.
                            </div>
                        @elseif ($company?->expires_at)
                            <p class="mb-3">Access valid until <strong>{{ $company->expires_at->format('M d, Y H:i') }}</strong></p>
                        @endif

                        @include('partials.dashboard-modules')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
