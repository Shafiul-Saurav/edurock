@extends('frontend.layouts.master')

@section('title', 'All Courses')

@push('frontend_style')
    @include('frontend.pages.common.style')
    <style>
        /* ─── Search Widget ─── */
        .shopsidebar__search__wrap {
            display: flex;
            align-items: stretch;
            border: 1.5px solid #e5e5f0;
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.25s ease;
        }

        .shopsidebar__search__wrap:focus-within {
            border-color: var(--primaryColor, #5F2DED);
            box-shadow: 0 0 0 3px rgba(95, 45, 237, 0.12);
        }

        .shopsidebar__search__input {
            flex: 1;
            border: none !important;
            padding: 10px 14px !important;
            font-size: 14px !important;
            outline: none !important;
            background: transparent !important;
            color: var(--headingColor, #222);
            width: 100%;
        }

        .shopsidebar__search__btn {
            border: none;
            background: var(--primaryColor, #5F2DED);
            color: #ffffff;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.25s ease;
            font-size: 16px;
            flex-shrink: 0;
        }

        .shopsidebar__search__btn:hover {
            background: var(--secondaryColor, #F2277E);
            color: #ffffff;
        }

        /* ─── Sidebar Checkboxes & Items ─── */
        .shopsidebar__list ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .shopsidebar__list ul li {
            margin-bottom: 12px;
        }

        .shopsidebar__box {
            display: flex;
            align-items: center;
        }

        .shopsidebar__box input[type="checkbox"] {
            accent-color: var(--primaryColor, #5F2DED);
            cursor: pointer;
            width: 16px;
            height: 16px;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .shopsidebar__box label {
            cursor: pointer;
            font-size: 14px;
            margin-bottom: 0;
            color: var(--headingColor, #222);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            user-select: none;
            line-height: 1.4;
        }

        .shopsidebar__number {
            font-size: 13px;
            color: var(--lightGrey, #7B8696);
        }

        /* ─── Category Collapse & Subcategories ─── */
        .shopsidebar__list ul li.category-collapse-group {
            display: block !important;
            width: 100% !important;
        }

        .category-header-row {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
        }

        .category-header-row .shopsidebar__box {
            flex: 1;
        }

        .subcategory-toggle {
            background: transparent;
            border: none;
            outline: none;
            color: #777;
            cursor: pointer;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.25s ease;
            padding: 0;
            flex-shrink: 0;
            margin-left: 6px;
        }

        .subcategory-toggle:hover {
            background: #f0edff;
            color: var(--primaryColor, #5F2DED);
        }

        .subcategory-toggle i {
            transition: transform 0.25s ease;
            font-size: 13px;
            display: inline-block;
            line-height: 1;
        }

        .subcategory-toggle.active i,
        .subcategory-toggle.open i {
            transform: rotate(180deg);
        }

        /* Subcategories container */
        .subcats-list {
            list-style: none !important;
            padding-left: 14px !important;
            margin: 8px 0 6px 8px !important;
            border-left: 2px solid #E7DEFF !important;
            width: calc(100% - 8px) !important;
        }

        .subcats-list li.subcat-item {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            margin-bottom: 8px !important;
            padding: 2px 0 !important;
        }

        .subcats-list li.subcat-item:last-child {
            margin-bottom: 2px !important;
        }

        .subcats-list li.subcat-item .shopsidebar__box label {
            font-size: 13.5px;
            color: var(--contentColor, #5F6C76);
        }

        /* ─── Course Card Modern Styles (Matching Widget Design) ─── */
        .course-card-frontend {
            border: 1px solid #eef0f4;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            /* height: 100%; */
            display: flex;
            flex-direction: column;
            padding: 14px;
            margin-bottom: 0;
        }

        .course-card-frontend:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-color: #ddd6fe;
        }

        .course-card-frontend .gridarea__img {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 16 / 10;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .course-card-frontend .gridarea__img a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .course-card-frontend .gridarea__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.4s ease;
        }

        .course-card-frontend:hover .gridarea__img img {
            transform: scale(1.06);
        }

        .course-card-frontend .gridarea__small__button {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }

        .course-card-frontend .gridarea__small__button .grid__badge {
            background: #F2277E;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 4px;
            line-height: 1.2;
            box-shadow: 0 2px 6px rgba(242, 39, 126, 0.35);
        }

        .course-card-frontend .gridarea__discount__badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            z-index: 2;
        }

        .course-card-frontend .gridarea__discount__badge span {
            background: #ff4757;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            line-height: 1.2;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 2px 6px rgba(255, 71, 87, 0.35);
            letter-spacing: 0.3px;
        }

        .course-card-frontend .gridarea__small__icon {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 2;
        }

        .course-card-frontend .gridarea__small__icon a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(4px);
            border-radius: 50%;
            color: #4b5563;
            font-size: 13px;
            transition: all 0.25s ease;
        }

        .course-card-frontend .gridarea__small__icon a:hover {
            background: #ff4757;
            color: #fff;
        }

        .course-card-frontend .gridarea__content {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            padding-top: 14px;
        }

        .course-card-frontend .gridarea__list {
            margin-bottom: 10px;
        }

        .course-card-frontend .gridarea__list ul {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
        }

        .course-card-frontend .gridarea__list ul li {
            font-size: 13px !important;
            color: #6b7280 !important;
            font-weight: 500 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            width: auto !important;
            white-space: nowrap !important;
            margin-bottom: 0 !important;
        }

        .course-card-frontend .gridarea__list ul li i {
            color: var(--primaryColor, #5F2DED) !important;
            font-size: 14px !important;
            margin-right: 0 !important;
        }

        .course-card-frontend .gridarea__heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 8px;
        }

        .course-card-frontend .gridarea__heading h3 {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .course-card-frontend .gridarea__heading h3 a {
            color: var(--headingColor, #111827);
            transition: color 0.25s ease;
        }

        .course-card-frontend .gridarea__heading h3 a:hover {
            color: var(--primaryColor, #5F2DED);
        }

        .course__type__badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 7px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            text-transform: capitalize;
            line-height: 1.3;
            white-space: nowrap;
            letter-spacing: 0.2px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .course__type__badge.badge-live {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .course__type__badge.badge-recorded {
            background: #ede9fe;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
        }

        .course-card-frontend .gridarea__price {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            margin-top: 6px;
        }

        .course-card-frontend .gridarea__price .price__main {
            display: flex;
            align-items: baseline;
            gap: 6px;
            line-height: 1.2;
        }

        .course-card-frontend .gridarea__price .price__current {
            font-size: 16px;
            font-weight: 700;
            color: var(--primaryColor, #5F2DED);
            margin-left: 0 !important;
        }

        .course-card-frontend .gridarea__price .price__current.text-success {
            color: #10b981 !important;
        }

        .course-card-frontend .gridarea__price .price__old {
            font-size: 12px;
            color: #9ca3af;
        }

        .course-card-frontend .gridarea__bottom {
            margin-top: 8px;
            border-top: 1px solid #edf0f5;
            padding-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .course-card-frontend .gridarea__bottom .gridarea__small__img {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .course-card-frontend .gridarea__bottom .gridarea__small__img img {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: cover;
        }

        .course-card-frontend .gridarea__bottom .gridarea__small__content h6 {
            font-size: 12px;
            font-weight: 600;
            margin: 0;
            color: #374151;
        }

        .course-card-frontend .gridarea__bottom .gridarea__star {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            color: #f59e0b;
            white-space: nowrap;
        }

        .course-card-frontend .gridarea__bottom .gridarea__star i {
            font-size: 13px;
            color: #f59e0b;
            line-height: 1;
        }

        .course-card-frontend .gridarea__bottom .gridarea__star span {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
        }

        /* ─── 2 and 3 Column Tab View Styles ─── */
        #grid__view #grid2-container,
        #grid__view .row,
        #list_view #grid3-container,
        #list_view .row {
            --bs-gutter-x: 16px !important;
            --bs-gutter-y: 16px !important;
        }

        #grid__view .course-item-wrapper,
        #list_view .course-item-wrapper {
            margin-bottom: 16px !important;
        }

        @media (max-width: 575.98px) {

            #grid__view #grid2-container,
            #grid__view .row,
            #list_view #grid3-container,
            #list_view .row,
            #list_four #grid4-container,
            #list_four .row {
                --bs-gutter-x: 8px !important;
                --bs-gutter-y: 8px !important;
                margin-left: -4px !important;
                margin-right: -4px !important;
            }

            #grid__view .course-item-wrapper,
            #list_view .course-item-wrapper,
            #list_four .course-item-wrapper,
            .course-item-wrapper {
                margin-bottom: 8px !important;
                padding-left: 4px !important;
                padding-right: 4px !important;
            }

            .course-card-frontend {
                padding: 5px !important;
                border-radius: 10px !important;
                height: 100%;
                display: flex;
                flex-direction: column;
            }

            .course-card-frontend .gridarea__img {
                height: 110px !important;
                margin-bottom: 8px !important;
                border-radius: 6px !important;
            }

            .course-card-frontend .gridarea__img img {
                border-radius: 6px !important;
            }

            .course-card-frontend .gridarea__small__button {
                top: 5px !important;
                left: 5px !important;
            }

            .course-card-frontend .gridarea__small__button .grid__badge {
                font-size: 9px !important;
                padding: 2px 5px !important;
                border-radius: 3px !important;
            }

            .course-card-frontend .gridarea__discount__badge {
                bottom: 5px !important;
                right: 5px !important;
            }

            .course-card-frontend .gridarea__discount__badge span {
                font-size: 9px !important;
                padding: 2px 5px !important;
                border-radius: 3px !important;
            }

            .course-card-frontend .gridarea__small__icon {
                top: 5px !important;
                right: 5px !important;
            }

            .course-card-frontend .gridarea__small__icon a {
                width: 22px !important;
                height: 22px !important;
                font-size: 11px !important;
            }

            .course-card-frontend .gridarea__content {
                padding-top: 0 !important;
                display: flex;
                flex-direction: column;
                flex-grow: 1;
            }

            .course-card-frontend .gridarea__list {
                margin-bottom: 6px !important;
            }

            .course-card-frontend .gridarea__list ul {
                display: flex !important;
                flex-wrap: nowrap !important;
                justify-content: space-between !important;
                align-items: center !important;
                gap: 4px !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .course-card-frontend .gridarea__list ul li {
                font-size: 10px !important;
                width: auto !important;
                display: inline-flex !important;
                align-items: center !important;
                gap: 2px !important;
                white-space: nowrap !important;
                margin-bottom: 0 !important;
            }

            .course-card-frontend .gridarea__list ul li i {
                font-size: 11px !important;
                margin-right: 2px !important;
            }

            .course-card-frontend .gridarea__heading {
                margin-bottom: 4px !important;
            }

            .course-card-frontend .gridarea__heading h3 {
                font-size: 13px !important;
                height: 20px !important;
                line-height: 1.35 !important;
                margin-bottom: 0 !important;
            }

            .course__type__badge {
                padding: 2px 5px !important;
                font-size: 8px !important;
                border-radius: 3px !important;
            }

            .course-card-frontend .gridarea__price {
                margin-bottom: 0px !important;
                min-height: auto !important;
            }

            .course-card-frontend .gridarea__price .price__main .price__current {
                font-size: 10px !important;
                margin-left: 0 !important;
            }

            .course-card-frontend .gridarea__price .price__main .price__old,
            .course-card-frontend .gridarea__price del {
                font-size: 9px !important;
                margin-left: 0 !important;
            }

            .course-card-frontend .gridarea__bottom {
                margin-top: auto !important;
                border-top: 1px solid #edf0f5 !important;
                padding-top: 6px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
            }

            .course-card-frontend .gridarea__bottom .gridarea__small__img img {
                width: 18px !important;
                height: 18px !important;
            }

            .course-card-frontend .gridarea__bottom .gridarea__small__content h6 {
                font-size: 10px !important;
            }

            .course-card-frontend .gridarea__bottom .gridarea__star {
                display: inline-flex !important;
                align-items: center !important;
                gap: 1px !important;
                white-space: nowrap !important;
            }

            .course-card-frontend .gridarea__bottom .gridarea__star i {
                font-size: 8px !important;
                line-height: 1 !important;
            }

            .course-card-frontend .gridarea__bottom .gridarea__star span {
                font-size: 9px !important;
                margin-left: 1px !important;
                line-height: 1 !important;
            }
        }

        /* ─── 4-Column Tab View (#list_four) Compact Styles ─── */
        #list_four #grid4-container,
        #list_four .row {
            --bs-gutter-x: 8px !important;
            --bs-gutter-y: 8px !important;
            margin-left: -4px !important;
            margin-right: -4px !important;
        }

        #list_four .course-item-wrapper {
            margin-bottom: 8px !important;
            padding-left: 4px !important;
            padding-right: 4px !important;
        }

        #list_four .course-card-frontend {
            padding: 6px !important;
            border-radius: 10px !important;
            /* height: 100%; */
            display: flex;
            flex-direction: column;
            margin-bottom: 0;
        }

        #list_four .course-card-frontend .gridarea__img {
            height: 110px !important;
            margin-bottom: 8px !important;
            border-radius: 6px !important;
        }

        #list_four .course-card-frontend .gridarea__img img {
            border-radius: 6px !important;
        }

        #list_four .course-card-frontend .gridarea__small__button {
            top: 5px !important;
            left: 5px !important;
        }

        #list_four .course-card-frontend .gridarea__small__button .grid__badge {
            font-size: 9px !important;
            padding: 2px 5px !important;
            border-radius: 3px !important;
        }

        #list_four .course-card-frontend .gridarea__discount__badge {
            bottom: 5px !important;
            right: 5px !important;
        }

        #list_four .course-card-frontend .gridarea__discount__badge span {
            font-size: 9px !important;
            padding: 2px 5px !important;
            border-radius: 3px !important;
        }

        #list_four .course-card-frontend .gridarea__small__icon {
            top: 5px !important;
            right: 5px !important;
        }

        #list_four .course-card-frontend .gridarea__small__icon a {
            width: 22px !important;
            height: 22px !important;
            font-size: 11px !important;
        }

        #list_four .course-card-frontend .gridarea__content {
            padding-top: 0 !important;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        #list_four .course-card-frontend .gridarea__list {
            margin-bottom: 6px !important;
        }

        #list_four .course-card-frontend .gridarea__list ul {
            display: flex !important;
            flex-wrap: nowrap !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 4px !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #list_four .course-card-frontend .gridarea__list ul li {
            font-size: 10px !important;
            width: auto !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 2px !important;
            white-space: nowrap !important;
            margin-bottom: 0 !important;
        }

        #list_four .course-card-frontend .gridarea__list ul li i {
            font-size: 11px !important;
            margin-right: 2px !important;
        }

        #list_four .course-card-frontend .gridarea__heading {
            margin-bottom: 4px !important;
        }

        #list_four .course-card-frontend .gridarea__heading h3 {
            font-size: 13px !important;
            height: 20px !important;
            line-height: 1.35 !important;
            margin-bottom: 0 !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        #list_four .course__type__badge {
            padding: 2px 5px !important;
            font-size: 8px !important;
            border-radius: 3px !important;
        }

        #list_four .course-card-frontend .gridarea__price {
            margin-bottom: 4px !important;
            /* min-height: auto !important; */
        }

        #list_four .course-card-frontend .gridarea__price .price__main {
            display: flex !important;
            align-items: baseline !important;
            gap: 4px !important;
            flex-wrap: nowrap !important;
        }

        #list_four .course-card-frontend .gridarea__price .price__main .price__current {
            font-size: 11px !important;
            margin-left: 0 !important;
            white-space: nowrap !important;
        }

        #list_four .course-card-frontend .gridarea__price .price__main .price__old,
        #list_four .course-card-frontend .gridarea__price del {
            font-size: 9px !important;
            margin-left: 0 !important;
            white-space: nowrap !important;
        }

        #list_four .course-card-frontend .gridarea__bottom {
            margin-top: auto !important;
            border-top: 1px solid #edf0f5 !important;
            padding-top: 6px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }

        #list_four .course-card-frontend .gridarea__bottom .gridarea__small__img img {
            width: 18px !important;
            height: 18px !important;
        }

        #list_four .course-card-frontend .gridarea__bottom .gridarea__small__content h6 {
            font-size: 10px !important;
        }

        #list_four .course-card-frontend .gridarea__bottom .gridarea__star {
            display: inline-flex !important;
            align-items: center !important;
            gap: 1px !important;
            white-space: nowrap !important;
        }

        #list_four .course-card-frontend .gridarea__bottom .gridarea__star i {
            font-size: 8px !important;
            line-height: 1 !important;
        }

        #list_four .course-card-frontend .gridarea__bottom .gridarea__star span {
            font-size: 9px !important;
            margin-left: 1px !important;
            line-height: 1 !important;
        }
    </style>
