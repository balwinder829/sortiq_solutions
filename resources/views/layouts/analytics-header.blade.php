<style>

    .analytics-secure-status {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #eaf7ee;
        border: 1px solid #c9e8d3;
        color: #198754;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 13px;
        white-space: nowrap;
    }

    .analytics-time-status {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f5f3ff;
        border: 1px solid #e1dcfa;
        color: #6b51df;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 13px;
        white-space: nowrap;
    }

    .analytics-time-status.timer-warning {
        background: #fff3cd;
        border-color: #ffe69c;
        color: #997404;
    }

    .analytics-time-status.timer-danger {
        background: #f8d7da;
        border-color: #f1aeb5;
        color: #dc3545;
    }

    .analytics-timer {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .analytics-lock-btn {
        white-space: nowrap;
        padding: 7px 12px;
        font-size: 13px;
        font-weight: 500;
        border-radius: 6px;
    }

    .analytics-lock-btn:hover {
        background: #dc3545;
        color: #fff;
    }

    @media (max-width: 767px) {

        .analytics-secure-label {
            display: none;
        }

        .analytics-secure-status,
        .analytics-time-status {
            padding: 5px 7px;
            font-size: 11px;
        }

         .analytics-lock-label {
            display: none;
        }

        .analytics-lock-btn {
            padding: 5px 8px;
        }

    }

</style>


<div class="header">

    <div class="header-content">

        <nav class="navbar navbar-expand">

            <div class="collapse navbar-collapse justify-content-between">

                @include('common.logo')

                <div class="header-left"></div>


                <ul class="navbar-nav header-right">

                    @auth('web')

                        {{-- =========================================
                             SESSION SWITCHER
                        ========================================== --}}

                        @if(isset($headerSessions) && $headerSessions->count() > 0)

                            <li class="nav-item dropdown">

                                <a class="nav-link dropdown-toggle d-flex align-items-center"
                                   href="#"
                                   role="button"
                                   data-bs-toggle="dropdown"
                                   aria-expanded="false">

                                    <i class="mdi mdi-calendar me-1"></i>

                                    {{ $headerCurrentSession
                                        ? ucwords($headerCurrentSession->session_name)
                                            . ' ('
                                            . \Carbon\Carbon::parse(
                                                $headerCurrentSession->start_date
                                            )->format('M Y')
                                            . ')'
                                        : 'Select Session'
                                    }}

                                </a>


                                <ul class="dropdown-menu dropdown-menu-end">

                                    @foreach($headerSessions as $session)

                                        <li>

                                            <form action="{{ route('analytics.change-session') }}"
                                                  method="POST">

                                                @csrf

                                                <input type="hidden"
                                                       name="session_id"
                                                       value="{{ $session->id }}">

                                                <button type="submit"
                                                        class="dropdown-item
                                                        {{ $headerCurrentSession && $headerCurrentSession->id == $session->id ? 'active' : '' }}">

                                                    {{ ucwords($session->session_name) }}

                                                    @if((int) $session->session_type === 1)

                                                        <span class="text-warning">
                                                            (Sale)
                                                        </span>

                                                    @endif

                                                    ({{ \Carbon\Carbon::parse($session->start_date)->format('M Y') }})

                                                    - ({{ $session->students_count }})

                                                </button>

                                            </form>

                                        </li>

                                    @endforeach

                                </ul>

                            </li>

                        @endif


                        {{-- =========================================
                             SECURITY STATUS
                        ========================================== --}}

                        <li class="nav-item d-flex align-items-center mx-2">

                            <div class="analytics-secure-status"
                                 title="OTP verified analytics session">

                                <i class="fas fa-shield-alt"></i>

                                <span class="analytics-secure-label">
                                    Secured
                                </span>

                            </div>

                        </li>


                        {{-- =========================================
                             INACTIVITY COUNTDOWN
                        ========================================== --}}

                        <li class="nav-item d-flex align-items-center mx-2">

                            <div class="analytics-time-status"
                                 id="analyticsIdleStatus"
                                 title="Remaining inactivity time before automatic logout">

                                <i class="far fa-clock"></i>

                                <span>Idle:</span>

                                <strong class="analytics-timer"
                                        id="analyticsIdleTimer">

                                    --:--

                                </strong>

                            </div>

                        </li>


                        {{-- =========================================
                             MAXIMUM SESSION COUNTDOWN
                        ========================================== --}}

                        <li class="nav-item d-flex align-items-center mx-2">

                            <div class="analytics-time-status"
                                 id="analyticsSessionStatus"
                                 title="Maximum remaining login duration">

                                <i class="fas fa-hourglass-half"></i>

                                <span>Session:</span>

                                <strong class="analytics-timer"
                                        id="analyticsSessionTimer">

                                    --:--

                                </strong>

                            </div>

                        </li>

                        {{-- =========================================
                             LOCK ANALYTICS
                        ========================================== --}}

                        <li class="nav-item d-flex align-items-center mx-2">

                            <form action="{{ route('analytics.lock') }}"
                                  method="POST"
                                  id="analyticsLockForm"
                                  class="mb-0">

                                @csrf

                                <button type="button"
                                        id="analyticsLockBtn"
                                        class="btn btn-outline-danger btn-sm analytics-lock-btn"
                                        title="Lock Analytics Access">

                                    <i class="fas fa-lock me-1"></i>

                                    <span class="analytics-lock-label">
                                        Lock
                                    </span>

                                </button>

                            </form>

                        </li>

                        {{-- =========================================
                             USER PROFILE
                        ========================================== --}}

                        <li class="nav-item dropdown">

                            <a class="nav-link dropdown-toggle d-flex align-items-center"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">

                                @if(
                                    Auth::guard('web')->user()->profile_picture
                                    && file_exists(
                                        public_path(
                                            Auth::guard('web')->user()->profile_picture
                                        )
                                    )
                                )

                                    <img src="{{ asset(Auth::guard('web')->user()->profile_picture) }}"
                                         alt="Profile Picture"
                                         class="rounded-circle me-2"
                                         width="32"
                                         height="32"
                                         style="object-fit: cover;">

                                @else

                                    <img src="{{ asset('images/default-avatar.png') }}"
                                         alt="Default Avatar"
                                         class="rounded-circle me-2"
                                         width="32"
                                         height="32">

                                @endif


                                <span class="ms-2">

                                    {{ ucwords(Auth::guard('web')->user()->name) }}

                                </span>

                            </a>


                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>

                                    <span class="dropdown-item-text small text-muted">

                                        <i class="fas fa-shield-alt me-1"></i>

                                        Private Analytics

                                    </span>

                                </li>

                                <li>

                                    <hr class="dropdown-divider">

                                </li>

                                <li>

                                    <button type="submit"
                                            form="analyticsLogoutForm"
                                            class="dropdown-item text-danger">

                                        <i class="mdi mdi-logout"></i>

                                        Logout

                                    </button>

                                </li>

                            </ul>

                        </li>


                        {{-- =========================================
                             LOGOUT FORM
                        ========================================== --}}

                        <form id="analyticsLogoutForm"
                              action="{{ route('analytics.logout') }}"
                              method="POST"
                              class="d-none">

                            @csrf

                        </form>

                    @endauth


                    @guest('web')

                        <li class="nav-item">

                            <a class="nav-link"
                               href="{{ route('analytics.login') }}">

                                <i class="icon-key"></i>

                                Login

                            </a>

                        </li>

                    @endguest

                </ul>

            </div>

        </nav>

    </div>

</div>

{{-- =====================================================
     ANALYTICS SESSION SECURITY SCRIPT
====================================================== --}}

@auth('web')

    @php

        $analyticsLoginAt = (int) session(
            'analytics_login_at', 0
        );

        $analyticsLastActivityAt = (int) session(
            'analytics_last_activity_at', 0
        );

        $analyticsIdleSeconds = max(
            1,
            (int) config('analytics.idle_timeout_minutes', 15)
        ) * 60;

        $analyticsMaxSeconds = max(
            1,
            (int) config('analytics.max_login_minutes', 120)
        ) * 60;

    @endphp

    <script>

        document.addEventListener('DOMContentLoaded', function () {


            /*
            |--------------------------------------------------------------------------
            | Header Elements
            |--------------------------------------------------------------------------
            */

            const idleTimer = document.getElementById(
                'analyticsIdleTimer'
            );

            const sessionTimer = document.getElementById(
                'analyticsSessionTimer'
            );

            const idleStatus = document.getElementById(
                'analyticsIdleStatus'
            );

            const sessionStatus = document.getElementById(
                'analyticsSessionStatus'
            );

            const logoutForm = document.getElementById(
                'analyticsLogoutForm'
            );

            if (!idleTimer || !sessionTimer || !logoutForm) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Configuration
            |--------------------------------------------------------------------------
            */

            const activityUrl = @json(
                route('analytics.activity')
            );

            const loginUrl = @json(
                route('analytics.login')
            );

            const otpUrl = @json(
                route('analytics.otp.show')
            );

            const csrfToken = @json(csrf_token());

            let serverTimeOffset = @json(now()->timestamp)
                - Math.floor(Date.now() / 1000);

            let idleExpiresAt = @json(
                $analyticsLastActivityAt + $analyticsIdleSeconds
            );

            let sessionExpiresAt = @json(
                $analyticsLoginAt + $analyticsMaxSeconds
            );


            /*
            |--------------------------------------------------------------------------
            | Activity Tracking Variables
            |--------------------------------------------------------------------------
            */

            // Send at most one activity request every 30 seconds.
            const activityInterval = 30;

            let lastActivityRequestAt = @json(
                $analyticsLastActivityAt
            );

            let activityDetected = false;

            let requestRunning = false;

            let loggingOut = false;


            /*
            |--------------------------------------------------------------------------
            | Current Server Time
            |--------------------------------------------------------------------------
            */

            function currentTime() {

                return Math.floor(Date.now() / 1000)
                    + serverTimeOffset;

            }


            /*
            |--------------------------------------------------------------------------
            | Format Remaining Time
            |--------------------------------------------------------------------------
            */

            function formatTime(seconds) {

                seconds = Math.max(0, Math.floor(seconds));

                const hours = Math.floor(seconds / 3600);

                const minutes = Math.floor(
                    (seconds % 3600) / 60
                );

                const remainingSeconds = seconds % 60;

                const formattedMinutes = String(minutes)
                    .padStart(2, '0');

                const formattedSeconds = String(remainingSeconds)
                    .padStart(2, '0');

                if (hours > 0) {

                    return String(hours).padStart(2, '0')
                        + ':'
                        + formattedMinutes
                        + ':'
                        + formattedSeconds;

                }

                return formattedMinutes
                    + ':'
                    + formattedSeconds;

            }


            /*
            |--------------------------------------------------------------------------
            | Timer Colors
            |--------------------------------------------------------------------------
            */

            function updateTimerColor(element, remaining) {

                if (!element) {
                    return;
                }

                element.classList.remove(
                    'timer-warning',
                    'timer-danger'
                );

                if (remaining <= 60) {

                    element.classList.add('timer-danger');

                } else if (remaining <= 300) {

                    element.classList.add('timer-warning');

                }

            }


            /*
            |--------------------------------------------------------------------------
            | Automatic Logout
            |--------------------------------------------------------------------------
            */

            function automaticLogout(reason) {

                if (loggingOut) {
                    return;
                }

                loggingOut = true;

                // Immediately hide the sensitive analytics page.
                document.body.style.visibility = 'hidden';

                const reasonInput = document.createElement('input');

                reasonInput.type = 'hidden';

                reasonInput.name = 'reason';

                reasonInput.value = reason;

                logoutForm.appendChild(reasonInput);

                logoutForm.submit();

            }


            /*
            |--------------------------------------------------------------------------
            | Update Both Countdown Timers
            |--------------------------------------------------------------------------
            */

            function updateTimers() {

                if (loggingOut) {
                    return;
                }

                const now = currentTime();

                const idleRemaining = Math.max(
                    0,
                    idleExpiresAt - now
                );

                const sessionRemaining = Math.max(
                    0,
                    sessionExpiresAt - now
                );

                idleTimer.textContent = formatTime(
                    idleRemaining
                );

                sessionTimer.textContent = formatTime(
                    sessionRemaining
                );

                updateTimerColor(
                    idleStatus,
                    idleRemaining
                );

                updateTimerColor(
                    sessionStatus,
                    sessionRemaining
                );


                // Maximum login duration reached.
                if (sessionRemaining <= 0) {

                    automaticLogout('session_expired');

                    return;

                }


                // Inactivity timeout reached.
                if (idleRemaining <= 0) {

                    automaticLogout('inactivity');

                }

            }


            /*
            |--------------------------------------------------------------------------
            | Send Activity To Server
            |--------------------------------------------------------------------------
            */

            async function sendActivity() {

                if (
                    loggingOut
                    || requestRunning
                    || !activityDetected
                    || document.hidden
                ) {

                    return;

                }

                const now = currentTime();

                // Never extend an already expired session.
                if (
                    now >= idleExpiresAt
                    || now >= sessionExpiresAt
                ) {

                    updateTimers();

                    return;

                }


                // Avoid sending excessive AJAX requests.
                if (
                    now - lastActivityRequestAt
                    < activityInterval
                ) {

                    return;

                }

                requestRunning = true;

                activityDetected = false;

                lastActivityRequestAt = now;


                try {

                    const response = await fetch(activityUrl, {

                        method: 'POST',

                        credentials: 'same-origin',

                        cache: 'no-store',

                        headers: {

                            'Content-Type': 'application/json',

                            'Accept': 'application/json',

                            'X-CSRF-TOKEN': csrfToken

                        },

                        body: JSON.stringify({})

                    });


                    /*
                    |--------------------------------------------------------------------------
                    | Session Expired
                    |--------------------------------------------------------------------------
                    */

                    if (
                        response.status === 401
                        || response.status === 419
                    ) {

                        loggingOut = true;

                        document.body.style.visibility = 'hidden';

                        window.location.replace(loginUrl);

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | OTP Or Authorization Invalid
                    |--------------------------------------------------------------------------
                    */

                    if (response.status === 403) {

                        const data = await response.json()
                            .catch(() => ({}));

                        loggingOut = true;

                        document.body.style.visibility = 'hidden';

                        window.location.replace(
                            data.status === 'otp_required'
                                ? otpUrl
                                : loginUrl
                        );

                        return;

                    }


                    if (!response.ok) {

                        activityDetected = true;

                        return;

                    }


                    const data = await response.json();

                    if (loggingOut) {
                        return;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Synchronize Timers With Server
                    |--------------------------------------------------------------------------
                    */

                    if (data.status === 'success') {

                        serverTimeOffset =
                            Number(data.server_time)
                            - Math.floor(Date.now() / 1000);

                        idleExpiresAt = Number(
                            data.idle_expires_at
                        );

                        sessionExpiresAt = Number(
                            data.session_expires_at
                        );

                        lastActivityRequestAt = Number(
                            data.last_activity_at
                        );

                        updateTimers();

                    }

                } catch (error) {

                    // Do not extend the timer locally if the server
                    // could not confirm the activity.

                    activityDetected = true;

                    console.warn(
                        'Analytics activity synchronization failed.'
                    );

                } finally {

                    requestRunning = false;

                }

            }


            /*
            |--------------------------------------------------------------------------
            | Detect Actual Browser User Activity
            |--------------------------------------------------------------------------
            */

            function registerActivity(event) {

                if (
                    loggingOut
                    || document.hidden
                    || !event.isTrusted
                ) {

                    return;

                }

                activityDetected = true;

                sendActivity();

            }


            const activityEvents = [

                'mousemove',

                'mousedown',

                'keydown',

                'scroll',

                'wheel',

                'touchstart',

                'click'

            ];


            activityEvents.forEach(function (eventName) {

                document.addEventListener(

                    eventName,

                    registerActivity,

                    {
                        passive: true,
                        capture: true
                    }

                );

            });


            /*
            |--------------------------------------------------------------------------
            | Check When Returning To Browser Tab
            |--------------------------------------------------------------------------
            */

            document.addEventListener(
                'visibilitychange',
                function () {

                    if (document.hidden) {

                        activityDetected = false;

                        return;

                    }

                    updateTimers();

                }
            );


            window.addEventListener('pageshow', function (event) {

                if (event.persisted) {

                    document.body.style.visibility = 'hidden';

                    window.location.reload();

                    return;

                }

                updateTimers();

            });


            /*
            |--------------------------------------------------------------------------
            | Initialize
            |--------------------------------------------------------------------------
            */

            updateTimers();

            setInterval(updateTimers, 1000);

            setInterval(sendActivity, 5000);

        });

    </script>

    @endauth
    {{-- =========================================
         MANUAL ANALYTICS LOCK SCRIPT
    ========================================== --}}

    @auth('web')

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const lockBtn = document.getElementById(
                'analyticsLockBtn'
            );

            const lockForm = document.getElementById(
                'analyticsLockForm'
            );

            if (!lockBtn || !lockForm) {
                return;
            }


            function lockAnalytics() {

                lockBtn.disabled = true;

                document.body.style.visibility = 'hidden';

                lockForm.submit();

            }


            lockBtn.addEventListener('click', function () {

                if (typeof Swal !== 'undefined') {

                    Swal.fire({

                        title: 'Lock Analytics?',

                        text: 'You will need to verify a new OTP to access analytics again.',

                        icon: 'warning',

                        showCancelButton: true,

                        confirmButtonColor: '#dc3545',

                        cancelButtonColor: '#6c757d',

                        confirmButtonText: 'Yes, Lock',

                        cancelButtonText: 'Cancel',

                        reverseButtons: true

                    }).then(function (result) {

                        if (result.isConfirmed) {

                            lockAnalytics();

                        }

                    });

                } else {

                    if (confirm(
                        'Are you sure you want to lock analytics?'
                    )) {

                        lockAnalytics();

                    }

                }

            });

        });

    </script>

    @endauth