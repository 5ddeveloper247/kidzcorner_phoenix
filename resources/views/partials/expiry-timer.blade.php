{{-- Floating access countdown for school users. Super admin and schools without an expiry see nothing. --}}
@auth
    @php
        $__timerCompany = Auth::user()->role_id == 2 ? Auth::user()->company : null;
        $__timerSeconds = $__timerCompany ? $__timerCompany->secondsRemaining() : null;
    @endphp
    @if ($__timerSeconds !== null)
        <div id="accessTimer" data-seconds="{{ $__timerSeconds }}" data-redirect="{{ route('school.dashboard') }}"
            data-allowed="{{ route('school.dashboard') }}|{{ route('school.profile') }}"
            style="position:fixed; bottom:12px; right:12px; z-index:99999; background:rgba(0,0,0,.75); color:#fff; padding:6px 12px; border-radius:20px; font:600 13px/1.2 sans-serif; pointer-events:none;">
            Access ends in: <span id="accessTimerText">--</span>
        </div>
        <script>
            (function () {
                var box = document.getElementById('accessTimer');
                var text = document.getElementById('accessTimerText');
                var remaining = parseInt(box.dataset.seconds, 10);
                var current = window.location.origin + window.location.pathname;
                var allowed = (box.dataset.allowed || '').split('|');
                var onAccountPage = allowed.some(function (url) {
                    return current === url || current.indexOf(url + '/') === 0;
                });

                function pad(n) { return n < 10 ? '0' + n : n; }

                function render() {
                    if (remaining <= 0) {
                        text.textContent = 'Expired';
                        box.style.background = 'rgba(200,30,30,.9)';
                        if (!onAccountPage) { window.location.href = box.dataset.redirect; }
                        return false;
                    }
                    var d = Math.floor(remaining / 86400);
                    var h = Math.floor((remaining % 86400) / 3600);
                    var m = Math.floor((remaining % 3600) / 60);
                    var s = remaining % 60;
                    text.textContent = (d > 0 ? d + 'd ' : '') + pad(h) + ':' + pad(m) + ':' + pad(s);
                    if (remaining < 86400) { box.style.background = 'rgba(200,120,0,.9)'; }
                    return true;
                }

                if (render()) {
                    var t = setInterval(function () {
                        remaining--;
                        if (!render()) { clearInterval(t); }
                    }, 1000);
                }
            })();
        </script>
    @endif
@endauth
