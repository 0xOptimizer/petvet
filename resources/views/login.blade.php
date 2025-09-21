<!DOCTYPE html>

<html>
<head>
    @include('components.header')
</head>
<style>


</style>
<body>
    <div class="phone-container">
        <div class="group-container" data-group="main">
            <div class="text-center mb-5">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo img-fluid mx-auto d-block">
                <h2 class="animate__animated animate__fadeInDown animate__durationExcluded" style="margin-top: -10px;">Pet Vet Superapp</h2>
                <p class="text-muted fs-6 animate__animated animate__fadeIn animate__delay-1s animate__durationExcluded">Where pets, care, and connections come together.</p>
            </div>
            <form>
                <div class="d-grid gap-2 mb-3">
                    <button class="group-navigate-btn btn btn-primary btn-lg" type="button" data-group="login"><span style="font-size: 16px;">Log In</span></button>
                </div>
                <div class="d-grid gap-2">
                    <button class="group-navigate-btn btn btn-outline-primary btn-lg" type="button" data-group="register"><span style="font-size: 16px;">Create Account</span></button>
                </div>
            </form>
        </div>
        <div class="group-container" data-group="login" style="display: none;">
            <div class="mb-5">
                <button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <h4 class="text-center mt-5"><span class="text-gradient-primary">Welcome Back</span></h4>
            </div>
            <form>
                <div class="form-floating mb-3">
                    <input type="email" id="login-email" class="form-control">
                    <label for="form-email">Email</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" id="login-password" class="form-control">
                    <label>Password</label>
                </div>
                <a href="#" class="unavailable-btn small d-block" style="margin-top: -20px; margin-bottom: 30px;">Forgot password?</a>
                <div class="d-grid gap-2 mb-3">
                    <button class="login-btn btn btn-primary btn-lg" type="submit">Log In</button>
                </div>

                <div class="text-center mt-4">
                    <div class="unavailable-btn form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                </div>
            </form>
        </div>
        <div class="group-container" data-group="register" style="display: none;">
            <div class="mb-5">
                <button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <h4 class="text-center"><span class="text-gradient-primary">Create Account</span></h4>
            </div>
            <form id="registrationForm" autocomplete="off">
                <!-- Name Fields -->
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="register-display_name" name="register-display_name" required>
                            <label for="register-display_name">Display Name</label>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="register-email" name="register-email" autocomplete="new-email" required>
                            <label for="register-email">Email</label>
                        </div>
                    </div>
                </div>
                
                <!-- Address Field -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="register-address" name="register-address" required>
                    <label for="register-address">Address</label>
                </div>

                <!-- Password Fields -->
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="register-password" name="register-password" autocomplete="new-password" required>
                    <label for="register-password">Password</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="register-confirm_password" name="register-confirm_password" required>
                    <label for="register-confirm_password">Confirm Password</label>
                    <div class="invalid-feedback" id="passwordError">Passwords do not match</div>
                </div>

                <!-- User Type -->
                <div class="form-floating mb-4">
                    <select class="form-control" name="register-user_type" id="register-user_type">
                        <option value="user">User (Pet creation, inquire to schedules, marketplace, stud)</option>
                        <option value="veterinary">Veterinary (Vet profile, assign schedule)</option>
                        <option value="admin">Admin (Website dashboard, overview of everything)</option>
                    </select>
                    <label for="register-user_type">Role (DEV ONLY)</label>
                </div>

                <!-- Submit Button -->
                <div class="d-grid gap-2 mb-3">
                    <button class="register-btn btn btn-primary btn-lg" type="submit">Register</button>
                </div>
            </form>
        </div>
    </div>
</body>
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$(document).ready(function() {
    $('.login-btn').on('click', function(e) {
        e.preventDefault();
        const _this = this;

        $(_this).attr('disabled', true).html('<i class="spinner-border spinner-border-sm"></i>');

        $.ajax({
            url: '/login',
            type: 'POST',
            data: {
                email: $('#login-email').val(),
                password: $('#login-password').val()
            },
            success: function() {
                window.location.href = '/portal';
            },
            error: function(jqXHR) {
                const response = jqXHR.responseJSON || {};
                const message = response.message || 'Login failed. Please try again.';
                sweetAlertStatusMessage(message, 'error');
                $(_this).attr('disabled', false).html('Log In');
            }
        });
    });

    $('.register-btn').on('click', function(e) {
        e.preventDefault();
        const _this = this;

        $(_this).attr('disabled', true).html('<i class="spinner-border spinner-border-sm"></i>');

        $.ajax({
            url: '/register',
            type: 'POST',
            data: {
                display_name: $('#register-display_name').val(),
                email: $('#register-email').val(),
                address: $('#register-address').val(),
                password: $('#register-password').val(),
                password_confirmation: $('#register-confirm_password').val(),
                user_type: $('#register-user_type').val(),
            },
            success: function() {
                sweetAlertStatusMessage('Registered successfully! Logging in.', 'success');
                setTimeout(function() {
                    window.location.href = '/portal';
                }, 1000);
            },
            error: function(jqXHR) {
                const response = jqXHR.responseJSON || {};
                const message = response.message || 'Registration failed. Please try again.';
                sweetAlertStatusMessage(message, 'error');
                $(_this).attr('disabled', false).html('Register');
            }
        });
    });

    $('#register-password, #register-confirm_password').on('keyup', function() {
        const password = $('#register-password').val();
        const confirmPassword = $('#register-confirm_password').val();

        if (password !== confirmPassword) {
            $('#register-confirm_password').addClass('is-invalid');
            $('#passwordError').show();
            $('.register-btn').prop('disabled', true);
        } else {
            $('#register-confirm_password').removeClass('is-invalid');
            $('#passwordError').hide();
            $('.register-btn').prop('disabled', false);
        }
    });
});
</script>
</html>