@endpush

@section('frontend_content')
    <!-- breadcrumbarea__section__start -->
    <x-frontend.pages.common.breadcrumb title="All Courses" :breadcrumb="[['name' => 'Home', 'url' => route('home')], ['name' => 'All Courses', 'url' => '#']]" />
    <!-- breadcrumbarea__section__end-->

    <section class="shop__page__wrap sp_top_100 sp_bottom_100">
        <div class="container full__width__padding">
            <div class="row">
                <div class="col-xl-12">
                    <div class="shoptab">
                        <div class="shoptab__inner nav">
                            <ul class="nav" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button data-bs-toggle="tab" data-bs-target="#grid__view" type="button">
                                        <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 5.5 12.5">
                                            <defs></defs>
                                            <defs></defs>
                                            <g data-name="Layer 2">
                                                <g data-name="Layer 1">
                                                    <g data-name="shop page">
                                                        <g id="Group-10">
                                                            <path
                                                                d="M.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 01.75 0z"
                                                                class="cls-1"></path>
                                                            <path
                                                                d="M4.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 014.75 0z"
                                                                class="cls-1" data-name="Rectangle"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </svg>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="active" data-bs-toggle="tab" data-bs-target="#list_view" type="button">
                                        <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9.5 12.5">
                                            <defs></defs>
                                            <defs>
                                                <style>
                                                    .cls-1 {
                                                        fill-rule: evenodd
                                                    }
                                                </style>
                                            </defs>
                                            <g data-name="Layer 2">
                                                <g data-name="Layer 1">
                                                    <g data-name="shop page">
                                                        <g id="Group-16">
                                                            <path
                                                                d="M.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 01.75 0z"
                                                                class="cls-1"></path>
                                                            <path
                                                                d="M4.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 014.75 0z"
                                                                class="cls-1" data-name="Rectangle"></path>
                                                            <path
                                                                d="M8.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 018.75 0z"
                                                                class="cls-1" data-name="Rectangle"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </svg>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button data-bs-toggle="tab" data-bs-target="#list_four" type="button" class="">
                                        <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 13.5 12.5">
                                            <defs></defs>
                                            <defs>
                                                <style>
                                                    .cls-1 {
                                                        fill-rule: evenodd
                                                    }
                                                </style>
                                            </defs>
                                            <g data-name="Layer 2">
                                                <g data-name="Layer 1">
                                                    <g data-name="shop page">
                                                        <g id="_4_col" data-name="4_col">
                                                            <path
                                                                d="M.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 01.75 0z"
                                                                class="cls-1"></path>
                                                            <path
                                                                d="M4.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 014.75 0z"
                                                                class="cls-1" data-name="Rectangle"></path>
                                                            <path
                                                                d="M8.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11A.76.76 0 018.75 0z"
                                                                class="cls-1" data-name="Rectangle"></path>
                                                            <path id="Rectangle-4"
                                                                d="M12.75 0a.76.76 0 01.75.75v11a.76.76 0 01-.75.75.76.76 0 01-.75-.75v-11a.76.76 0 01.75-.75z"
                                                                class="cls-1" data-name="Rectangle"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </svg>
                                    </button>
                                </li>
                            </ul>



                        </div>
                        <div class="shoptab__shoing__wrap">
                            <div class="shoptab__select d-flex">
                                <label for="sort_by">Sort by :</label>
                                <select name="sort_by" id="sort_by">
                                    <option value="latest" {{ ($selectedSort ?? 'latest') === 'latest' ? 'selected' : '' }}>
                                        Date, New to Old
                                    </option>
                                    <option value="low_price" {{ ($selectedSort ?? '') === 'low_price' ? 'selected' : '' }}>
                                        Price, Low to High</option>
                                    <option value="high_price"
                                        {{ ($selectedSort ?? '') === 'high_price' ? 'selected' : '' }}>Price, High to Low
                                    </option>
                                    <option value="featured" {{ ($selectedSort ?? '') === 'featured' ? 'selected' : '' }}>
                                        Featured</option>
                                </select>
                            </div>
                            @php
                                $totalCount = 0;
                                foreach ($groupedCourses as $_l) {
                                    $totalCount += $_l->count();
                                }
                            @endphp
                            <p id="top-result-count">Showing <strong>{{ $totalCount }}</strong>
                                result{{ $totalCount !== 1 ? 's' : '' }}</p>
                        </div>


                    </div>
                </div>
            </div>


            <div class="row">



                <div class="col-xl-3 col-lg-12 col-md-12">
                    <div class="shopsidebar">
                        <div class="shopsidebar__top">
                            <h2>Filter:</h2>
                            <div class="shopsidebar__remove">
                                <a href="{{ route('courses') }}">Remove all</a>
                            </div>
                        </div>

                        {{-- ── Search ── --}}
                        <div class="shopsidebar__widget">
                            <details open="">
                                <summary>Search Courses</summary>
                                <div class="shopsidebar__list" style="padding-top:10px;">
                                    <form id="searchForm" action="{{ route('courses') }}" method="GET">
                                        <div class="shopsidebar__search__wrap">
                                            <input type="text" name="search" id="searchInput"
                                                class="shopsidebar__search__input" placeholder="Search course…"
                                                value="{{ request('search') }}">
                                            <button type="submit" class="shopsidebar__search__btn">
                                                <i class="icofont-search-1"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </details>
                        </div>

                        {{-- ── Course Level ── --}}
                        <div class="shopsidebar__widget">
                            <details open="">
                                <summary>Course Level</summary>
                                <div class="shopsidebar__list">
                                    <ul>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="level-all" type="checkbox" class="level-filter"
                                                    value="" {{ empty(request('course_level')) ? 'checked' : '' }}>
                                                <label for="level-all">All Levels</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="level-beginner" type="checkbox" class="level-filter"
                                                    value="beginner"
                                                    {{ in_array('beginner', explode(',', request('course_level', ''))) ? 'checked' : '' }}>
                                                <label for="level-beginner">Beginner</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="level-intermediate" type="checkbox" class="level-filter"
                                                    value="intermediate"
                                                    {{ in_array('intermediate', explode(',', request('course_level', ''))) ? 'checked' : '' }}>
                                                <label for="level-intermediate">Intermediate</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="level-advance" type="checkbox" class="level-filter"
                                                    value="advance"
                                                    {{ in_array('advance', explode(',', request('course_level', ''))) ? 'checked' : '' }}>
                                                <label for="level-advance">Advance</label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </details>
                        </div>

                        {{-- ── Category with subcategories ── --}}
                        <div class="shopsidebar__widget">
                            <details open="">
                                <summary>Category</summary>
                                <div class="shopsidebar__list">
                                    <ul>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="cat-all" type="checkbox" class="category-filter"
                                                    value="" {{ empty(request('category')) ? 'checked' : '' }}>
                                                <label for="cat-all">
                                                    All Categories
                                                    <span
                                                        class="shopsidebar__number">({{ $categories->sum('courses_count') }})</span>
                                                </label>
                                            </div>
                                        </li>
                                        @foreach ($categories as $category)
                                            <li class="category-collapse-group">
                                                <div class="category-header-row">
                                                    <div class="shopsidebar__box">
                                                        <input id="cat-{{ $category->id }}" type="checkbox"
                                                            class="category-filter" value="{{ $category->id }}"
                                                            {{ in_array($category->id, explode(',', request('category', ''))) ? 'checked' : '' }}>
                                                        <label for="cat-{{ $category->id }}">
                                                            {{ $category->name }}
                                                            <span
                                                                class="shopsidebar__number">({{ $category->courses_count }})</span>
                                                        </label>
                                                    </div>
                                                    @if ($category->subcategories && $category->subcategories->isNotEmpty())
                                                        <button type="button" class="subcategory-toggle"
                                                            data-target="subcats-{{ $category->id }}"
                                                            title="Toggle Subcategories">
                                                            <i class="icofont-rounded-down"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                                @if ($category->subcategories && $category->subcategories->isNotEmpty())
                                                    <ul id="subcats-{{ $category->id }}" class="subcats-list"
                                                        style="display:none;">
                                                        @foreach ($category->subcategories as $subcat)
                                                            <li class="subcat-item">
                                                                <div class="shopsidebar__box">
                                                                    <input id="subcat-{{ $subcat->id }}"
                                                                        type="checkbox" class="subcategory-filter"
                                                                        value="{{ $subcat->id }}"
                                                                        {{ in_array($subcat->id, explode(',', request('subcategory', ''))) ? 'checked' : '' }}>
                                                                    <label for="subcat-{{ $subcat->id }}">
                                                                        {{ $subcat->name }}
                                                                        @if (isset($subcat->courses_count))
                                                                            <span
                                                                                class="shopsidebar__number">({{ $subcat->courses_count }})</span>
                                                                        @endif
                                                                    </label>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </details>
                        </div>

                        {{-- ── Price ── --}}
                        <div class="shopsidebar__widget">
                            <details open="">
                                <summary>Course Price</summary>
                                <div class="shopsidebar__list">
                                    <ul>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="price-all" type="checkbox" class="price-filter"
                                                    value="" {{ empty(request('price')) ? 'checked' : '' }}>
                                                <label for="price-all">All</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="price-free" type="checkbox" class="price-filter"
                                                    value="free"
                                                    {{ in_array('free', explode(',', request('price', ''))) ? 'checked' : '' }}>
                                                <label for="price-free">Free</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopsidebar__box">
                                                <input id="price-paid" type="checkbox" class="price-filter"
                                                    value="paid"
                                                    {{ in_array('paid', explode(',', request('price', ''))) ? 'checked' : '' }}>
                                                <label for="price-paid">Paid</label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </details>
                        </div>

                    </div>
                </div>



                <div class="col-xl-9 col-lg-12 col-md-12">

                    <div class="tab-content" id="course-grid-wrapper" data-aos="fade-up">
                        {{-- ─── 2-column view ─── --}}
                        <div class="tab-pane fade" id="grid__view">
                            <div class="row" id="grid2-container">
                                @include('frontend.pages.course.partials.course_grid_items', [
                                    'categories' => $categories,
                                    'groupedCourses' => $groupedCourses,
                                    'colClass' => 'col-xl-6 col-lg-6 col-md-4 col-sm-6 col-6 px-1 px-md-2',
                                ])
                            </div>
                        </div>

                        {{-- ─── 3-column list view (default active) ─── --}}
                        <div class="tab-pane fade active show" id="list_view">
                            <div class="row" id="grid3-container">
                                @include('frontend.pages.course.partials.course_grid_items', [
                                    'categories' => $categories,
                                    'groupedCourses' => $groupedCourses,
                                    'colClass' => 'col-xl-4 col-lg-6 col-md-6 col-sm-6 col-6 px-1 px-md-2',
                                ])
                            </div>
                        </div>

                        {{-- ─── 4-column view ─── --}}
                        <div class="tab-pane fade" id="list_four">
                            <div class="row" id="grid4-container">
                                @include('frontend.pages.course.partials.course_grid_items', [
                                    'categories' => $categories,
                                    'groupedCourses' => $groupedCourses,
                                    'colClass' => 'col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6 px-1',
                                ])
                            </div>
                        </div>
                    </div>{{-- /tab-content --}}

                    <div class="main__pagination__wrapper" data-aos="fade-up">
                        {{ $courses->withQueryString()->links() }}
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection

