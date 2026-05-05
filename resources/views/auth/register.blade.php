<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
            <div id="email_hint" class="mt-2 text-sm text-gray-600">
                Use your CSPC email: <span class="font-medium">@my.cspc.edu.ph</span> or <span class="font-medium">@cspc.edu.ph</span>.
            </div>
            <div id="email_status" class="mt-2 text-sm"></div>
        </div>

        <!-- Full Name -->
        <div class="mt-4">
            <x-input-label for="full_name" :value="__('Full Name')" />
            <x-text-input id="full_name" class="block mt-1 w-full" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- College -->
        <div class="mt-4">
            <x-input-label for="college_id" :value="__('College')" />
            <select id="college_id" name="college_id"
                    class="form-select mt-1"
                    required>
                <option value="" disabled {{ old('college_id') ? '' : 'selected' }}>Select your college</option>
                @foreach ($colleges as $college)
                    <option value="{{ $college->id }}" {{ (string)old('college_id') === (string)$college->id ? 'selected' : '' }}>
                        {{ $college->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('college_id')" class="mt-2" />
        </div>

        <!-- Student ID -->
        <div class="mt-4">
            <x-input-label for="student_id" :value="__('Student ID')" />
            <x-text-input id="student_id" class="block mt-1 w-full" type="text" name="student_id" :value="old('student_id')" required autocomplete="off" />
            <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
        </div>

        <div class="mt-2 text-sm text-gray-600">
            After registration, we will email you a temporary password.
        </div>

        <!-- OTP Verification (final step) -->
        <div class="mt-4" id="otp_box" style="display:none;">
            <div class="text-sm text-gray-700 font-medium">OTP Verification</div>
            <div class="mt-1 text-sm text-gray-600">
                We sent a 6-digit code to your email. Enter it below to complete registration. The code expires after 5 minutes.
            </div>
            <div class="mt-3">
                <input id="otp_code" name="otp_code" type="text" inputmode="numeric" maxlength="6"
                       class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                       placeholder="Enter 6-digit code">
                <x-input-error :messages="$errors->get('otp_code')" class="mt-2" />

                <div class="mt-2">
                    <button type="button" id="otp_send_btn"
                            class="inline-flex justify-center items-center px-4 py-2 rounded-md font-semibold text-xs uppercase tracking-widest"
                            style="background-color:#4f46e5;color:#ffffff;border:1px solid #4f46e5;min-height:42px;">
                        Resend OTP
                    </button>
                </div>
                <div id="otp_timer" class="mt-2 text-sm text-amber-700" style="display:none;"></div>
            </div>
            <div id="otp_status" class="mt-2 text-sm"></div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        (function () {
            var formEl = document.querySelector('form[action="{{ route('register') }}"]');
            var emailEl = document.getElementById('email');
            var statusEl = document.getElementById('email_status');
            var fullNameEl = document.getElementById('full_name');
            var collegeEl = document.getElementById('college_id');
            var studentIdEl = document.getElementById('student_id');
            var registerBtn = document.querySelector('button[type="submit"]');
            var otpBox = document.getElementById('otp_box');
            var otpStatusEl = document.getElementById('otp_status');
            var otpSendBtn = document.getElementById('otp_send_btn');
            var otpTimerEl = document.getElementById('otp_timer');
            var otpCodeEl = document.getElementById('otp_code');
            var emailOk = false;
            var otpSentOnce = false;
            var otpCountdown = null;
            var otpExpiresAt = null;
            var otpSending = false;
            var otpStepActive = false;
            var registerBtnOriginalText = registerBtn ? (registerBtn.textContent || '').trim() : 'Register';

            function setStatus(text, kind) {
                statusEl.textContent = text || '';
                statusEl.className = 'mt-2 text-sm ' + (kind === 'ok'
                    ? 'text-green-700'
                    : kind === 'warn'
                        ? 'text-amber-700'
                        : kind === 'err'
                            ? 'text-red-700'
                            : 'text-gray-600');
            }

            function resetOtpStep() {
                otpSentOnce = false;
                otpSending = false;
                otpStepActive = false;
                if (otpBox) otpBox.style.display = 'none';
                if (otpStatusEl) otpStatusEl.textContent = '';
                if (otpCodeEl) otpCodeEl.value = '';
                otpExpiresAt = null;
                if (otpCountdown) {
                    window.clearInterval(otpCountdown);
                    otpCountdown = null;
                }
                if (otpTimerEl) {
                    otpTimerEl.style.display = 'none';
                    otpTimerEl.textContent = '';
                }
                refreshSendOtpButton();
                refreshRegisterButton();
            }

            function setOtpStatus(text, kind) {
                otpStatusEl.textContent = text || '';
                otpStatusEl.className = 'mt-2 text-sm ' + (kind === 'ok'
                    ? 'text-green-700'
                    : kind === 'warn'
                        ? 'text-amber-700'
                        : kind === 'err'
                            ? 'text-red-700'
                            : 'text-gray-600');
            }

            function canSubmitRegistration() {
                if (!emailOk || !otpSentOnce || !otpCodeEl) {
                    return false;
                }

                if (otpExpiresAt && otpExpiresAt <= Date.now()) {
                    return false;
                }

                return /^\d{6}$/.test((otpCodeEl.value || '').trim());
            }

            function canClickRegister() {
                // Step 1: allow clicking Register to trigger OTP send + reveal OTP step
                if (!emailOk) {
                    return false;
                }
                if (!fullNameEl || !(fullNameEl.value || '').trim()) {
                    return false;
                }
                if (!collegeEl || !(collegeEl.value || '').trim()) {
                    return false;
                }
                if (!studentIdEl || !(studentIdEl.value || '').trim()) {
                    return false;
                }
                // Prevent double-sends: while sending OTP, disable Register.
                if (otpSending) {
                    return false;
                }
                if (!otpSentOnce) {
                    return true;
                }
                // Step 2: only allow final submission once OTP is entered and unexpired
                return canSubmitRegistration();
            }

            function refreshRegisterButton() {
                if (!registerBtn) {
                    return;
                }
                registerBtn.disabled = !canClickRegister();

                var label = registerBtnOriginalText;
                if (otpSentOnce || otpStepActive) {
                    label = 'Complete Registration';
                }
                if ((registerBtn.textContent || '').trim() !== label) {
                    registerBtn.textContent = label;
                }
            }

            function refreshSendOtpButton() {
                if (!otpSendBtn) {
                    return;
                }

                var timerActive = !!(otpExpiresAt && otpExpiresAt > Date.now());
                otpSendBtn.disabled = !emailOk || otpSending || timerActive;
            }

            function isAllowedEmail(email) {
                return /@(?:my\.)?cspc\.edu\.ph$/i.test((email || '').trim());
            }

            function updateOtpTimer() {
                if (!otpTimerEl || !otpExpiresAt) {
                    return;
                }

                var remainingMs = otpExpiresAt - Date.now();
                if (remainingMs <= 0) {
                    otpExpiresAt = null;
                    otpSentOnce = false;
                    otpTimerEl.style.display = '';
                    otpTimerEl.textContent = 'OTP expired. Please click "Send OTP" again.';
                    if (otpCountdown) {
                        window.clearInterval(otpCountdown);
                        otpCountdown = null;
                    }
                    refreshSendOtpButton();
                    refreshRegisterButton();
                    return;
                }

                var totalSeconds = Math.ceil(remainingMs / 1000);
                var minutes = Math.floor(totalSeconds / 60);
                var seconds = totalSeconds % 60;
                otpTimerEl.style.display = '';
                otpTimerEl.textContent = 'OTP expires in ' + minutes + ':' + String(seconds).padStart(2, '0') + '.';
                refreshSendOtpButton();
            }

            function startOtpTimer(minutes) {
                otpExpiresAt = Date.now() + (minutes * 60 * 1000);
                if (otpCountdown) {
                    window.clearInterval(otpCountdown);
                }
                updateOtpTimer();
                otpCountdown = window.setInterval(updateOtpTimer, 1000);
                refreshSendOtpButton();
            }

            function refreshEmailState() {
                var v = (emailEl && emailEl.value) ? (emailEl.value || '').trim().toLowerCase() : '';
                var allowed = !!v && isAllowedEmail(v);
                if (emailOk !== allowed) {
                    emailOk = allowed;
                    resetOtpStep();
                }

                if (!v) {
                    setStatus('', '');
                } else if (allowed) {
                    setStatus('CSPC email accepted. Fill up the form, then click Register to send OTP.', 'ok');
                } else {
                    setStatus('Only @my.cspc.edu.ph or @cspc.edu.ph emails are allowed.', 'err');
                }

                refreshSendOtpButton();
                refreshRegisterButton();
            }

            // Run validation after the user pauses typing.
            var emailDebounce = null;
            emailEl && emailEl.addEventListener('input', function () {
                if (emailDebounce) {
                    window.clearTimeout(emailDebounce);
                }
                emailDebounce = window.setTimeout(function () {
                    emailDebounce = null;
                    refreshEmailState();
                }, 450);
            });
            fullNameEl && fullNameEl.addEventListener('input', refreshRegisterButton);
            collegeEl && collegeEl.addEventListener('change', refreshRegisterButton);
            studentIdEl && studentIdEl.addEventListener('input', refreshRegisterButton);

            otpCodeEl && otpCodeEl.addEventListener('input', function () {
                otpStepActive = true;
                refreshRegisterButton();
            });

            refreshEmailState();

            function csrf() {
                var meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.getAttribute('content') : '';
            }

            function postJson(url, payload) {
                return fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(payload || {})
                }).then(function (r) {
                    return r.text().then(function (txt) {
                        var j = {};
                        try { j = txt ? JSON.parse(txt) : {}; } catch (e) { j = {}; }
                        if (!r.ok) {
                            var msg = (j && (j.message || (j.errors && (j.errors.email || j.errors.code)))) || 'Request failed.';
                            throw new Error(Array.isArray(msg) ? msg[0] : msg);
                        }
                        return j && Object.keys(j).length ? j : {};
                    });
                });
            }

            function sendOtpForEmail(email) {
                if (!email) return Promise.reject(new Error('Email is required.'));
                otpSending = true;
                refreshSendOtpButton();
                setOtpStatus('Sending OTP…', 'warn');
                return postJson("{{ route('enrollment.otp.send') }}", { email: email })
                    .then(function () {
                        otpSentOnce = true;
                        otpStepActive = true;
                        startOtpTimer(5);
                        setOtpStatus('OTP sent. Enter the code, then click Complete Registration.', 'ok');
                        otpSending = false;
                        refreshSendOtpButton();
                        refreshRegisterButton();
                        otpCodeEl && otpCodeEl.focus();
                    })
                    .catch(function (e) {
                        otpSending = false;
                        refreshSendOtpButton();
                        refreshRegisterButton();
                        throw e;
                    });
            }

            otpSendBtn && otpSendBtn.addEventListener('click', function () {
                var email = (emailEl.value || '').trim().toLowerCase();
                if (!email) return;
                sendOtpForEmail(email).catch(function (e) {
                    setOtpStatus(e.message || 'Could not send OTP.', 'err');
                });
            });

            // Step 1: click Register -> auto send OTP and show OTP step.
            // Step 2: enter OTP -> click Complete Registration -> submit form (server verifies OTP).
            formEl && formEl.addEventListener('submit', function (e) {
                if (!emailOk) {
                    return;
                }

                // If OTP hasn't been sent yet, convert this submit into "send OTP + show OTP step".
                if (!otpSentOnce) {
                    e.preventDefault();
                    if (otpSending) {
                        return;
                    }
                    if (otpBox) otpBox.style.display = '';
                    otpStepActive = true;
                    refreshRegisterButton();

                    var email = (emailEl.value || '').trim().toLowerCase();
                    sendOtpForEmail(email).catch(function (err) {
                        setOtpStatus(err.message || 'Could not send OTP.', 'err');
                    });
                    return;
                }

                if (otpExpiresAt && otpExpiresAt <= Date.now()) {
                    e.preventDefault();
                    otpSentOnce = false;
                    setOtpStatus('OTP expired. Click "Resend OTP" to get a new code.', 'err');
                    refreshSendOtpButton();
                    refreshRegisterButton();
                    return;
                }

                // If user clicked submit but OTP isn't complete, stay on OTP step.
                if (!canSubmitRegistration()) {
                    e.preventDefault();
                    if (otpBox) otpBox.style.display = '';
                    setOtpStatus('Please enter the 6-digit OTP code, then click Complete Registration.', 'warn');
                    otpCodeEl && otpCodeEl.focus();
                    refreshRegisterButton();
                    return;
                }

                // Final step: verify OTP via AJAX first.
                // If wrong, do NOT refresh the page (keep entered values + selected files).
                e.preventDefault();
                var email = (emailEl.value || '').trim().toLowerCase();
                var code = (otpCodeEl.value || '').trim();
                otpSending = true;
                refreshSendOtpButton();
                if (registerBtn) registerBtn.disabled = true;
                setOtpStatus('Verifying OTP…', 'warn');
                postJson("{{ route('enrollment.otp.verify') }}", { email: email, code: code })
                    .then(function () {
                        setOtpStatus('OTP verified. Completing registration…', 'ok');
                        formEl.submit(); // now submit for real
                    })
                    .catch(function (err) {
                        otpSending = false;
                        refreshSendOtpButton();
                        // Wrong OTP should be a warning (don’t scare users with a red error).
                        setOtpStatus(err.message || 'Invalid OTP. Please try again.', 'warn');
                        refreshRegisterButton();
                    });
            });
        })();
    </script>
</x-guest-layout>
