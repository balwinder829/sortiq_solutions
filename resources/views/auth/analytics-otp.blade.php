<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Private Analytics - Email Verification</title>

    <link rel="icon"
          type="image/jpeg"
          href="{{ asset('certificate_fav.jpeg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          rel="stylesheet">

    <style>

        body {
            background: #f3f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .otp-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
        }

        .security-icon {
            width: 85px;
            height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .analytics-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 12px;
        }

        .btn-analytics {
            background: #6b51df;
            color: #fff;
            border: none;
            padding: 12px;
        }

        .btn-analytics:hover {
            background: #5840c5;
            color: #fff;
        }

        .btn-analytics:disabled {
            background: #a89be8;
            color: #fff;
        }

        .otp-input {
            font-size: 26px;
            letter-spacing: 10px;
            text-align: center;
            font-weight: 600;
            padding: 12px;
        }

        .otp-input:focus {
            border-color: #6b51df;
            box-shadow: 0 0 0 0.2rem rgba(107,81,223,0.15);
        }

        .email-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 12px;
            border-radius: 6px;
            overflow-wrap: anywhere;
        }

        .timer {
            font-size: 17px;
            font-weight: bold;
            color: #dc3545;
        }

        .security-note {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 12px;
            font-size: 12px;
            color: #6c757d;
        }

    </style>

</head>

<body>

@php

    $otpExpiresAt = (int) session(
        'analytics_otp_expires_at', 0
    );

    $otpLastSentAt = (int) session(
        'analytics_otp_last_sent_at', 0
    );

    $otpValid = session()->has('analytics_otp_hash')
        && $otpExpiresAt > now()->timestamp;

    $resendAvailableAt = $otpLastSentAt
        + config('analytics.otp_resend_seconds', 60);

@endphp


<div class="otp-card">

    {{-- ================= HEADER ================= --}}

    <div class="text-center">

        <div class="security-icon">
            <img src="{{ asset('certificate_fav.jpeg') }}"
                 alt="Sortiq Solutions Logo"
                 class="analytics-logo">
        </div>

        <h4 class="fw-bold mb-2">
            ERP Analytics
        </h4>

        <h6 class="text-muted mb-3">
            Email Security Verification
        </h6>

        <p class="text-muted small">
            Additional verification is required to access
            private analytics.
        </p>

    </div>


    {{-- ================= MESSAGES ================= --}}

    <div id="otpMessage"
         class="alert d-none"
         role="alert">
    </div>


    {{-- ================= EMAIL ================= --}}

    <div class="email-box text-center mb-4">

        <div class="small text-muted mb-1">
            Authorized email address
        </div>

        <strong>
            {{ $maskedEmail }}
        </strong>

    </div>


    {{-- ================= SEND OTP ================= --}}

    <div id="sendOtpSection"
         class="{{ $otpValid ? 'd-none' : '' }}">

        <button type="button"
                id="sendOtpBtn"
                class="btn btn-analytics w-100"
                onclick="sendOtp()">

            <i class="fas fa-paper-plane me-1"></i>
            Send OTP

        </button>

        <div id="sendCooldown"
             class="small text-muted text-center mt-2">
        </div>

    </div>


    {{-- ================= VERIFY OTP ================= --}}

    <div id="verifyOtpSection"
         class="{{ $otpValid ? '' : 'd-none' }}">

        <form id="otpForm">

            <label for="otpCode"
                   class="form-label fw-semibold">

                Enter 6-digit OTP

            </label>

            <input type="text"
                   id="otpCode"
                   class="form-control otp-input"
                   placeholder="000000"
                   maxlength="6"
                   inputmode="numeric"
                   autocomplete="one-time-code"
                   pattern="[0-9]{6}">

            <div class="text-center mt-3 mb-3">

                <span class="small text-muted">
                    OTP expires in:
                </span>

                <span id="otpTimer"
                      class="timer">

                    --:--

                </span>

            </div>

            <button type="submit"
                    id="verifyBtn"
                    class="btn btn-success w-100 py-2"
                    disabled>

                <i class="fas fa-check-circle me-1"></i>
                Verify OTP

            </button>

        </form>


        {{-- ================= RESEND ================= --}}

        <div class="text-center mt-3">

            <button type="button"
                    id="resendBtn"
                    class="btn btn-link text-decoration-none"
                    onclick="sendOtp()">

                Resend OTP

            </button>

        </div>

    </div>


    {{-- ================= SECURITY NOTE ================= --}}

    <div class="security-note mt-4">

        <i class="fas fa-lock me-1"></i>

        OTP is valid for
        {{ config('analytics.otp_expiry_minutes', 2) }}
        minutes.

        For security, you will be automatically logged out
        after {{ config('analytics.idle_timeout_minutes', 15) }}
        minutes of inactivity.

        Maximum login duration is
        {{ config('analytics.max_login_minutes', 120) }}
        minutes.

    </div>


    {{-- ================= LOGOUT ================= --}}

    <hr>

    <form action="{{ route('analytics.logout') }}"
          method="POST">

        @csrf

        <button type="submit"
                class="btn btn-outline-secondary w-100">

            <i class="fas fa-sign-out-alt me-1"></i>
            Logout

        </button>

    </form>


    <div class="text-center text-muted small mt-4">

        &copy; {{ date('Y') }} Sortiq Solutions

    </div>

