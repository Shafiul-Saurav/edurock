@extends('frontend.layouts.master')

@section('title', 'Login')

@push('frontend_style')
    @include('frontend.pages.common.style')
@endpush

@section('frontend_content')
        <x-frontend.pages.common.breadcrumb :title="'Sign In'" :breadcrumb="[['name' => 'Home', 'url' => route('home')], ['name' => 'Login', 'url' => '#']]" />

        <div class="loginarea sp_top_100 sp_bottom_100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-md-8 offset-md-2" data-aos="fade-up">
                        <div class="loginarea__wraper">
                            <div class="login__heading">
                                <h5 class="login__title">Login</h5>
                                <p class="login__description">Don't have an account yet? <a href="{{ route('register') }}">Sign up for free</a></p>
                            </div>

                            <form action="{{ route('login') }}" method="POST">
                                @csrf
                                <div class="login__form">
                                    <label class="form__label" for="email">Username or email</label>
                                    <input class="common__login__input @error('email') is-invalid @enderror" type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Your username or email" required autofocus autocomplete="username">
                                    @error('email')
                                        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="login__form">
                                    <label class="form__label" for="password">Password</label>
                                    <div class="position-relative">
                                        <input class="common__login__input @error('password') is-invalid @enderror" style="padding-right: 55px;" type="password" name="password" id="password" placeholder="Password" required autocomplete="current-password">
                                        <button type="button" data-password-toggle="password" aria-label="Show password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 2; border: 0; background: transparent; padding: 8px; color: inherit;"><i class="icofont-eye-alt" aria-hidden="true"></i></button>
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                @php
                                    $num1 = rand(1, 9);
                                    $num2 = rand(1, 9);
                                    session(['captcha_result' => $num1 + $num2]);
                                @endphp
                                <div class="login__form">
                                    <label class="form__label" for="captcha">Security check</label>
                                    <input class="common__login__input @error('captcha') is-invalid @enderror" type="number" name="captcha" id="captcha" placeholder="Solve this: {{ $num1 }} + {{ $num2 }} = ?" required inputmode="numeric">
                                    @error('captcha')
                                        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="login__form d-flex justify-content-between flex-wrap gap-2">
                                    <div class="form__check">
                                        <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                                        <label for="remember">Remember me</label>
                                    </div>
                                    @if (Route::has('password.request'))
                                        <div class="text-end login__form__link">
                                            <a href="{{ route('password.request') }}">Forgot your password?</a>
                                        </div>
                                    @endif
                                </div>
                                <div class="login__button">
                                    <button class="default__button w-100" type="submit">Log In</button>
                                </div>
                            </form>

                            <div class="login__social__option">
                                <p>or Log-in with</p>
                                <ul class="login__social__btn">
                                    <li><a class="default__button login__button__1" href="{{ route('login.provider', ['provider' => 'facebook']) }}"><i class="icofont-facebook"></i> Facebook</a></li>
                                    <li><a class="default__button" href="{{ route('login.provider', ['provider' => 'google']) }}"><i class="icofont-google-plus"></i> Google</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="login__shape__img educationarea__shape_image">
                    <img loading="lazy" class="hero__shape hero__shape__1" src="{{ asset('img/education/hero_shape2.png') }}" alt="">
                    <img loading="lazy" class="hero__shape hero__shape__2" src="{{ asset('img/education/hero_shape3.png') }}" alt="">
                    <img loading="lazy" class="hero__shape hero__shape__3" src="{{ asset('img/education/hero_shape4.png') }}" alt="">
                    <img loading="lazy" class="hero__shape hero__shape__4" src="{{ asset('img/education/hero_shape5.png') }}" alt="">
                </div>
            </div>
        </div>
@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.passwordToggle);
                var icon = button.querySelector('i');
                var isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('icofont-eye-alt', !isPassword);
                icon.classList.toggle('icofont-eye-blocked', isPassword);
                button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
@endpush
