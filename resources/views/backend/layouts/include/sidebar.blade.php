<div class="sticky">
    <div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
    <div class="app-sidebar">
        <div class="side-header">
            <a class="header-brand1" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset($logo_fav->logo ?? null) }}" class="header-brand-img desktop-logo pt-0" alt="logo"
                    style="width: 100%; height: 60px;">
                <img src="{{ asset($logo_fav->logo ?? null) }}" class="header-brand-img light-logo1" alt="logo"
                    style="width: 100%; height: 60px;">
            </a><!-- LOGO -->
        </div>
        <div class="main-sidemenu">
            <div class="slide-left disabled" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z" />
                </svg>
            </div>
            <ul class="side-menu">
                <li>
                    <h3>Menu</h3>
                </li>
                <li class="slide">
                    <a class="side-menu__item has-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}"
                        data-bs-toggle="slide" href="{{ route('admin.dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon"
                            enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                            <path
                                d="M19.9794922,7.9521484l-6-5.2666016c-1.1339111-0.9902344-2.8250732-0.9902344-3.9589844,0l-6,5.2666016C3.3717041,8.5219116,2.9998169,9.3435669,3,10.2069702V19c0.0018311,1.6561279,1.3438721,2.9981689,3,3h2.5h7c0.0001831,0,0.0003662,0,0.0006104,0H18c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-8.7930298C21.0001831,9.3435669,20.6282959,8.5219116,19.9794922,7.9521484z M15,21H9v-6c0.0014038-1.1040039,0.8959961-1.9985962,2-2h2c1.1040039,0.0014038,1.9985962,0.8959961,2,2V21z M20,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2h-2v-6c-0.0018311-1.6561279-1.3438721-2.9981689-3-3h-2c-1.6561279,0.0018311-2.9981689,1.3438721-3,3v6H6c-1.1040039-0.0014038-1.9985962-0.8959961-2-2v-8.7930298C3.9997559,9.6313477,4.2478027,9.0836182,4.6806641,8.7041016l6-5.2666016C11.0455933,3.1174927,11.5146484,2.9414673,12,2.9423828c0.4853516-0.0009155,0.9544067,0.1751099,1.3193359,0.4951172l6,5.2665405C19.7521973,9.0835571,20.0002441,9.6313477,20,10.2069702V19z" />
                        </svg>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>
                <li>
                    <h3>Pages</h3>
                </li>
                @can('index-general-setting')
                    <li
                        class="slide {{ Request::routeIs('logo_fav.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('pages.index') ? 'is-expanded' : '' }} {{ Request::routeIs('breadcrumb.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('website_link.index') ? 'is-expanded' : '' }} {{ Request::routeIs('home_slider.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('copyright.index') ? 'is-expanded' : '' }} {{ Request::routeIs('homebanner.index') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item  {{ Request::routeIs('logo_fav.index') ? 'active' : '' }}
                    {{ Request::routeIs('pages.index') ? 'active' : '' }} {{ Request::routeIs('breadcrumb.index') ? 'active' : '' }}
                    {{ Request::routeIs('website_link.index') ? 'active' : '' }} {{ Request::routeIs('home_slider.index') ? 'active' : '' }}
                    {{ Request::routeIs('copyright.index') ? 'active' : '' }} {{ Request::routeIs('homebanner.index') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-screwdriver-wrench fa-fw"></i>
                            <span class="side-menu__label ms-3">General Setting</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-logo-fav')
                                <li><a href="{{ route('logo_fav.index') }}"
                                        class="slide-item {{ Request::routeIs('logo_fav.index') ? 'active' : '' }}">Logo &
                                        Favicon Setting</a></li>
                            @endcan

                            @can('index-page')
                                <li><a href="{{ route('pages.index') }}"
                                        class="slide-item {{ Request::routeIs('pages.index') ? 'active' : '' }}">Page
                                        Create</a></li>
                            @endcan
                            @can('index-banner')
                                <li><a href="{{ route('breadcrumb.index') }}"
                                        class="slide-item {{ Request::routeIs('breadcrumb.index') ? 'active' : '' }}">Breadcrumb/Banner
                                        Setting</a></li>
                            @endcan
                            @can('index-weblink')
                                <li><a href="{{ route('website_link.index') }}"
                                        class="slide-item {{ Request::routeIs('website_link.index') ? 'active' : '' }}">Website
                                        Link Setting</a></li>
                            @endcan
                            @can('index-home-slider')
                                <li><a href="{{ route('home_slider.index') }}"
                                        class="slide-item {{ Request::routeIs('home_slider.index') ? 'active' : '' }}">Home
                                        Slider Setting</a></li>
                            @endcan
                            @can('index-copyright')
                                <li><a href="{{ route('copyright.index') }}"
                                        class="slide-item {{ Request::routeIs('copyright.index') ? 'active' : '' }}">Copyright
                                        Setting</a></li>
                            @endcan
                            {{-- @can('index-homebanner') --}}
                            <li><a href="{{ route('homebanner.index') }}"
                                    class="slide-item {{ Request::routeIs('homebanner.index') ? 'active' : '' }}">Home
                                    Banner Setting</a></li>
                            {{-- @endcan --}}
                            <li>
                                <a class="slide-item {{ Request::routeIs('partners.index') ? 'active' : '' }}"
                                    href="{{ route('partners.index') }}">
                                    <i class="fa-solid fa-handshake fa-fw"></i>
                                    <span class="sidemenu-label ms-3">Partners</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan

                <li
                    class="slide {{ Request::routeIs('sslcommerz.index') ? 'is-expanded' : '' }} {{ Request::routeIs('shurjopay.index') ? 'is-expanded' : '' }}">
                    <a class="side-menu__item {{ Request::routeIs('sslcommerz.index') ? 'active' : '' }} {{ Request::routeIs('shurjopay.index') ? 'active' : '' }}"
                        data-bs-toggle="slide" href="#">
                        <i class="fa-solid fa-gear fa-fw"></i>
                        <span class="side-menu__label ms-3">Advanced Setting</span><i
                            class="fa-solid fa-angle-right"></i>
                    </a>
                    <ul class="slide-menu">
                        <li><a href="{{ route('sslcommerz.index') }}"
                                class="slide-item {{ Request::routeIs('sslcommerz.index') ? 'active' : '' }}">SSLCommerz
                                Configuration</a></li>
                        <li><a href="{{ route('shurjopay.index') }}"
                                class="slide-item {{ Request::routeIs('shurjopay.index') ? 'active' : '' }}">Shurjopay
                                Configuration</a></li>
                    </ul>
                </li>
                @can('index-module')
                    <li
                        class="slide {{ Request::routeIs('modules.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('modules.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('permissions.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('permissions.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('roles.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('roles.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('users.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('users.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('users.blocked') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('users.system-owner') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('users.student') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('users.teacher') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('modules.index') ? 'active' : '' }}
                        {{ Request::routeIs('modules.trash') ? 'active' : '' }}
                        {{ Request::routeIs('permissions.index') ? 'active' : '' }}
                        {{ Request::routeIs('permissions.trash') ? 'active' : '' }}
                        {{ Request::routeIs('roles.index') ? 'active' : '' }}
                        {{ Request::routeIs('roles.trash') ? 'active' : '' }}
                        {{ Request::routeIs('users.index') ? 'active' : '' }}
                        {{ Request::routeIs('users.trash') ? 'active' : '' }}
                        {{ Request::routeIs('users.blocked') ? 'active' : '' }}
                        {{ Request::routeIs('users.system-owner') ? 'active' : '' }}
                        {{ Request::routeIs('users.student') ? 'active' : '' }}
                        {{ Request::routeIs('users.teacher') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon"
                                enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                                <path
                                    d="M19,2H9C7.3438721,2.0018311,6.0018311,3.3438721,6,5v1H5C3.3438721,6.0018311,2.0018311,7.3438721,2,9v10c0.0018311,1.6561279,1.3438721,2.9981689,3,3h10c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-1h1c1.6561279-0.0018311,2.9981689-1.3438721,3-3V5C21.9981689,3.3438721,20.6561279,2.0018311,19,2z M17,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2H5c-1.1040039-0.0014038-1.9985962-0.8959961-2-2v-8h14V19z M17,10H3V9c0.0014038-1.1040039,0.8959961-1.9985962,2-2h10c1.1040039,0.0014038,1.9985962,0.8959961,2,2V10z M21,15c-0.0014038,1.1040039-0.8959961,1.9985962-2,2h-1V9c-0.0008545-0.7719116-0.3010864-1.4684448-0.7803345-2H21V15z M21,6H7V5c0.0014038-1.1040039,0.8959961-1.9985962,2-2h10c1.1040039,0.0014038,1.9985962,0.8959961,2,2V6z" />
                            </svg>
                            <span class="side-menu__label">Access Control</span><i class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-module')
                                <li
                                    class="sub-slide {{ Request::routeIs('modules.index') ? 'is-expanded' : '' }}
                            {{ Request::routeIs('modules.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('modules.index') ? 'active' : '' }}
                                {{ Request::routeIs('modules.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Module
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('modules.index') ? 'active' : '' }}"
                                                href="{{ route('modules.index') }}">List</a></li>
                                        @can('delete-module')
                                            <li><a class="sub-slide-item {{ Request::routeIs('modules.trash') ? 'active' : '' }}"
                                                    href="{{ route('modules.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-permission')
                                <li
                                    class="sub-slide {{ Request::routeIs('permissions.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('permissions.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('permissions.index') ? 'active' : '' }}
                        {{ Request::routeIs('permissions.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Permission
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('permissions.index') ? 'active' : '' }}"
                                                href="{{ route('permissions.index') }}">List</a></li>
                                        @can('delete-permission')
                                            <li><a class="sub-slide-item {{ Request::routeIs('permissions.trash') ? 'active' : '' }}"
                                                    href="{{ route('permissions.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-role')
                                <li
                                    class="sub-slide {{ Request::routeIs('roles.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('roles.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('roles.index') ? 'active' : '' }}
                        {{ Request::routeIs('roles.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Role
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('roles.index') ? 'active' : '' }}"
                                                href="{{ route('roles.index') }}">List</a></li>
                                        @can('delete-role')
                                            <li><a class="sub-slide-item {{ Request::routeIs('roles.trash') ? 'active' : '' }}"
                                                    href="{{ route('roles.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-user')
                                <li
                                    class="sub-slide {{ Request::routeIs('users.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('users.trash') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('users.blocked') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('users.system-owner') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('users.student') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('users.teacher') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('instructor-requests.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('users.index') ? 'active' : '' }}
                        {{ Request::routeIs('users.trash') ? 'active' : '' }}
                        {{ Request::routeIs('users.blocked') ? 'active' : '' }}
                        {{ Request::routeIs('users.system-owner') ? 'active' : '' }}
                        {{ Request::routeIs('users.student') ? 'active' : '' }}
                        {{ Request::routeIs('users.teacher') ? 'active' : '' }}
                        {{ Request::routeIs('instructor-requests.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">User
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('users.system-owner') ? 'active' : '' }}"
                                                href="{{ route('users.system-owner') }}">System Owner</a></li>
                                        <li><a class="sub-slide-item {{ Request::routeIs('users.index') ? 'active' : '' }}"
                                                href="{{ route('users.index') }}">All Users</a></li>
                                        <li><a class="sub-slide-item {{ Request::routeIs('users.student') ? 'active' : '' }}"
                                                href="{{ route('users.student') }}">All Students</a></li>
                                        <li><a class="sub-slide-item {{ Request::routeIs('users.teacher') ? 'active' : '' }}"
                                                href="{{ route('users.teacher') }}">All Teachers</a></li>
                                        <li><a class="sub-slide-item {{ Request::routeIs('instructor-requests.*') ? 'active' : '' }}"
                                                href="{{ route('instructor-requests.index') }}">Instructor Requests</a></li>
                                        @can('delete-user')
                                            <li><a class="sub-slide-item {{ Request::routeIs('users.trash') ? 'active' : '' }}"
                                                    href="{{ route('users.trash') }}">Trash</a></li>
                                        @endcan
                                        <li><a class="sub-slide-item {{ Request::routeIs('users.blocked') ? 'active' : '' }}"
                                                href="{{ route('users.blocked') }}">Blocked Users</a></li>
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('index-about')
                    <li class="slide {{ Request::routeIs('about.index') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('about.index') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-user-pen"></i>
                            <span class="side-menu__label ms-3">About Us</span><i class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            <li><a href="{{ route('about.index') }}"
                                    class="slide-item {{ Request::routeIs('about.index') ? 'active' : '' }}">About Us
                                    Settings</a></li>
                            <li><a href="{{ route('company_overview.index') }}"
                                    class="slide-item {{ Request::routeIs('company_overview.*') ? 'active' : '' }}">Company
                                    Overview</a></li>
                            <li><a href="{{ route('achievement_section.index') }}"
                                    class="slide-item {{ Request::routeIs('achievement_section.*') ? 'active' : '' }}">Achievement
                                    Section</a></li>
                            {{-- @can('index-impact') --}}
                            <li><a href="{{ route('impacts.index') }}"
                                    class="slide-item {{ Request::routeIs('impacts.*') ? 'active' : '' }}">Impacts</a>
                            </li>
                            {{-- @endcan --}}
                            <li><a href="{{ route('mission_vision.index') }}"
                                    class="slide-item {{ Request::routeIs('mission_vision.*') ? 'active' : '' }}">Mission
                                    & Vision</a></li>
                            <li><a href="{{ route('storyofgrowths.index') }}"
                                    class="slide-item {{ Request::routeIs('storyofgrowths.*') ? 'active' : '' }}">Story
                                    of Growth</a></li>
                            <li><a href="{{ route('corevalues.index') }}"
                                    class="slide-item {{ Request::routeIs('corevalues.*') ? 'active' : '' }}">Core
                                    Values</a></li>
                            <li><a href="{{ route('whychooseuses.index') }}"
                                    class="slide-item {{ Request::routeIs('whychooseuses.*') ? 'active' : '' }}">Why
                                    Choose Us</a></li>
                        </ul>
                    </li>
                @endcan
                @can('index-product')
                    <li
                        class="slide {{ Request::routeIs('product_categories.*', 'product_subcategories.*', 'products.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('product_categories.*', 'product_subcategories.*', 'products.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span class="side-menu__label ms-3">Product Management</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            {{-- @can('index-course-category') --}}
                            <li class="sub-slide {{ Request::routeIs('product_categories.*') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('product_categories.*') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span
                                        class="sub-side-menu__label">Category</span><i
                                        class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('product_categories.index') ? 'active' : '' }}"
                                            href="{{ route('product_categories.index') }}">List</a></li>
                                </ul>
                            </li>
                            {{-- @endcan --}}
                            {{-- @can('index-course-subcategory') --}}
                            <li class="sub-slide {{ Request::routeIs('product_subcategories.*') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('product_subcategories.*') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span
                                        class="sub-side-menu__label">Subcategory</span><i
                                        class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('product_subcategories.index') ? 'active' : '' }}"
                                            href="{{ route('product_subcategories.index') }}">List</a></li>
                                </ul>
                            </li>
                            {{-- @endcan --}}
                            <li class="sub-slide {{ Request::routeIs('products.*') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('products.*') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span
                                        class="sub-side-menu__label">Product</span><i
                                        class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('products.index') ? 'active' : '' }}"
                                            href="{{ route('products.index') }}">List</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                @endcan

                @canany(['index-course-category', 'index-course-subcategory', 'index-course-childcategory',
                    'index-course', 'index-instructor-commission'])
                    <li
                        class="slide {{ Request::routeIs('categories.*', 'subcategories.*', 'childcategories.*', 'courses.*', 'commissions.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('categories.*', 'subcategories.*', 'childcategories.*', 'courses.*', 'commissions.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            <span class="side-menu__label ms-3">Course Management</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-course-category')
                                <li class="sub-slide {{ Request::routeIs('categories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('categories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Category
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('categories.index') ? 'active' : '' }}"
                                                href="{{ route('categories.index') }}">List</a></li>
                                        @can('delete-course-category')
                                            <li><a class="sub-slide-item {{ Request::routeIs('categories.trash') ? 'active' : '' }}"
                                                    href="{{ route('categories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-course-subcategory')
                                <li class="sub-slide {{ Request::routeIs('subcategories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('subcategories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span
                                            class="sub-side-menu__label">Subcategory
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('subcategories.index') ? 'active' : '' }}"
                                                href="{{ route('subcategories.index') }}">List</a></li>
                                        @can('delete-course-subcategory')
                                            <li><a class="sub-slide-item {{ Request::routeIs('subcategories.trash') ? 'active' : '' }}"
                                                    href="{{ route('subcategories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            {{-- @can('index-course-childcategory')
                                <li class="sub-slide {{ Request::routeIs('childcategories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('childcategories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span
                                            class="sub-side-menu__label">Childcategory
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('childcategories.index') ? 'active' : '' }}"
                                                href="{{ route('childcategories.index') }}">List</a></li>
                                        @can('delete-course-childcategory')
                                            <li><a class="sub-slide-item {{ Request::routeIs('childcategories.trash') ? 'active' : '' }}"
                                                    href="{{ route('childcategories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan --}}

                            @can('index-course')
                                <li class="sub-slide {{ Request::routeIs('courses.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('courses.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Course
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('courses.index') ? 'active' : '' }}"
                                                href="{{ route('courses.index') }}">List</a></li>
                                        @can('delete-course')
                                            <li><a class="sub-slide-item {{ Request::routeIs('courses.trash') ? 'active' : '' }}"
                                                    href="{{ route('courses.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            {{-- @can('index-instructor-commission') --}}
                            <li class="sub-slide {{ Request::routeIs('commissions.*') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('commissions.*') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span
                                        class="sub-side-menu__label">Commission
                                        Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('commissions.index') ? 'active' : '' }}"
                                            href="{{ route('commissions.index') }}">List</a></li>
                                    @can('create-instructor-commission')
                                        <li><a class="sub-slide-item {{ Request::routeIs('commissions.create') ? 'active' : '' }}"
                                                href="{{ route('commissions.create') }}">Create</a></li>
                                    @endcan
                                </ul>
                            </li>
                            {{-- @endcan --}}
                            <li class="sub-slide {{ Request::routeIs('batches.*') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('batches.*') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span
                                        class="sub-side-menu__label">Batches</span><i
                                        class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('batches.index') ? 'active' : '' }}"
                                            href="{{ route('batches.index') }}">List</a></li>
                                    <li><a class="sub-slide-item {{ Request::routeIs('batches.create') ? 'active' : '' }}"
                                            href="{{ route('batches.create') }}">Create</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                @endcanany

                {{-- @canany(['index-exam-category', 'index-exam', 'index-question', 'index-results'])
                    <li
                        class="slide {{ Request::routeIs('exam_categories.*') || Request::routeIs('exams.*') || Request::routeIs('questions.*') || Request::routeIs('exam_results.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('exam_categories.*') || Request::routeIs('exams.*') || Request::routeIs('questions.*') || Request::routeIs('exam_results.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-file-signature"></i>
                            <span class="side-menu__label ms-3">Exam Management</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-exam-category')
                                <li class="sub-slide {{ Request::routeIs('exam_categories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('exam_categories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Category
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('exam_categories.index') ? 'active' : '' }}"
                                                href="{{ route('exam_categories.index') }}">List</a></li>
                                        @can('delete-exam-category')
                                            <li><a class="sub-slide-item {{ Request::routeIs('exam_categories.trash') ? 'active' : '' }}"
                                                    href="{{ route('exam_categories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-exam')
                                <li class="sub-slide {{ Request::routeIs('exams.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('exams.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Exam
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('exams.index') ? 'active' : '' }}"
                                                href="{{ route('exams.index') }}">List</a></li>
                                        @can('delete-exam')
                                            <li><a class="sub-slide-item {{ Request::routeIs('exams.trash') ? 'active' : '' }}"
                                                    href="{{ route('exams.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-question')
                                <li class="sub-slide {{ Request::routeIs('questions.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('questions.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Question
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('questions.index') && !request()->has('type') ? 'active' : '' }}"
                                                href="{{ route('questions.index') }}">List</a></li>
                                        <li><a class="sub-slide-item {{ Request::routeIs('questions.index') && request('type') == 'written' ? 'active' : '' }}"
                                                href="{{ route('questions.index', ['type' => 'written']) }}">Written
                                                Question</a></li>
                                        <li><a class="sub-slide-item {{ Request::routeIs('questions.index') && request('type') == 'mcq' ? 'active' : '' }}"
                                                href="{{ route('questions.index', ['type' => 'mcq']) }}">MCQ Question</a>
                                        </li>
                                        @can('create-question')
                                            <li><a class="sub-slide-item {{ Request::routeIs('questions.csv.import') ? 'active' : '' }}"
                                                    href="{{ route('questions.csv.import') }}">CSV Upload</a></li>
                                        @endcan
                                        @can('delete-question')
                                            <li><a class="sub-slide-item {{ Request::routeIs('questions.trash') ? 'active' : '' }}"
                                                    href="{{ route('questions.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-results')
                                <li class="sub-slide {{ Request::routeIs('exam_results.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('exam_results.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Results
                                            Management</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('exam_results.index') ? 'active' : '' }}"
                                                href="{{ route('exam_results.index') }}">All Results</a></li>
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany --}}

                {{-- @canany(['index-book-category', 'index-book-subcategory', 'index-book'])
                    <li
                        class="slide {{ Request::routeIs('book_categories.*', 'book_subcategories.*', 'books.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('book_categories.*', 'book_subcategories.*', 'books.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-book"></i>
                            <span class="side-menu__label ms-3">Book Management</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-book-category')
                                <li class="sub-slide {{ Request::routeIs('book_categories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('book_categories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Category
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('book_categories.index') ? 'active' : '' }}"
                                                href="{{ route('book_categories.index') }}">List</a></li>
                                        @can('delete-book-category')
                                            <li><a class="sub-slide-item {{ Request::routeIs('book_categories.trash') ? 'active' : '' }}"
                                                    href="{{ route('book_categories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-book-subcategory')
                                <li class="sub-slide {{ Request::routeIs('book_subcategories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('book_subcategories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span
                                            class="sub-side-menu__label">Subcategory
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('book_subcategories.index') ? 'active' : '' }}"
                                                href="{{ route('book_subcategories.index') }}">List</a></li>
                                        @can('delete-book-subcategory')
                                            <li><a class="sub-slide-item {{ Request::routeIs('book_subcategories.trash') ? 'active' : '' }}"
                                                    href="{{ route('book_subcategories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-book')
                                <li class="sub-slide {{ Request::routeIs('books.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('books.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Book
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('books.index') ? 'active' : '' }}"
                                                href="{{ route('books.index') }}">List</a></li>
                                        @can('delete-book')
                                            <li><a class="sub-slide-item {{ Request::routeIs('books.trash') ? 'active' : '' }}"
                                                    href="{{ route('books.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany --}}

                @can('index-award')
                    {{-- <li class="slide {{ Request::routeIs('awards.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('awards.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-award"></i>
                            <span class="side-menu__label ms-3">Award Management</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            <li class="sub-slide {{ Request::routeIs('awards.*') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('awards.*') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Award
                                        Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('awards.index') ? 'active' : '' }}"
                                            href="{{ route('awards.index') }}">List</a></li>
                                    @can('delete-award')
                                        <li><a class="sub-slide-item {{ Request::routeIs('awards.trash') ? 'active' : '' }}"
                                                href="{{ route('awards.trash') }}">Trash</a></li>
                                    @endcan
                                </ul>
                            </li>
                        </ul>
                    </li> --}}
                @endcan
                {{-- @canany(['index-pdf-book-category', 'index-pdf-book-subcategory', 'index-pdf-book'])
                    <li
                        class="slide {{ Request::routeIs('pdf_book_categories.*') || Request::routeIs('pdf_book_subcategories.*') || Request::routeIs('pdf_books.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('pdf_book_categories.*') || Request::routeIs('pdf_book_subcategories.*') || Request::routeIs('pdf_books.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span class="side-menu__label ms-3">PDF Book Management</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-pdf-book-category')
                                <li class="sub-slide {{ Request::routeIs('pdf_book_categories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('pdf_book_categories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Category
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('pdf_book_categories.index') ? 'active' : '' }}"
                                                href="{{ route('pdf_book_categories.index') }}">List</a></li>
                                        @can('delete-pdf-book-category')
                                            <li><a class="sub-slide-item {{ Request::routeIs('pdf_book_categories.trash') ? 'active' : '' }}"
                                                    href="{{ route('pdf_book_categories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-pdf-book-subcategory')
                                <li
                                    class="sub-slide {{ Request::routeIs('pdf_book_subcategories.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('pdf_book_subcategories.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span
                                            class="sub-side-menu__label">Subcategory
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('pdf_book_subcategories.index') ? 'active' : '' }}"
                                                href="{{ route('pdf_book_subcategories.index') }}">List</a></li>
                                        @can('delete-pdf-book-subcategory')
                                            <li><a class="sub-slide-item {{ Request::routeIs('pdf_book_subcategories.trash') ? 'active' : '' }}"
                                                    href="{{ route('pdf_book_subcategories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-pdf-book')
                                <li class="sub-slide {{ Request::routeIs('pdf_books.*') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('pdf_books.*') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">PDF Book
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('pdf_books.index') ? 'active' : '' }}"
                                                href="{{ route('pdf_books.index') }}">List</a></li>
                                        @can('delete-pdf-book')
                                            <li><a class="sub-slide-item {{ Request::routeIs('pdf_books.trash') ? 'active' : '' }}"
                                                    href="{{ route('pdf_books.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany --}}

                @canany(['index-course-order', 'create-course-order', 'index-book-order', 'index-pdf-book-order'])
                    <li
                        class="slide {{ Request::routeIs('orders.course_enrollment*') ? 'is-expanded' : '' }} {{ Request::routeIs('orders.bookorders*') ? 'is-expanded' : '' }} {{ Request::routeIs('orders.pdfbookorders*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('orders.course_enrollment*') ? 'active' : '' }} {{ Request::routeIs('orders.bookorders*') ? 'active' : '' }} {{ Request::routeIs('orders.pdfbookorders*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-graduation-cap fa-fw"></i>
                            <span class="side-menu__label ms-3">Enrollment</span><i class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-course-order')
                                <li><a href="{{ route('orders.course_enrollment.live') }}"
                                        class="slide-item {{ Request::routeIs('orders.course_enrollment.live') ? 'active' : '' }}">Live
                                        Course
                                        Enrollment</a>
                                </li>
                                <li><a href="{{ route('orders.course_enrollment.recorded') }}"
                                        class="slide-item {{ Request::routeIs('orders.course_enrollment.recorded') ? 'active' : '' }}">Recorded
                                        Course
                                        Enrollment</a>
                                </li>
                                <li><a href="{{ route('orders.course_enrollment') }}"
                                        class="slide-item {{ Request::routeIs('orders.course_enrollment') ? 'active' : '' }}">All
                                        Course
                                        Enrollment</a>
                                </li>
                            @endcan
                            @can('create-course-order')
                                <li><a href="{{ route('orders.course_enrollment.manual') }}"
                                        class="slide-item {{ Request::routeIs('orders.course_enrollment.manual') ? 'active' : '' }}">Manual
                                        Enrollment</a>
                                </li>
                            @endcan
                            {{-- @can('index-book-order')
                                <li><a href="{{ route('orders.bookorders') }}"
                                        class="slide-item {{ Request::routeIs('orders.bookorders*') ? 'active' : '' }}">Book
                                        Order</a>
                                </li>
                            @endcan
                            @can('index-pdf-book-order')
                                <li><a href="{{ route('orders.pdfbookorders') }}"
                                        class="slide-item {{ Request::routeIs('orders.pdfbookorders*') ? 'active' : '' }}">PDF
                                        Book Order</a>
                                </li>
                            @endcan --}}
                        </ul>
                    </li>
                @endcanany

                @can('index-certificate')
                    <li class="slide {{ Request::routeIs('certificates.*') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('certificates.*') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-certificate"></i>
                            <span class="side-menu__label ms-3">Certificate Requests</span><i
                                class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            <li><a href="{{ route('certificates.index') }}"
                                    class="slide-item {{ Request::routeIs('certificates.index') ? 'active' : '' }}">List</a>
                            </li>
                        </ul>
                    </li>
                @endcan

                @can('index-coupon')
                    {{-- <li
                        class="slide {{ Request::routeIs('coupons.index') ? 'is-expanded' : '' }} {{ Request::routeIs('coupons.trash') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('coupons.index') ? 'active' : '' }} {{ Request::routeIs('coupons.trash') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-ticket fa-fw"></i>
                            <span class="side-menu__label ms-3">Coupon Management</span><i
                                class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            @can('index-coupon')
                                <li><a href="{{ route('coupons.index') }}"
                                        class="slide-item {{ Request::routeIs('coupons.index') ? 'active' : '' }}">List</a>
                                </li>
                            @endcan
                            @can('delete-coupon')
                                <li><a href="{{ route('coupons.trash') }}"
                                        class="slide-item {{ Request::routeIs('coupons.trash') ? 'active' : '' }}">Trash</a>
                                </li>
                            @endcan
                        </ul>
                    </li> --}}
                @endcan
                @can('index-service')
                    <li
                        class="slide {{ Request::routeIs('services.index', 'servicetwocategories.index', 'servicetwos.index', 'howweworks.index', 'whatyougets.index') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('services.index', 'servicetwocategories.index', 'servicetwos.index', 'howweworks.index', 'whatyougets.index') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-brands fa-servicestack"></i>
                            <span class="side-menu__label ms-3">Services</span><i class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            @can('index-service')
                                {{-- <li><a href="{{ route('services.index') }}"
                                        class="slide-item {{ Request::routeIs('services.index') ? 'active' : '' }}">Services
                                        Settings</a></li> --}}
                            @endcan
                            {{-- @can('index-servicetwocategory') --}}
                            <li><a href="{{ route('servicetwocategories.index') }}"
                                    class="slide-item {{ Request::routeIs('servicetwocategories.index') ? 'active' : '' }}">Service
                                    Category</a></li>
                            <li><a href="{{ route('servicetwosubcategories.index') }}"
                                    class="slide-item {{ Request::routeIs('servicetwosubcategories.index') ? 'active' : '' }}">Service
                                    Subcategory</a></li>
                            {{-- @endcan --}}
                            {{-- @can('index-servicetwo') --}}
                            <li><a href="{{ route('servicetwos.index') }}"
                                    class="slide-item {{ Request::routeIs('servicetwos.index') ? 'active' : '' }}">Service</a>
                            </li>
                            {{-- @endcan --}}
                            <li><a href="{{ route('service_consultation_timeslots.index') }}"
                                    class="slide-item {{ Request::routeIs('service_consultation_timeslots.*') ? 'active' : '' }}">Consultation
                                    Timeslots</a></li>
                            <li><a href="{{ route('service_consultations.index') }}"
                                    class="slide-item {{ Request::routeIs('service_consultations.*') ? 'active' : '' }}">Service
                                    Consultations</a></li>
                            <li><a href="{{ route('service.clicks') }}"
                                    class="slide-item {{ Request::routeIs('service.clicks') ? 'active' : '' }}">Service
                                    Click Tracking</a></li>
                            {{-- @can('index-howwework') --}}
                            <li><a href="{{ route('howweworks.index') }}"
                                    class="slide-item {{ Request::routeIs('howweworks.index') ? 'active' : '' }}">How We
                                    Work</a></li>
                            <li><a href="{{ route('corevalues.index') }}"
                                    class="slide-item {{ Request::routeIs('corevalues.*') ? 'active' : '' }}">Core
                                    Values</a></li>
                            {{-- @endcan --}}
                            {{-- @can('index-whatyouget') --}}
                            <li><a href="{{ route('whatyougets.index') }}"
                                    class="slide-item {{ Request::routeIs('whatyougets.index') ? 'active' : '' }}">What
                                    You Get</a></li>
                            <li><a href="{{ route('whychooseuses.index') }}"
                                    class="slide-item {{ Request::routeIs('whychooseuses.*') ? 'active' : '' }}">Why
                                    Choose Us</a></li>
                            {{-- @endcan --}}
                        </ul>
                    </li>
                @endcan
                @can('index-gallery-category')
                    <li
                        class="slide {{ Request::routeIs('photocategories.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('photocategories.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('photogalleries.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('photogalleries.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('videogalleries.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('videogalleries.trash') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('photocategories.index') ? 'active' : '' }}
                        {{ Request::routeIs('photocategories.trash') ? 'active' : '' }}
                        {{ Request::routeIs('photogalleries.index') ? 'active' : '' }}
                        {{ Request::routeIs('photogalleries.trash') ? 'active' : '' }}
                        {{ Request::routeIs('videogalleries.index') ? 'active' : '' }}
                        {{ Request::routeIs('videogalleries.trash') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-table-cells"></i>
                            <span class="side-menu__label ms-3">Gallery</span><i class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            {{-- @can('index-gallery-category')
                                <li
                                    class="sub-slide {{ Request::routeIs('photocategories.index') ? 'is-expanded' : '' }}
                            {{ Request::routeIs('photocategories.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('photocategories.index') ? 'active' : '' }}
                                {{ Request::routeIs('photocategories.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Photo
                                            Category Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('photocategories.index') ? 'active' : '' }}"
                                                href="{{ route('photocategories.index') }}">List</a></li>
                                        @can('delete-gallery-category')
                                            <li><a class="sub-slide-item {{ Request::routeIs('photocategories.trash') ? 'active' : '' }}"
                                                    href="{{ route('photocategories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan --}}
                            @can('index-photo-gallery')
                                <li
                                    class="sub-slide {{ Request::routeIs('photogalleries.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('photogalleries.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('photogalleries.index') ? 'active' : '' }}
                        {{ Request::routeIs('photogalleries.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Photo
                                            Gallery Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('photogalleries.index') ? 'active' : '' }}"
                                                href="{{ route('photogalleries.index') }}">List</a></li>
                                        @can('delete-photo-gallery')
                                            <li><a class="sub-slide-item {{ Request::routeIs('photogalleries.trash') ? 'active' : '' }}"
                                                    href="{{ route('photogalleries.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-video-gallery')
                                <li
                                    class="sub-slide {{ Request::routeIs('videogalleries.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('videogalleries.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('videogalleries.index') ? 'active' : '' }}
                        {{ Request::routeIs('videogalleries.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Video
                                            Gallery Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('videogalleries.index') ? 'active' : '' }}"
                                                href="{{ route('videogalleries.index') }}">List</a></li>
                                        @can('delete-video-gallery')
                                            <li><a class="sub-slide-item {{ Request::routeIs('videogalleries.trash') ? 'active' : '' }}"
                                                    href="{{ route('videogalleries.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                @can('index-testimonial')
                    <li
                        class="slide {{ Request::routeIs('testimonials.index') ? 'is-expanded' : '' }} {{ Request::routeIs('testimonials.trash') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('testimonials.index') ? 'active' : '' }} {{ Request::routeIs('testimonials.trash') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-regular fa-comment-dots"></i>
                            <span class="side-menu__label ms-3">Testimonial Setting</span><i
                                class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            @can('index-testimonial')
                                <li><a href="{{ route('testimonials.index') }}"
                                        class="slide-item {{ Request::routeIs('testimonials.index') ? 'active' : '' }}">List</a>
                                </li>
                            @endcan
                            @can('delete-testimonial')
                                <li><a href="{{ route('testimonials.trash') }}"
                                        class="slide-item {{ Request::routeIs('testimonials.trash') ? 'active' : '' }}">Trash</a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('index-course-review')
                    <li class="slide {{ Request::routeIs('course-reviews.index') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('course-reviews.index') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-star"></i>
                            <span class="side-menu__label ms-3">Course Reviews</span><i
                                class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            <li><a href="{{ route('course-reviews.index') }}"
                                    class="slide-item {{ Request::routeIs('course-reviews.index') ? 'active' : '' }}">List</a>
                            </li>
                        </ul>
                    </li>
                @endcan

                @can('index-blog')
                    <li
                        class="slide {{ Request::routeIs('postcategories.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('postcategories.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('posts.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('posts.trash') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('postcategories.index') ? 'active' : '' }}
                        {{ Request::routeIs('postcategories.trash') ? 'active' : '' }}
                        {{ Request::routeIs('posts.index') ? 'active' : '' }}
                        {{ Request::routeIs('posts.trash') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-brands fa-blogger-b"></i>
                            <span class="side-menu__label ms-3">Blog</span><i class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-post-category')
                                <li
                                    class="sub-slide {{ Request::routeIs('postcategories.index') ? 'is-expanded' : '' }}
                            {{ Request::routeIs('postcategories.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('postcategories.index') ? 'active' : '' }}
                                {{ Request::routeIs('postcategories.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Post
                                            Category Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('postcategories.index') ? 'active' : '' }}"
                                                href="{{ route('postcategories.index') }}">List</a></li>
                                        @can('delete-post-category')
                                            <li><a class="sub-slide-item {{ Request::routeIs('postcategories.trash') ? 'active' : '' }}"
                                                    href="{{ route('postcategories.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-post')
                                <li
                                    class="sub-slide {{ Request::routeIs('posts.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('posts.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('posts.index') ? 'active' : '' }}
                        {{ Request::routeIs('posts.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">Post
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('posts.index') ? 'active' : '' }}"
                                                href="{{ route('posts.index') }}">List</a></li>
                                        @can('delete-post')
                                            <li><a class="sub-slide-item {{ Request::routeIs('posts.trash') ? 'active' : '' }}"
                                                    href="{{ route('posts.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                @can('index-blog')
                    <li
                        class="slide {{ Request::routeIs('newscategories.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('newscategories.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('admin.news.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('admin.news.trash') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('newscategories.index') ? 'active' : '' }}
                        {{ Request::routeIs('newscategories.trash') ? 'active' : '' }}
                        {{ Request::routeIs('admin.news.index') ? 'active' : '' }}
                        {{ Request::routeIs('admin.news.trash') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-solid fa-newspaper"></i>
                            <span class="side-menu__label ms-3">News</span><i class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            {{-- @can('index-news-category') --}}
                            <li
                                class="sub-slide {{ Request::routeIs('newscategories.index') ? 'is-expanded' : '' }}
                            {{ Request::routeIs('newscategories.trash') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('newscategories.index') ? 'active' : '' }}
                                {{ Request::routeIs('newscategories.trash') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">News
                                        Category Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('newscategories.index') ? 'active' : '' }}"
                                            href="{{ route('newscategories.index') }}">List</a></li>
                                    {{-- @can('delete-news-category') --}}
                                    <li><a class="sub-slide-item {{ Request::routeIs('newscategories.trash') ? 'active' : '' }}"
                                            href="{{ route('newscategories.trash') }}">Trash</a></li>
                                    {{-- @endcan --}}
                                </ul>
                            </li>
                            {{-- @endcan
                            @can('index-news') --}}
                            <li
                                class="sub-slide {{ Request::routeIs('admin.news.index') ? 'is-expanded' : '' }}
                        {{ Request::routeIs('admin.news.trash') ? 'is-expanded' : '' }}">
                                <a class="sub-side-menu__item {{ Request::routeIs('admin.news.index') ? 'active' : '' }}
                        {{ Request::routeIs('admin.news.trash') ? 'active' : '' }}"
                                    data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">News
                                        Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                <ul class="sub-slide-menu">
                                    <li><a class="sub-slide-item {{ Request::routeIs('admin.news.index') ? 'active' : '' }}"
                                            href="{{ route('admin.news.index') }}">List</a></li>
                                    {{-- @can('delete-news') --}}
                                    <li><a class="sub-slide-item {{ Request::routeIs('admin.news.trash') ? 'active' : '' }}"
                                            href="{{ route('admin.news.trash') }}">Trash</a></li>
                                    {{-- @endcan --}}
                                </ul>
                            </li>
                            {{-- @endcan --}}
                        </ul>
                    </li>
                @endcan
                @can('index-company-policy')
                    <li
                        class="slide {{ Request::routeIs('faqs.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('faqs.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('posts.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('posts.trash') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('privacy_policy.index') ? 'is-expanded' : '' }}
                    {{ Request::routeIs('terms_and_conditions.index') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('faqs.index') ? 'active' : '' }}
                        {{ Request::routeIs('faqs.trash') ? 'active' : '' }}
                        {{ Request::routeIs('privacy_policy.index') ? 'active' : '' }}
                        {{ Request::routeIs('terms_and_conditions.index') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-classic fa-solid fa-fan fa-fw"></i>
                            <span class="side-menu__label ms-3">Company Policy</span><i
                                class="fa-solid fa-angle-right"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('index-faq')
                                <li
                                    class="sub-slide {{ Request::routeIs('faqs.index') ? 'is-expanded' : '' }}
                            {{ Request::routeIs('faqs.trash') ? 'is-expanded' : '' }}">
                                    <a class="sub-side-menu__item {{ Request::routeIs('faqs.index') ? 'active' : '' }}
                                {{ Request::routeIs('faqs.trash') ? 'active' : '' }}"
                                        data-bs-toggle="sub-slide" href="#"><span class="sub-side-menu__label">FAQ
                                            Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
                                    <ul class="sub-slide-menu">
                                        <li><a class="sub-slide-item {{ Request::routeIs('faqs.index') ? 'active' : '' }}"
                                                href="{{ route('faqs.index') }}">List</a></li>
                                        @can('delete-faq')
                                            <li><a class="sub-slide-item {{ Request::routeIs('faqs.trash') ? 'active' : '' }}"
                                                    href="{{ route('faqs.trash') }}">Trash</a></li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('index-privacy')
                                <li><a class="slide-item {{ Request::routeIs('privacy_policy.index') ? 'active' : '' }}"
                                        href="{{ route('privacy_policy.index') }}">Privacy Policy Setting</a></li>
                            @endcan
                            @can('index-terms')
                                <li><a class="slide-item {{ Request::routeIs('terms_and_conditions.index') ? 'active' : '' }}"
                                        href="{{ route('terms_and_conditions.index') }}">Terms & Conditions Setting</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan


                @can('index-contact')
                    <li class="slide {{ Request::routeIs('contact.index') ? 'is-expanded' : '' }}">
                        <a class="side-menu__item {{ Request::routeIs('contact.index') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="#">
                            <i class="fa-classic fa-solid fa-envelope fa-fw"></i>
                            <span class="side-menu__label ms-3">Contact</span><i class="fa-solid fa-angle-right"></i></a>
                        <ul class="slide-menu">
                            @can('index-contact')
                                <li><a href="{{ route('contact.index') }}"
                                        class="slide-item {{ Request::routeIs('contact.index') ? 'active' : '' }}">Contact
                                        Settings</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('index-earning')
                    @if (in_array(Auth::user()->role_id, [1, 2, 7]))
                        <li class="slide">
                            <a class="side-menu__item has-link {{ Request::routeIs('instructor.earnings') ? 'active' : '' }}"
                                href="{{ route('instructor.earnings') }}">
                                <i class="fa-solid fa-wallet fa-fw"></i>
                                <span class="side-menu__label ms-3">Instructor Earnings</span>
                            </a>
                        </li>
                        @if (in_array(Auth::user()->role_id, [1, 2]))
                            <li class="slide">
                                <a class="side-menu__item has-link {{ Request::routeIs('instructor.withdrawals.index') ? 'active' : '' }}"
                                    href="{{ route('instructor.withdrawals.index') }}">
                                    <i class="fa-solid fa-hand-holding-dollar fa-fw"></i>
                                    <span class="side-menu__label ms-3">Withdrawal Requests</span>
                                </a>
                            </li>
                        @endif
                    @endif
                @endcan
        </div>
    </div>
</div>
