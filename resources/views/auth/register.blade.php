@extends('frontend.layouts.master')

@section('title', 'Register')

@push('frontend_style')
    @include('frontend.pages.common.style')
@endpush

@section('frontend_content')
    <x-frontend.pages.common.breadcrumb :title="'Sign Up'" :breadcrumb="[['name' => 'Home', 'url' => route('home')], ['name' => 'Register', 'url' => '#']]" />

    <div class="loginarea sp_top_100 sp_bottom_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-md-8 offset-md-2" data-aos="fade-up">
                    <div class="loginarea__wraper">
                        <div class="login__heading">
                            <h5 class="login__title">Sign Up</h5>
                            <p class="login__description">Already have an account? <a href="{{ route('login') }}">Log In</a>
                            </p>
                        </div>

                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="login__form">
                                        <label class="form__label" for="name">Name</label>
                                        <input class="common__login__input @error('name') is-invalid @enderror"
                                            type="text" name="name" id="name" value="{{ old('name') }}"
                                            placeholder="Your name" required autofocus autocomplete="name">
                                        @error('name')
                                            <span class="invalid-feedback d-block"
                                                role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="login__form">
                                        <label class="form__label" for="phone">Phone</label>
                                        <input class="common__login__input @error('phone') is-invalid @enderror"
                                            type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                            placeholder="Your phone number" required autocomplete="tel">
                                        @error('phone')
                                            <span class="invalid-feedback d-block"
                                                role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="login__form">
                                        <label class="form__label" for="email">Email</label>
                                        <input class="common__login__input @error('email') is-invalid @enderror"
                                            type="email" name="email" id="email" value="{{ old('email') }}"
                                            placeholder="Your email" required autocomplete="email">
                                        @error('email')
                                            <span class="invalid-feedback d-block"
                                                role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="login__form">
                                        <label class="form__label" for="password">Password</label>
                                            <div class="position-relative">
                                                <input class="common__login__input @error('password') is-invalid @enderror" style="padding-right: 55px;" type="password" name="password" id="password" placeholder="Password" required autocomplete="new-password">
                                                <button type="button" data-password-toggle="password" aria-label="Show password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 2; border: 0; background: transparent; padding: 8px; color: inherit;"><i class="icofont-eye-alt" aria-hidden="true"></i></button>
                                            </div>
                                        @error('password')
                                            <span class="invalid-feedback d-block"
                                                role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="login__form">
                                        <label class="form__label" for="password_confirmation">Confirm Password</label>
                                            <div class="position-relative">
                                                <input class="common__login__input" style="padding-right: 55px;" type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm password" required autocomplete="new-password">
                                                <button type="button" data-password-toggle="password_confirmation" aria-label="Show confirmed password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 2; border: 0; background: transparent; padding: 8px; color: inherit;"><i class="icofont-eye-alt" aria-hidden="true"></i></button>
                                            </div>
                                    </div>
                                </div>
                            </div>

                            @php
                                $num1 = rand(1, 9);
                                $num2 = rand(1, 9);
                                session(['captcha_result' => $num1 + $num2]);
                            @endphp
                            <div class="login__form">
                                <label class="form__label" for="captcha">Security check</label>
                                <input class="common__login__input @error('captcha') is-invalid @enderror" type="number"
                                    name="captcha" id="captcha"
                                    placeholder="Solve this: {{ $num1 }} + {{ $num2 }} = ?" required
                                    inputmode="numeric">
                                @error('captcha')
                                    <span class="invalid-feedback d-block"
                                        role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="login__form">
                                <div class="form__check">
                                    <input id="terms" name="terms" type="checkbox" value="1"
                                        {{ old('terms') ? 'checked' : '' }} required>
                                    <label for="terms">I agree with the Terms and Privacy Policy</label>
                                </div>
                            </div>
                            <div class="login__button">
                                <button class="default__button" type="submit">Register</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="login__shape__img educationarea__shape_image">
                <img loading="lazy" class="hero__shape hero__shape__1" src="{{ asset('img/education/hero_shape2.png') }}"
                    alt="">
                <img loading="lazy" class="hero__shape hero__shape__2"
                    src="{{ asset('img/education/hero_shape3.png') }}" alt="">
                <img loading="lazy" class="hero__shape hero__shape__3"
                    src="{{ asset('img/education/hero_shape4.png') }}" alt="">
                <img loading="lazy" class="hero__shape hero__shape__4"
                    src="{{ asset('img/education/hero_shape5.png') }}" alt="">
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
