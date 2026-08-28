@php
    $headerProfileImage = auth()->user()?->profile?->profileImage?->profile_image;

    $headerCategories = \App\Models\Category::where('is_active', 1)
        ->with([
            'subcategories' => function ($q) {
                $q->where('is_active', 1);
            },
        ])
        ->orderBy('name')
        ->get();
@endphp
<header>
    <div class="headerarea headerarea__2 header__sticky header__area">
        <div class="container desktop__menu__wrapper">
            <div class="row">
                <div class="col-xl-2 col-lg-2 col-md-6">
                    <div class="headerarea__left">
                        <div class="headerarea__left__logo">

                            <a href="{{ route('home') }}"><img loading="lazy"
                                    src="{{ asset('assets/frontend') }}/img/logo/logo_1.png" alt="logo"></a>
                        </div>

                    </div>
                </div>
                <div class="col-xl-7 col-lg-7 main_menu_wrap">
                    <div class="headerarea__main__menu">
                        <nav>
                            <ul>
                                <li class="mega__menu position-static">
                                    <a class="headerarea__has__dropdown" href="{{ route('home') }}">Home</a>
                                </li>

                                <li class="mega__menu position-static">
                                    <a class="headerarea__has__dropdown" href="{{ route('about') }}">About</a>

                                </li>

                                <li><a class="headerarea__has__dropdown" href="{{ route('courses') }}">Courses
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu headerarea__submenu--third--wrap">
                                        @if ($headerCategories && $headerCategories->count())
                                            @foreach ($headerCategories as $hcat)
                                                @if ($hcat->subcategories && $hcat->subcategories->count())
                                                    <li><a href="{{ route('category.courses', $hcat->id) }}">{{ $hcat->name }}
                                                            <i class="icofont-rounded-right"></i></a>

                                                        <ul class="headerarea__submenu--third">
                                                            @foreach ($hcat->subcategories as $hsub)
                                                                <li><a
                                                                        href="{{ route('subcategory.courses', $hsub->id) }}">{{ $hsub->name }}</a>
                                                                </li>
                                                            @endforeach
                                                        </ul>

                                                    </li>
                                                @else
                                                    <li><a
                                                            href="{{ route('category.courses', $hcat->id) }}">{{ $hcat->name }}</a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        @else
                                            <li><a href="{{ route('courses') }}">All Courses</a></li>
                                        @endif
                                    </ul>
                                </li>

                                <li><a class="headerarea__has__dropdown"
                                        href="dashboard/instructor-dashboard.html">Dashboard
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu headerarea__submenu--third--wrap">
                                        <li><a href="../admin-dashboard.html">Admin <i
                                                    class="icofont-rounded-right"></i></a>

                                            <ul class="headerarea__submenu--third">
                                                <li><a href="dashboard/admin-dashboard.html">Admin
                                                        Dashboard</a></li>
                                                <li><a href="dashboard/admin-profile.html">Admin Profile</a>
                                                </li>
                                                <li><a href="dashboard/admin-message.html">Message</a></li>
                                                <li><a href="dashboard/admin-course.html">Courses</a></li>
                                                <li><a href="dashboard/admin-reviews.html">Review</a></li>
                                                <li><a href="dashboard/admin-quiz-attempts.html">Admin Quiz</a>
                                                </li>

                                                <li><a href="dashboard/admin-settings.html">Settings</a></li>
                                            </ul>

                                        </li>
                                        <li>
                                            <a href="dashboard/instructor-dashboard.html">Instructor <i
                                                    class="icofont-rounded-right"></i></a>
                                            <ul class="headerarea__submenu--third">
                                                <li><a href="dashboard/instructor-dashboard.html">Inst.
                                                        Dashboard</a></li>
                                                <li><a href="dashboard/instructor-profile.html">Inst.
                                                        Profile</a></li>
                                                <li><a href="dashboard/instructor-message.html">Message</a>
                                                </li>
                                                <li><a href="dashboard/instructor-wishlist.html">Wishlist</a>
                                                </li>
                                                <li><a href="dashboard/instructor-reviews.html">Review</a></li>
                                                <li><a href="dashboard/instructor-my-quiz-attempts.html">My
                                                        Quiz</a></li>
                                                <li><a href="dashboard/instructor-order-history.html">Order
                                                        History</a></li>
                                                <li><a href="dashboard/instructor-course.html">My Courses</a>
                                                </li>
                                                <li><a href="dashboard/instructor-announcments.html">Announcements</a>
                                                </li>
                                                <li><a href="dashboard/instructor-quiz-attempts.html">Quiz
                                                        Attempts</a></li>
                                                <li><a href="dashboard/instructor-assignments.html">Assignment</a>
                                                </li>
                                                <li><a href="dashboard/instructor-settings.html">Settings</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="dashboard/student-dashboard.html">Student <i
                                                    class="icofont-rounded-right"></i></a>
                                            <ul class="headerarea__submenu--third">
                                                <li><a href="dashboard/student-dashboard.html">Dashboard</a>
                                                </li>
                                                <li><a href="dashboard/student-profile.html">Profile</a></li>
                                                <li><a href="dashboard/student-message.html">Message</a></li>
                                                <li><a href="dashboard/student-enrolled-courses.html">Enrolled
                                                        Courses</a></li>
                                                <li><a href="dashboard/student-wishlist.html">Wishlist</a></li>
                                                <li><a href="dashboard/student-reviews.html">Review</a></li>
                                                <li><a href="dashboard/student-my-quiz-attempts.html">My
                                                        Quiz</a></li>
                                                <li><a href="dashboard/student-assignments.html">Assignment</a>
                                                </li>
                                                <li><a href="dashboard/student-settings.html">Settings</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>

                                <li><a class="headerarea__has__dropdown" href="ecommerce/shop.html">eCommerce
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu">
                                        <li><a href="ecommerce/shop.html">Shop<span class="mega__menu__label">Online
                                                    Store</span></a></li>
                                        <li><a href="ecommerce/product-details.html">Product Details</a></li>
                                        <li><a href="ecommerce/cart.html">Cart</a></li>
                                        <li><a href="ecommerce/checkout.html">Checkout</a></li>
                                        <li><a href="ecommerce/wishlist.html">Wishlist</a></li>
                                    </ul>
                                </li>


                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="headerarea__right">
                        <div class="header__cart">
                            <a href="#"> <i class="icofont-cart-alt"></i></a>
                            <div class="header__right__dropdown__wrapper">
                                <div class="header__right__dropdown__inner">
                                    <div class="single__header__right__dropdown">

                                        <div class="header__right__dropdown__img">
                                            <a href="#">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/grid/cart1.jpg"
                                                    alt="photo">
                                            </a>
                                        </div>
                                        <div class="header__right__dropdown__content">

                                            <a href="shop-product.html">Web Directory</a>
                                            <p>1 x <span class="price">$ 80.00</span></p>

                                        </div>
                                        <div class="header__right__dropdown__close">
                                            <a href="#"><i class="icofont-close-line"></i></a>
                                        </div>
                                    </div>

                                    <div class="single__header__right__dropdown">

                                        <div class="header__right__dropdown__img">
                                            <a href="#">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/grid/cart2.jpg"
                                                    alt="photo">
                                            </a>
                                        </div>
                                        <div class="header__right__dropdown__content">

                                            <a href="shop-product.html">Design Minois</a>
                                            <p>1 x <span class="price">$ 60.00</span></p>

                                        </div>
                                        <div class="header__right__dropdown__close">
                                            <a href="#"><i class="icofont-close-line"></i></a>
                                        </div>
                                    </div>

                                    <div class="single__header__right__dropdown">

                                        <div class="header__right__dropdown__img">
                                            <a href="#">
                                                <img loading="lazy"
                                                    src="{{ asset('assets/frontend') }}/img/grid/cart3.jpg"
                                                    alt="photo">
                                            </a>
                                        </div>
                                        <div class="header__right__dropdown__content">

                                            <a href="shop-product.html">Crash Course</a>
                                            <p>1 x <span class="price">$ 70.00</span></p>

                                        </div>
                                        <div class="header__right__dropdown__close">
                                            <a href="#"><i class="icofont-close-line"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <p class="dropdown__price">Total: <span>$1,100.00</span>
                                </p>
                                <div class="header__right__dropdown__button">
                                    <a href="ecommerce/cart.html" class="white__color">View Cart</a>
                                    <a href="ecommerce/checkout.html" class="blue__color">Checkout</a>
                                </div>
                            </div>
                        </div>

                        @guest('web')
                            <div class="headerarea__login">
                                <a href="{{ route('login') }}"><i class="icofont-user-alt-5"></i></a>
                            </div>
                            <div class="headerarea__button">
                                <a href="{{ route('register') }}">Get Start</a>
                            </div>
                        @endguest

                        @auth('web')
                            <div class="headerarea__login headerarea__profile">
                                <a href="{{ route('user.dashboard') }}">
                                    <img id="headerProfileImage"
                                        src="{{ $headerProfileImage ? asset($headerProfileImage) : asset('assets/frontend/img/testimonial/images.png') }}"
                                        alt="{{ auth()->user()->name ?? 'User' }}"
                                        style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;">
                                    <i class="icofont-rounded-down"></i>
                                </a>
                                <ul class="headerarea__profile__submenu">
                                    <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                                    <li><a href="{{ route('personal.setting') }}">Profile</a></li>
                                    <li><a href="{{ route('general.setting') }}">Settings</a></li>
                                    <li>
                                        <hr>
                                    </li>
                                    <li>
                                        <a href="#"
                                            onclick="event.preventDefault(); document.getElementById('frontendLogoutForm').submit();">
                                            Logout
                                        </a>
                                        <form action="{{ route('user.logout') }}" id="frontendLogoutForm" method="POST">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid mob_menu_wrapper">
            <div class="row align-items-center">
                <div class="col-6">
                    <div class="mobile-logo">
                        <a class="logo__dark" href="#"><img loading="lazy"
                                src="{{ asset('assets/frontend') }}/img/logo/logo_1.png" alt="logo"></a>
                    </div>
                </div>
                <div class="col-6">
                    <div class="header-right-wrap">

                        <div class="headerarea__right">

                            <div class="header__cart">
                                <a href="#"> <i class="icofont-cart-alt"></i></a>
                                <div class="header__right__dropdown__wrapper">
                                    <div class="header__right__dropdown__inner">
                                        <div class="single__header__right__dropdown">

                                            <div class="header__right__dropdown__img">
                                                <a href="#">
                                                    <img loading="lazy"
                                                        src="{{ asset('assets/frontend') }}/img/grid/cart1.jpg"
                                                        alt="photo">
                                                </a>
                                            </div>
                                            <div class="header__right__dropdown__content">

                                                <a href="shop-product.html">Web Directory</a>
                                                <p>1 x <span class="price">$ 80.00</span></p>

                                            </div>
                                            <div class="header__right__dropdown__close">
                                                <a href="#"><i class="icofont-close-line"></i></a>
                                            </div>
                                        </div>

                                        <div class="single__header__right__dropdown">

                                            <div class="header__right__dropdown__img">
                                                <a href="#">
                                                    <img loading="lazy"
                                                        src="{{ asset('assets/frontend') }}/img/grid/cart2.jpg"
                                                        alt="photo">
                                                </a>
                                            </div>
                                            <div class="header__right__dropdown__content">

                                                <a href="shop-product.html">Design Minois</a>
                                                <p>1 x <span class="price">$ 60.00</span></p>

                                            </div>
                                            <div class="header__right__dropdown__close">
                                                <a href="#"><i class="icofont-close-line"></i></a>
                                            </div>
                                        </div>

                                        <div class="single__header__right__dropdown">

                                            <div class="header__right__dropdown__img">
                                                <a href="#">
                                                    <img loading="lazy"
                                                        src="{{ asset('assets/frontend') }}/img/grid/cart3.jpg"
                                                        alt="photo">
                                                </a>
                                            </div>
                                            <div class="header__right__dropdown__content">

                                                <a href="shop-product.html">Crash Course</a>
                                                <p>1 x <span class="price">$ 70.00</span></p>

                                            </div>
                                            <div class="header__right__dropdown__close">
                                                <a href="#"><i class="icofont-close-line"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="dropdown__price">Total: <span>$1,100.00</span>
                                    </p>
                                    <div class="header__right__dropdown__button">
                                        <a href="#" class="white__color">VIEW
                                            CART</a>
                                        <a href="#" class="blue__color">CHECKOUT</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mobile-off-canvas">
                            <a class="mobile-aside-button" href="#"><i class="icofont-navigation-menu"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