</div>


<script>

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    const sendUrl = @json(route('analytics.otp.send'));

    const verifyUrl = @json(route('analytics.otp.verify'));

    const loginUrl = @json(route('analytics.login'));

    const otpPageUrl = @json(route('analytics.otp.show'));


    let expiresAt = @json($otpExpiresAt);

    let resendAvailableAt = @json($resendAvailableAt);

    let challengeActive = @json($otpValid);

    let requestBusy = false;

    // Use server time to reduce browser clock differences.
    const serverTimeOffset =
        @json(now()->timestamp)
        - Math.floor(Date.now() / 1000);


    const sendSection = document.getElementById('sendOtpSection');

    const verifySection = document.getElementById('verifyOtpSection');

    const sendBtn = document.getElementById('sendOtpBtn');

    const verifyBtn = document.getElementById('verifyBtn');

    const resendBtn = document.getElementById('resendBtn');

    const otpInput = document.getElementById('otpCode');

    const otpTimer = document.getElementById('otpTimer');

    const sendCooldown = document.getElementById('sendCooldown');

    const messageBox = document.getElementById('otpMessage');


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
    | Show / Clear Message
    |--------------------------------------------------------------------------
    */

    function showMessage(message, type = 'danger') {

        messageBox.className = 'alert alert-' + type;

        messageBox.textContent = message;

    }


    function clearMessage() {

        messageBox.className = 'alert d-none';

        messageBox.textContent = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Update OTP Timer And Buttons
    |--------------------------------------------------------------------------
    */

    function updateControls() {

        const now = currentTime();

        const remaining = Math.max(0, expiresAt - now);

        const cooldown = Math.max(
            0,
            resendAvailableAt - now
        );


        // OTP countdown.
        if (challengeActive && remaining > 0) {

            const minutes = Math.floor(remaining / 60);

            const seconds = remaining % 60;

            otpTimer.textContent =
                String(minutes).padStart(2, '0')
                + ':'
                + String(seconds).padStart(2, '0');

        } else {

            otpTimer.textContent = 'Expired';

        }


        // Verify button.
        verifyBtn.disabled =
            requestBusy
            || !challengeActive
            || remaining <= 0
            || !/^[0-9]{6}$/.test(otpInput.value);


        // Send button.
        sendBtn.disabled = requestBusy || cooldown > 0;


        // Resend button.
        resendBtn.disabled = requestBusy || cooldown > 0;


        if (cooldown > 0) {

            resendBtn.textContent =
                'Resend OTP in ' + cooldown + 's';

            sendCooldown.textContent =
                'Please wait ' + cooldown + ' seconds.';

        } else {

            resendBtn.textContent = 'Resend OTP';

            sendCooldown.textContent = '';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | AJAX Request Helper
    |--------------------------------------------------------------------------
    */

    async function postRequest(url, payload = {}) {

        const response = await fetch(url, {

            method: 'POST',

            credentials: 'same-origin',

            headers: {

                'Content-Type': 'application/json',

                'Accept': 'application/json',

                'X-CSRF-TOKEN': csrfToken

            },

            body: JSON.stringify(payload)

        });


        // Login session expired.
        if (response.status === 401) {

            window.location.href = loginUrl;

            return null;

        }


        // CSRF token expired.
        if (response.status === 419) {

            window.location.href = otpPageUrl;

            return null;

        }


        // Unauthorized access.
        if (response.status === 403) {

            showMessage(
                'You are not authorized to perform this action.'
            );

            return null;

        }


        const data = await response.json().catch(() => ({}));


        // Handle Laravel rate limiter.
        if (response.status === 429) {

            const retryAfter = Number(
                data.retry_after
                || response.headers.get('Retry-After')
                || 0
            );

            if (retryAfter > 0) {

                resendAvailableAt = Math.max(
                    resendAvailableAt,
                    currentTime() + retryAfter
                );

            }

            data.message = data.message
                || 'Too many requests. Please try again later.';

        }

        return data;

    }


    /*
    |--------------------------------------------------------------------------
    | Send / Resend OTP
    |--------------------------------------------------------------------------
    */

    async function sendOtp() {

        if (
            requestBusy
            || currentTime() < resendAvailableAt
        ) {

            return;

        }

        requestBusy = true;

        clearMessage();

        updateControls();

        sendBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin me-1"></i> Sending...';

        resendBtn.textContent = 'Sending...';


        try {

            const data = await postRequest(sendUrl);

            if (!data) return;


            if (data.status === 'sent') {

                expiresAt = Number(data.expires_at);

                resendAvailableAt = currentTime()
                    + Number(data.resend_in || 60);

                challengeActive = true;

                sendSection.classList.add('d-none');

                verifySection.classList.remove('d-none');

                otpInput.value = '';

                showMessage(
                    'OTP sent successfully to the authorized email.',
                    'success'
                );

                otpInput.focus();

            } else {

                showMessage(
                    data.message || 'Unable to send OTP.'
                );

            }

        } catch (error) {

            showMessage(
                'Network error. Please try again.'
            );

        } finally {

            requestBusy = false;

            sendBtn.innerHTML =
                '<i class="fas fa-paper-plane me-1"></i> Send OTP';

            updateControls();

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Verify OTP
    |--------------------------------------------------------------------------
    */

    async function verifyOtp(event) {

        event.preventDefault();

        const otp = otpInput.value.trim();


        if (
            requestBusy
            || !challengeActive
            || currentTime() >= expiresAt
            || !/^[0-9]{6}$/.test(otp)
        ) {

            return;

        }


        requestBusy = true;

        clearMessage();

        updateControls();

        verifyBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin me-1"></i> Verifying...';


        try {

            const data = await postRequest(
                verifyUrl,
                { otp: otp }
            );

            if (!data) return;


            // OTP successfully verified.
            if (data.status === 'verified') {

                challengeActive = false;

                showMessage(
                    'Verification successful. Opening analytics...',
                    'success'
                );

                window.location.href = data.redirect
                    || @json(route('admin.sales-analytics.index'));

                return;

            }


            // OTP expired or maximum attempts reached.
            if (
                data.status === 'expired'
                || data.status === 'blocked'
            ) {

                challengeActive = false;

                expiresAt = 0;

                otpInput.value = '';

                showMessage(data.message);

                return;

            }


            // Incorrect OTP.
            let message = data.message || 'Incorrect OTP.';

            if (data.attempts_remaining !== undefined) {

                message += ' Attempts remaining: '
                    + data.attempts_remaining;

            }

            showMessage(message);

            otpInput.value = '';

            otpInput.focus();


        } catch (error) {

            showMessage(
                'Network error. Please try again.'
            );

        } finally {

            requestBusy = false;

            verifyBtn.innerHTML =
                '<i class="fas fa-check-circle me-1"></i> Verify OTP';

            updateControls();

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Allow Only Numeric OTP
    |--------------------------------------------------------------------------
    */

    otpInput.addEventListener('input', function () {

        this.value = this.value
            .replace(/[^0-9]/g, '')
            .slice(0, 6);

        updateControls();

    });


    /*
    |--------------------------------------------------------------------------
    | Form Submit (Supports Enter Key)
    |--------------------------------------------------------------------------
    */

    document.getElementById('otpForm')
        .addEventListener('submit', verifyOtp);


    /*
    |--------------------------------------------------------------------------
    | Initialize Countdown
    |--------------------------------------------------------------------------
    */

    updateControls();

    setInterval(updateControls, 1000);


    if (challengeActive) {

        otpInput.focus();

    }

</script>

</body>

</html>