@push('frontend_script')
    @include('frontend.pages.common.script')
    <script>
        $(function() {

            /* ─── Build query URL from current filter state ─── */
            function buildFilterUrl(pageUrl) {
                var params = new URLSearchParams(window.location.search);

                // search
                var search = $('#searchInput').val().trim();
                search ? params.set('search', search) : params.delete('search');

                // categories
                var cats = [],
                    allCats = false;
                $('.category-filter:checked').each(function() {
                    if ($(this).val() === '') allCats = true;
                    else cats.push($(this).val());
                });
                if (allCats) params.delete('category');
                else if (cats.length) params.set('category', cats.join(','));
                else params.set('category', 'none');

                // subcategories
                var subcats = [];
                $('.subcategory-filter:checked').each(function() {
                    subcats.push($(this).val());
                });
                if (subcats.length) params.set('subcategory', subcats.join(','));
                else params.delete('subcategory');

                // price
                var prices = [],
                    allPrices = false;
                $('.price-filter:checked').each(function() {
                    if ($(this).val() === '') allPrices = true;
                    else prices.push($(this).val());
                });
                if (allPrices) params.delete('price');
                else if (prices.length) params.set('price', prices.join(','));
                else params.delete('price');

                // level
                var levels = [],
                    allLevels = false;
                $('.level-filter:checked').each(function() {
                    if ($(this).val() === '') allLevels = true;
                    else levels.push($(this).val());
                });
                if (allLevels) params.delete('course_level');
                else if (levels.length) params.set('course_level', levels.join(','));
                else params.delete('course_level');

                // sort
                var sort = $('#sort_by').val();
                sort ? params.set('sort_by', sort) : params.delete('sort_by');

                // page
                if (pageUrl) {
                    var pPage = new URL(pageUrl, window.location.origin).searchParams.get('page');
                    if (pPage) params.set('page', pPage);
                } else {
                    params.delete('page');
                }

                var q = params.toString();
                return window.location.pathname + (q ? '?' + q : '');
            }

            /* ─── Rebuild a grid with a specific col class ─── */
            function buildGridHtml(rawHtml, colClass) {
                var $tmp = $('<div>').html(rawHtml);
                if ($tmp.find('.alert').length && !$tmp.find('.course-card-frontend').length) {
                    return '<div class="col-12">' + $tmp.find('.alert').prop('outerHTML') + '</div>';
                }
                var output = '';
                $tmp.children().each(function() {
                    var $c = $(this);
                    if ($c.find('h5').length && !$c.find('.course-card-frontend').length) {
                        output += '<div class="col-12 mb-2 mt-3">' + $c.find('h5').prop('outerHTML') +
                            '</div>';
                    } else if ($c.find('.course-card-frontend').length) {
                        output += '<div class="' + colClass + '">' + $c.find('.course-card-frontend').prop(
                            'outerHTML') + '</div>';
                    } else {
                        output += $c.prop('outerHTML');
                    }
                });
                return output ||
                    '<div class="col-12"><div class="alert alert-warning text-center"><h5>No Courses Found</h5><p>Try adjusting your filters.</p></div></div>';
            }

            /* ─── AJAX filter ─── */
            function filterCourses(url) {
                $('#course-grid-wrapper').css('opacity', '0.5');
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(res) {
                        $('#grid2-container').html(buildGridHtml(res.html,
                            'col-xl-6 col-lg-6 col-md-4 col-sm-6 col-6 px-1 px-md-2'));
                        $('#grid3-container').html(buildGridHtml(res.html,
                            'col-xl-4 col-lg-6 col-md-6 col-sm-6 col-6 px-1 px-md-2'));
                        $('#grid4-container').html(buildGridHtml(res.html,
                            'col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6 px-1'));
                        var total = res.total || 0;
                        $('#top-result-count').html('Showing <strong>' + total + '</strong> result' + (
                            total !== 1 ? 's' : ''));
                        $('#course-grid-wrapper').css('opacity', '1');
                        history.pushState({}, '', url);
                    },
                    error: function() {
                        window.location.href = url;
                    }
                });
            }

            /* ─── Category checkboxes ─── */
            $(document).on('change', '.category-filter', function() {
                var val = $(this).val(),
                    checked = $(this).is(':checked');
                if (val === '' && checked) {
                    $('.category-filter').not(this).prop('checked', false);
                    $('.subcategory-filter').prop('checked', false);
                } else {
                    $('#cat-all').prop('checked', false);
                    $(this).closest('.category-collapse-group').find('.subcategory-filter').prop('checked',
                        checked);
                }
                filterCourses(buildFilterUrl());
            });

            /* ─── Subcategory checkboxes ─── */
            $(document).on('change', '.subcategory-filter', function() {
                var checked = $(this).is(':checked');
                var $group = $(this).closest('.category-collapse-group');
                if (checked) {
                    $group.find('.category-filter').prop('checked', true);
                    $('#cat-all').prop('checked', false);
                } else {
                    if (!$group.find('.subcategory-filter:checked').length)
                        $group.find('.category-filter').prop('checked', false);
                }
                filterCourses(buildFilterUrl());
            });

            /* ─── Price checkboxes ─── */
            $(document).on('change', '.price-filter', function() {
                if ($(this).val() === '' && $(this).is(':checked')) $('.price-filter').not(this).prop(
                    'checked', false);
                else $('#price-all').prop('checked', false);
                filterCourses(buildFilterUrl());
            });

            /* ─── Level checkboxes ─── */
            $(document).on('change', '.level-filter', function() {
                if ($(this).val() === '' && $(this).is(':checked')) $('.level-filter').not(this).prop(
                    'checked', false);
                else $('#level-all').prop('checked', false);
                filterCourses(buildFilterUrl());
            });

            /* ─── Sort select ─── */
            $(document).on('change', '#sort_by', function() {
                filterCourses(buildFilterUrl());
            });

            /* ─── Search form ─── */
            $(document).on('submit', '#searchForm', function(e) {
                e.preventDefault();
                filterCourses(buildFilterUrl());
            });

            /* ─── Subcategory toggle arrow ─── */
            $(document).on('click', '.subcategory-toggle', function(e) {
                e.preventDefault();
                var id = $(this).data('target');
                var $list = $('#' + id);
                var $btn = $(this);
                $list.slideToggle(200, function() {
                    if ($list.is(':visible')) {
                        $btn.addClass('active');
                    } else {
                        $btn.removeClass('active');
                    }
                });
            });

            /* ─── Auto-open subcats if pre-selected ─── */
            @if (request('subcategory'))
                var preSubcats = '{{ request('subcategory') }}'.split(',');
                preSubcats.forEach(function(sid) {
                    var $cb = $('#subcat-' + sid);
                    if ($cb.length) {
                        var $list = $cb.closest('.subcats-list');
                        if ($list.length) {
                            $list.show();
                            var targetId = $list.attr('id');
                            $('.subcategory-toggle[data-target="' + targetId + '"]').addClass('active');
                        }
                    }
                });
            @endif

        });
    </script>
@endpush
