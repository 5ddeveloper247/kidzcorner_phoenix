@extends('layout.master')
@section('title', 'Dynamic Presentation')

@php
    $showBackground = true;
@endphp


@push('styles')
    <style>
        .p-note {
            font-size: 1vw;
            color: white !important;
        }

        .c-btn {
            color: #F7B94A !important;
        }

        .panel-title {
            color: #F7B94A;
            font-size: 2vw;
        }

        .panel-div {
            position: absolute;
            top: 4%;
        }
    </style>
@endpush

@section('content')
    {{-- panel 1 --}}
    <div class="phonics-panel"
        data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/Where are the rhyming words.mp3') }}">
        <div class="relative">
            <img src="{{ asset('assets/images/phonics_l2/global/common/panel-bear.png') }}" class="w-[50vw]" />
            <h2
                class="absolute top-[38%] left-[27%] -translate-x-1/2 -translate-y-1/2  text-[#A15E0D] text-[4vw] text-center">
                Where are <br>
                the Rhyming<br>
                Words?</h2>
        </div>
        <p class="p-note">Tips: Encourage children to read the sentences.</p>
    </div>


    <div class="phonics-panel flex justify-center items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - 1.mp3') }}"
        >

        <div class="relative w-fit h-fit">
            <img src="{{ asset('assets/images/phonics_l2/global/common/bear-e.png') }}"class="w-[40vw] " />
            <h2
                class="absolute top-[28%] right-[-5%] -translate-x-1/2 -translate-y-1/2  text-[#A15E0D] text-[1.7vw] text-center">
                Now let’s find the <br> <span class="text-[#70af39]">rhyming words</span> in each <br> sentence.</h2>
        </div>
    </div>

    {{-- Question panel 1 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - 2.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - path.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">A sloth walks along a path.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr1.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - bath.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">Meets a fish taking a bath.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr2.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- First answer panel 1 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - path.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">A sloth walks along a <span class="text-[#f7b94a]">path</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr1.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - bath.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">Meets a fish taking a bath.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr2.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Full answer panel 1 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - pathbath.mp3') }}" data-slide-audio-next="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - path.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">A sloth walks along a <span class="text-[#f7b94a]">path</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr1.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - bath.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">Meets a fish taking a <span class="text-[#f7b94a]">bath</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr2.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Question panel 2 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - 2.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - fish.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The sloth looks at the fish.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr2.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - dish.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">With tears in his dish.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr3.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- First answer panel 2 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - fish.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The sloth looks at the <span class="text-[#f7b94a]">fish</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr2.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - dish.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">With tears in his dish.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr3.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Full answer panel 2 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - fishdish.mp3') }}" data-slide-audio-next="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - fish.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The sloth looks at the <span class="text-[#f7b94a]">fish</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr2.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - dish.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">With tears in his <span class="text-[#f7b94a]">dish</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr3.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Question panel 3 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - 2.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - oout.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">"My tooth has fallen out!"</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr4.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - pout.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The sloth says with a pout.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr5.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- First answer panel 3 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - oout.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">"My tooth has fallen <span class="text-[#f7b94a]">out</span>!"</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr4.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - pout.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The sloth says with a pout.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr5.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Full answer panel 3 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - outpout.mp3') }}" data-slide-audio-next="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - oout.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">"My tooth has fallen <span class="text-[#f7b94a]">out</span>!"</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr4.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - pout.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The sloth says with a <span class="text-[#f7b94a]">pout</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr5.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Question panel 4 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - 2.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - sloth.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The fish looks at the sloth.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr6.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - cloth.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">And points to his teeth in a cloth.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr7.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- First answer panel 4 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - sloth.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The fish looks at the <span class="text-[#f7b94a]">sloth</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr6.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - cloth.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">And points to his teeth in a cloth.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr7.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- Full answer panel 4 --}}

    <div class="phonics-panel flex flex-col justify-between gap-[1vw] items-center" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - slothcloth.mp3') }}" data-slide-audio-next="{{ asset('assets/audio/phonics_audio-2/common/cheering.mp3') }}">
        <h2 class="panel-title">Find the rhyming words.</h2>
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - sloth.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">The fish looks at the <span class="text-[#f7b94a]">sloth</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr6.png') }}" class="w-[20vw] h-[10vw]" />
        <div class="flex items-center gap-[1vw]">
            <button class="w-[3vw] shrink-0" id="soundButton" data-slide-audio="{{ asset('assets/audio/phonics_audio-2/lrw5/WR - cloth.mp3') }}" aria-label="Play audio"><img src="{{ asset('assets/images/phonicsl1/global/btns/sound-btn.png') }}" /></button>
            <h3 class="text-[1.5vw] text-white">And points to his teeth in a <span class="text-[#f7b94a]">cloth</span>.</h3>
        </div>
        <img src="{{ asset('assets/images/phonics_l2/lrw5/wr7.png') }}" class="w-[20vw] h-[10vw]" />
    </div>

    {{-- =========================================================== --}}
    {{-- All Buttons --}}
    <div id="buttons" class="absolute flex flex-row gap-6 z-90">

        <!-- Home Button -->
        <button id="returnButton">
            <img src="{{ asset('assets/images/phonicsl1/global/btns/return-btn.png') }}" />
        </button>

        <!-- return Button -->
        <button id="homeButton">
            <img src="{{ asset('assets/images/phonicsl1/global/btns/home-btn.png') }}" />
        </button>

        <!-- Close Button -->
        <button id="closeButton">
            <img src="{{ asset('assets/images/phonicsl1/global/btns/cancel.png') }}" />
        </button>
    </div>

    {{-- Next and Done Buttons --}}
    <div class="down-btn-container">
        <button class="nextButton">
            <img src="{{ asset('assets/images/phonicsl1/global/btns/next-btn.png') }}" />
        </button>
    </div>
    <div class="down-btn-container">
        <button class="doneButton hidden">
            <img src="{{ asset('assets/images/phonicsl1/global/btns/done.png') }}" />
        </button>
    </div>
@endsection

@push('script')
    <script>
        document.body.dataset.homeRoute = "{{ url('/phonics/l2') }}";

        document.addEventListener("DOMContentLoaded", function() {

            const slides = document.querySelectorAll(".phonics-panel");
            const nextButtons = document.querySelectorAll(".nextButton");
            const returnButton = document.getElementById("returnButton");
            const infoButtons = document.querySelectorAll("[class*='info-btn']");
            const soundButtons = document.querySelectorAll("[id^='soundButton']");

            const returnURL = "{{ url('/phonics_l2/lrw5/rhyming') }}";
            const doneURL = "{{ url('/phonics_l2/lrw5/rhyming') }}";

            let currentSlide = 0;
            let currentAudio = null;
            let isInSpecialMode = false;
            let returnToSlide = null;
            let specialSlideClass = null;

            function isSpecialSlide(slide) {
                const classList = Array.from(slide.classList);
                return classList.some(cls => /^info-panel-\d+$/.test(cls));
            }

            function getSlideTypeFromButton(button) {
                const classList = Array.from(button.classList);
                for (let className of classList) {
                    if (className.startsWith('info-btn')) {
                        const number = className.replace('info-btn', '');
                        return 'info-panel-' + number;
                    }
                }
                return null;
            }

            function hasMoreSpecialSlides(fromIndex) {
                if (!specialSlideClass) return false;
                for (let i = fromIndex + 1; i < slides.length; i++) {
                    if (slides[i].classList.contains(specialSlideClass)) {
                        return true;
                    }
                }
                return false;
            }

            function isLastSlide(slideIndex) {
                if (isInSpecialMode && !hasMoreSpecialSlides(slideIndex)) {
                    return true;
                }
                if (!isInSpecialMode) {
                    for (let i = slideIndex + 1; i < slides.length; i++) {
                        if (!isSpecialSlide(slides[i])) {
                            return false;
                        }
                    }
                    return true;
                }
                return false;
            }

            function stopCurrentAudio() {
                if (currentAudio) {
                    currentAudio.pause();
                    currentAudio.currentTime = 0;
                }
            }

            function playAudioSequence(audioSources, index = 0) {
                if (index >= audioSources.length) return;

                currentAudio = new Audio(audioSources[index]);
                currentAudio.addEventListener("ended", () => {
                    playAudioSequence(audioSources, index + 1);
                }, { once: true });
                currentAudio.play().catch(err => console.log('Audio play failed:', err));
            }

            function playSlideAudio(slideIndex) {
                stopCurrentAudio();

                const slide = slides[slideIndex];

                let audioSrc = slide.getAttribute('data-slide-audio');

                if (!audioSrc) {
                    const audioElement = slide.querySelector('[data-slide-audio]');
                    if (audioElement) {
                        audioSrc = audioElement.getAttribute('data-slide-audio');
                    }
                }

                if (audioSrc) {
                    const audioSources = [audioSrc];
                    const nextAudioSrc = slide.getAttribute('data-slide-audio-next');
                    if (nextAudioSrc) {
                        audioSources.push(nextAudioSrc);
                    }
                    playAudioSequence(audioSources);
                }
            }

            function showSlide(slideIndex) {
                stopCurrentAudio();

                slides.forEach((slide, index) => {
                    if (index === slideIndex) {
                        slide.classList.remove("hidden");
                    } else {
                        slide.classList.add("hidden");
                    }
                });

                playSlideAudio(slideIndex);

                if (isLastSlide(slideIndex)) {
                    nextButtons.forEach(btn => btn.classList.add("hidden"));
                    document.querySelectorAll(".doneButton").forEach(btn => btn.classList.remove("hidden"));
                } else {
                    nextButtons.forEach(btn => btn.classList.remove("hidden"));
                    document.querySelectorAll(".doneButton").forEach(btn => btn.classList.add("hidden"));
                }
            }

            soundButtons.forEach(btn => {
                btn.addEventListener("click", (e) => {
                    e.preventDefault();
                    const audioSrc = btn.getAttribute('data-slide-audio');
                    if (audioSrc) {
                        stopCurrentAudio();
                        currentAudio = new Audio(audioSrc);
                        currentAudio.play().catch(err => console.log('Audio play failed:', err));
                    }
                });
            });

            function goNext() {
                if (currentSlide >= slides.length - 1) return;

                currentSlide++;

                while (currentSlide < slides.length) {
                    const slide = slides[currentSlide];
                    if (isInSpecialMode) {
                        if (slide.classList.contains(specialSlideClass)) break;
                    } else {
                        if (!isSpecialSlide(slide)) break;
                    }
                    currentSlide++;
                }

                if (currentSlide < slides.length) {
                    showSlide(currentSlide);
                }
            }

            function goBack() {
                if (currentSlide === 0 && !isInSpecialMode) {
                    stopCurrentAudio();
                    window.location.href = returnURL;
                    return;
                }

                if (isInSpecialMode) {
                    let previousIndex = currentSlide - 1;

                    while (previousIndex >= 0) {
                        if (slides[previousIndex].classList.contains(specialSlideClass)) {
                            break;
                        }
                        previousIndex--;
                    }

                    if (previousIndex >= 0) {
                        currentSlide = previousIndex;
                        showSlide(currentSlide);
                    } else {
                        currentSlide = returnToSlide;
                        isInSpecialMode = false;
                        specialSlideClass = null;
                        returnToSlide = null;
                        showSlide(currentSlide);
                    }
                } else {
                    if (currentSlide > 0) {
                        currentSlide--;
                        while (currentSlide > 0 && isSpecialSlide(slides[currentSlide])) {
                            currentSlide--;
                        }
                        showSlide(currentSlide);
                    }
                }
            }

            function handleDone() {
                stopCurrentAudio();
                window.location.href = doneURL;
            }

            infoButtons.forEach(button => {
                button.addEventListener("click", function(e) {
                    e.preventDefault();
                    returnToSlide = currentSlide;
                    isInSpecialMode = true;
                    specialSlideClass = getSlideTypeFromButton(button);

                    for (let i = 0; i < slides.length; i++) {
                        if (slides[i].classList.contains(specialSlideClass)) {
                            currentSlide = i;
                            showSlide(currentSlide);
                            break;
                        }
                    }
                });
            });

            nextButtons.forEach(btn => {
                btn.addEventListener("click", goNext);
            });

            if (returnButton) {
                returnButton.addEventListener("click", goBack);
            }

            document.querySelectorAll(".doneButton").forEach(btn => {
                btn.addEventListener("click", handleDone);
            });

            showSlide(currentSlide);
        });
    </script>
@endpush
