<template>


    <!-- Backtotop start -->
    <div class="backtotop-wrap cursor-pointer">
        <svg class="backtotop-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
        </svg>
    </div>
    <!-- Backtotop end -->

    <!-- Offcanvas area start -->
    <div class="fix">
        <div class="offcanvas__area">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <Link :href="route('home')">
                                <img :src="storage_path + getLogo()" alt="logo not found">
                            </Link>
                        </div>
                        <div class="offcanvas__close" @click="closeMobileMenu">
                            <button type="button" class="offcanvas-close-icon animation--flip"
                                    @click.stop="closeMobileMenu">
                                <span class="offcanvas-m-lines">
                                    <span class="offcanvas-m-line line--1"></span>
                                    <span class="offcanvas-m-line line--2"></span>
                                    <span class="offcanvas-m-line line--3"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="mobile-menu fix"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay" @click="closeMobileMenu"></div>
    <div class="offcanvas__overlay-white" @click="closeMobileMenu"></div>
    <!-- Offcanvas area end -->

    <!-- Header area start -->

    <header>
        <div id="header-sticky" class="header__area header-2 header-1">
            <div class="container">
                <div class="mega__menu-wrapper p-relative">
                    <div class="header__main">
                        <div class="header__left">
                            <div class="header__logo">
                                <Link :href="route('home')">
                                    <div class="logo">
                                        <img :src="storage_path + getLogo()"
                                             alt="logo not found">
                                    </div>
                                </Link>
                            </div>
                        </div>
                        <div class="header__middle">
                            <div class="mean__menu-wrapper d-none d-lg-block">
                                <div class="main-menu main-menu-2">
                                    <nav id="mobile-menu" class="mobile-menu">
                                        <ul>

                                            <li :class="{ active: isActive('home') }">

                                                <Link
                                                    :href="route('home')">

                                                    {{ trans("Home") }}
                                                </Link>
                                            </li>

                                            <li class="has-dropdown" :class="{ active: isActive('services') }">
                                                <Link :href="route('services.index')">{{ trans('Our Services') }}</Link>
                                                <ul class="submenu">

                                                    <li v-for="service in servicesList" :key="service.id">
                                                        <Link :href="getServiceUrl(service)">
                                                            {{ service.title[locale] || service.title }}
                                                        </Link>
                                                    </li>
                                                    <li class="services-megamenu__view-all">
                                                        <Link :href="route('services.index')">
                                                            {{ trans('View All Services') }}
                                                        </Link>
                                                    </li>


                                                </ul>
                                            </li>
                                            <li class="has-dropdown" >
                                                <Link href="#">{{ trans('Our Partners') }}</Link>
                                                <ul class="submenu">
                                                    <li class="column services-megamenu__logos">
                                                        <div
                                                            v-for="card in serviceCards"
                                                            :key="card.alt"
                                                            class="service-card-data m-3"
                                                            @click="openExternal(card.url)"
                                                        >
                                                            <img
                                                                class="img-fluid"
                                                                :src="asset_path + card.src"
                                                                :alt="card.alt"
                                                            >
                                                            <p>{{card.textKey}}</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="has-dropdown" :class="pages.length === 0 ? 'd-none' : ''">
                                                <Link :href="pages.length ? route('page.view' , pages[0].slug) : '#'">
                                                    {{ trans('Pages') }}
                                                </Link>
                                                <ul class="submenu">
                                                    <li v-for="page in pages" :key="page.id">
                                                        <Link :href="route('page.view' , page.slug)">
                                                            {{ page.title[locale] }}
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </li>
<!--                                            <li :class="{ active: isActive('blogs') }">-->
<!--                                                <Link-->

<!--                                                    :href="route('blogs.index')">-->
<!--                                                    {{ trans("Blogs") }}-->
<!--                                                </Link>-->
<!--                                            </li>-->

                                            <li :class="{ active: isActive('about-us') }">
                                                <Link

                                                    :href="route('about-us')">
                                                    {{ trans("About Us") }}
                                                </Link>
                                            </li>


                                            <li :class="{ active: isActive('contact-us') }">
                                                <Link

                                                    :href="route('contact-us')">
                                                    {{ trans("Contact Us") }}
                                                </Link>
                                            </li>

                                            <li v-if="auth?.type === 'admin'">
                                                <a :href="route('admin.dashboard.index')"
                                                   class="nav-link">{{ trans("Dashboard") }}</a>
                                            </li>

                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="header__right">
                            <div class="header__action d-flex align-items-center">
                                <div class="header__btn-wrap d-none d-sm-inline-flex">

                                    <a v-if="locale === 'ar'" @click.prevent="switchLocale('en')" href="#"
                                       class="text-white cursor-pointer">
                                        <i class="fa fa-globe mx-1"></i> EN
                                    </a>

                                    <a v-else-if="locale === 'en'" @click.prevent="switchLocale('ar')" href="#"
                                       class="text-white cursor-pointer">
                                        <i class="fa fa-globe mx-1"></i> AR
                                    </a>

                                </div>

                                <div class="row d-sm-none">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-center align-items-center gap-3 text-white">
                                            <a v-if="locale === 'ar'" @click.prevent="switchLocale('en')" href="#"
                                               class="text-white cursor-pointer"
                                               aria-label="Switch to English">
                                                <i class="fa fa-globe mx-1"></i> EN
                                            </a>
                                            <a v-else-if="locale === 'en'" @click.prevent="switchLocale('ar')" href="#"
                                               class="text-white cursor-pointer"
                                               aria-label="التبديل إلى العربية">
                                                <i class="fa fa-globe mx-1"></i> AR
                                            </a>
                                            <span class="visually-hidden">{{ trans('Language Switcher') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="header__hamburger  d-lg-none">
                                    <div class="sidebar__toggle" @click="toggleMobileMenu" ref="sidebarToggleRef">
                                        <button type="button" class="bar-icon" @click.stop="toggleMobileMenu"
                                                ref="barIconRef">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Header area end -->

    <div id="popup-search-box">
        <div class="box-inner-wrap d-flex align-items-center">
            <form id="form" action="#" method="get" role="search">
                <input id="popup-search" type="text" name="s" placeholder="Type keywords here...">
            </form>
            <div class="search-close"><i class="fa-sharp fa-regular fa-xmark"></i></div>
        </div>
    </div>
    <!-- /#popup-search-box -->
    <!-- Body main wrapper start -->
    <main>
        <slot/>
    </main>

    <div class="s-soft">
        <a :href="settings.facebook" target="_blank" class="s-item bg-facebook"
           aria-label="facebook">
            <span class="fa-brands fa-facebook"></span>
        </a>
        <a :href="settings.instagram" target="_blank" class="s-item bg-instagram" aria-label="instagram">
            <span class="fa-brands fa-instagram"></span>
        </a>
        <a :href="settings.telegram" target="_blank" class="s-item bg-telegram" aria-label="telegram">
            <span class="fa-brands fa-telegram"></span>
        </a>
    </div>
    <!-- Footer area start -->
    <footer>
        <section class="footer__area-common background overflow-hidden position-relative z-1">
            <div class="container">
                <div class="row mb-minus-40 footer-wrap">
                    <div class="col-lg-3">
                        <div class="footer__widget footer__widget-item-1">
                            <div class="footer__logo">
                                <Link
                                    :href="route('home')">
                                    <img :src="storage_path + getLogo()"
                                         alt="logo not found">
                                </Link>
                            </div>

                            <div class="footer__social mt-20">
                                <a :href="settings.facebook|| '#'" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a :href="settings.instagram|| '#'" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a :href="settings.youtube|| '#'" target="_blank"><i
                                    class="fa-brands fa-youtube"></i></a>
                                <a :href="settings.telegram|| '#'" target="_blank"><i class="fa-brands fa-telegram"></i></a>
                            </div>


                        </div>
                    </div>

                    <div class="col-lg-4 col-md-3 col-sm-6">
                        <div class="footer__widget footer__widget-item-2">
                            <div class="footer__widget-title">
                                <h4>{{ trans('About Us') }}</h4>
                            </div>
                            <div class="footer__content">
                                <p class="text-white">{{ seo.about_us }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="footer__widget footer__widget-item-3">
                            <div class="footer__widget-title">
                                <h4>{{ trans('Quick Links') }}</h4>
                            </div>
                            <div class="footer__link">
                                <ul class="text-white">
                                    <Link :href="route('services.index')">
                                        <i :class="iconDirection"></i> {{ trans("Our Services") }}
                                    </Link>
                                    <Link :href="route('blogs.index')">
                                        <i :class="iconDirection"></i> {{ trans("Blogs") }}
                                    </Link>
                                    <!--                                    <Link :href="route('about-us')">-->
                                    <!--                                        <i :class="iconDirection"></i> {{ trans("About Us") }}-->
                                    <!--                                    </Link>-->
                                    <Link :href="route('contact-us')">
                                        <i :class="iconDirection"></i> {{ trans("Contact Us") }}
                                    </Link>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <!--                        <div class="footer__widget footer__widget-item-4">-->
                        <!--                            <div class="footer__widget-title">-->
                        <!--                                <h4>{{ trans('Our Partners') }}</h4>-->
                        <!--                            </div>-->
                        <!--                            <div class="footer__partners ">-->
                        <!--                                <img class="img-fluid footer__partner-logo" style="width: 100px"-->
                        <!--                                     :src="asset_path + 'images/partners/Shamex.png'"-->
                        <!--                                     alt="Shamex">-->
                        <!--                                <img class="img-fluid footer__partner-logo"-->
                        <!--                                     :src="asset_path + 'images/partners/Sham_Media.png'" style="width: 100px"-->
                        <!--                                     alt="Sham Media">-->
                        <!--                                <img class="img-fluid footer__partner-logo"-->
                        <!--                                     :src="asset_path + 'images/partners/Ali_Pasha.png'" style="width: 100px"-->
                        <!--                                     alt="Ali Pasha">-->
                        <!--                            </div>-->
                        <!--                        </div>-->
                    </div>

                </div>
            </div>

            <div class="footer__bottom-wrapper footer__bottom-home-1-bg">
                <div class="container">
                    <div class="footer__bottom">
                        <div class="footer__copyright">
                            <p>{{ trans('All rights are reserved') }} 2025 © <strong
                                style="color: #cc4444">{{ seo.website_name }}</strong></p>
                        </div>

                        <div class=" ">
                            <p class="text-white">{{ trans('Developed By') }} 🤍 <a class="fw-bold"
                                                                                   style="color: #cc4444"
                                                                                   href="/">
                                {{ trans('Sham Media') }}</a>
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Mobile-only language switcher (matches header behavior) -->

            </div>
        </section>
    </footer>
    <!-- Footer area end -->
</template>

<script setup>
import {computed, onMounted, ref, nextTick} from 'vue'
import {Link, usePage} from '@inertiajs/vue3'

const sidebarToggleRef = ref(null)
const barIconRef = ref(null)

const page = usePage()

const trans = (key) => page.props.translations[key] || key;
const settings = computed(() => page.props.settings)
const storage_path = computed(() => page.props.storage_path)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale)
const seo = computed(() => page.props.seo)
const servicesList = computed(() => page.props.servicesList)
const auth = computed(() => page.props.auth)
const pages = computed(() => page.props.pages)

// Static partner cards used in Services mega menu (logos from images/partners)
const serviceCards = [
    {
        url: 'https://ali-pasha.com',
        src: 'images/partners/Ali_Pasha.png',
        alt: 'Ali Pasha',
        textKey: 'Start online shopping',
    },
    {
        url: 'https://shamexstore.com',
        src: 'images/partners/Shamex.png',
        alt: 'Shamex',
        textKey: 'Start your business',
    },
    {
        url: 'https://sham-media.com',
        src: 'images/partners/Sham_Media.png',
        alt: 'Sham Media',
        textKey: 'Start your digital excellence',
    },
]

// Helper function to safely get service URL
const getServiceUrl = (service) => {
    if (!service || !service.slug) {
        return '#'
    }
    try {
        return route('services.show', service.slug)
    } catch (e) {
        return '#'
    }
}

const openExternal = (url) => {
    if (!url) return
    window.open(url, '_blank')
}

const switchLocale = (newLocale) => {
    const currentPath = window.location.pathname;
    const oldLocaleSegment = `/${locale.value}`;
    const newLocaleSegment = `/${newLocale}`;
    // Force full page reload
    window.location.href = currentPath.replace(oldLocaleSegment, newLocaleSegment);
};
const isActive = (routeName) => {
    return route().current(routeName); // Use route().current() to check if the current route matches the route name
};

const getLogo = () => {
    // Return the appropriate logo path based on current locale
    return locale.value === 'ar' ? settings.value.ar_logo : settings.value.en_logo;
};

const iconDirection = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-angle-left'
        : 'fa-solid fa-angle-right';
});

const toggleMobileMenu = (e) => {

    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    const offcanvasArea = document.querySelector('.offcanvas__area');
    const offcanvasOverlay = document.querySelector('.offcanvas__overlay');
    const offcanvasOverlayWhite = document.querySelector('.offcanvas__overlay-white');

    if (offcanvasArea && offcanvasOverlay) {
        offcanvasArea.classList.add('info-open');
        offcanvasOverlay.classList.add('overlay-open');
        if (offcanvasOverlayWhite) {
            offcanvasOverlayWhite.classList.add('overlay-open');
        }

    }
};

const closeMobileMenu = (e) => {

    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    const offcanvasArea = document.querySelector('.offcanvas__area');
    const offcanvasOverlay = document.querySelector('.offcanvas__overlay');
    const offcanvasOverlayWhite = document.querySelector('.offcanvas__overlay-white');
    if (offcanvasArea && offcanvasOverlay) {
        offcanvasArea.classList.remove('info-open');
        offcanvasOverlay.classList.remove('overlay-open');
        if (offcanvasOverlayWhite) {
            offcanvasOverlayWhite.classList.remove('overlay-open');
        }

    }
};

onMounted(async () => {
    // Note: getLogo is already defined above; no need to redefine here.
    const preloader = document.getElementById('preloader')
    if (preloader) {
        preloader.style.display = 'none'
    }
    const offcanvasOverlay = document.querySelector('.offcanvas__overlay')
    if (offcanvasOverlay) {
        offcanvasOverlay.classList.remove('overlay-open')
    }
    // Ensure the offcanvas panel starts closed on initial load
    const offcanvasAreaInit = document.querySelector('.offcanvas__area')
    if (offcanvasAreaInit) {
        offcanvasAreaInit.classList.remove('info-open')
    }
    const popupSearch = document.getElementById('popup-search-box')
    if (popupSearch) {
        popupSearch.classList.remove('toggled')
    }
    const bodyOverlay = document.querySelector('.body__overlay')
    if (bodyOverlay) {
        bodyOverlay.classList.remove('opened')
        bodyOverlay.style.pointerEvents = 'none'
    }

    // Wait for next tick to ensure DOM is fully rendered
    await nextTick();


    // Debug: Check if burger menu button exists in DOM
    const sidebarToggle = document.querySelector('.sidebar__toggle');
    const barIcon = document.querySelector('.bar-icon');
    const headerHamburger = document.querySelector('.header__hamburger');

    // Check CSS/visibility issues
    if (sidebarToggle) {
        const styles = window.getComputedStyle(sidebarToggle);
    }

    if (barIcon) {
        const styles = window.getComputedStyle(barIcon);
    }


    // Test multiple ways to attach click handlers
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function (e) {

            e.preventDefault();
            e.stopPropagation();
            toggleMobileMenu(e);
        }, true); // Use capture phase

        // Also try with capture
        sidebarToggle.addEventListener('click', function (e) {
        }, false);
    }

    if (barIcon) {

        barIcon.addEventListener('click', function (e) {

            e.preventDefault();
            e.stopPropagation();
            toggleMobileMenu(e);
        }, true); // Use capture phase

        // Also try with capture
        barIcon.addEventListener('click', function (e) {
        }, false);
    }


    // Check for overlapping elements
    if (barIcon) {
        const rect = barIcon.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
    }

    // Add a global click listener to see if ANY clicks are working
    document.addEventListener('click', function (e) {
        const target = e.target;
        if (target.closest('.sidebar__toggle') || target.closest('.bar-icon')) {

        }
    }, true);

    // Ensure theme initialization runs after component is mounted
    if (typeof window !== 'undefined' && typeof window.siteThemeInit === 'function') {

        setTimeout(() => {
            try {
                window.siteThemeInit();


                // Check if jQuery handlers were set up
                const $ = window.jQuery || window.$;
                if ($) {
                    const $sidebarToggle = $('.sidebar__toggle');
                }
            } catch (e) {
                console.error('❌ siteThemeInit error (onMounted):', e);
            }
        }, 100);
    } else {
        console.warn('⚠️ siteThemeInit function not found');
    }
})

</script>

<style>
.body-bg-light,
body {
    color: #111111;
}

.text-muted,
.body-text-light,
.footer__widget p,
.footer__link a {
    color: #f5f5f5;
}

.header__area.header-1,
.header__area.header-2 {
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(8px);
}

.offcanvas__overlay {
    pointer-events: none;
}

.offcanvas__overlay.overlay-open {
    pointer-events: auto;
}

#popup-search-box {
    pointer-events: none;
}

#popup-search-box.toggled {
    pointer-events: auto;
}

.s-soft {
    position: fixed;
    top: 45%;
    z-index: 1000;
    -webkit-transition: all linear 0.2s;
    -o-transition: all linear 0.2s;
    transition: all linear 0.2s;
}

.s-soft a:first-child {
    border-radius: 0 5px 0 0;
}

.s-soft a:last-child {
    border-radius: 0 0 5px 0;
}

.s-item {
    display: block;
    width: 60px;
    height: 60px;
    color: white;
    font-size: 25px;
    line-height: 60px;
    text-align: center;
    -webkit-transition: all linear 0.2s;
    -o-transition: all linear 0.2s;
    transition: all linear 0.2s;
}

.s-item:hover {
    width: 110px;

    color: white;
}

@media (max-width: 575px) {
    .s-soft {
        display: none;
    }
}


.bg-facebook {
    background-color: #3b5999;
}

.bg-telegram {
    background-color: #0088CC;
}

.bg-instagram {
    background-color: #c32aa3;
}

.submenu.columns {
    display: flex;
    gap: 24px;
    min-width: 640px !important;
    padding: 0;
    border-radius: 24px;
}

.submenu.columns .column {
    flex: 1;
    list-style: none;
}

.services-megamenu {
    background: #cc3333;
    color: #ffffff;
    border-radius: 24px;
    padding: 28px 32px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
}

.services-megamenu__logos {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 12px;
}

.service-card-data {
    background-color: #ffffff;
    border-radius: 15px;
    padding: 6px 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    cursor: pointer;
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.service-card-data img {
    height: 150px;
    object-fit: contain;
}

.service-card-data p {
    margin-top: 10px;
    margin-bottom: 0;
    font-size: 14px;
    color: #333333;
}

.service-card-data:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
}

.services-megamenu__list ul {
    margin: 0;
    padding: 0;
    list-style: none;
}

.services-megamenu__list li + li {
    margin-top: 6px;
}

.services-megamenu__list a {
    display: block;
    font-size: 15px;
    color: #ffffff;
    padding: 4px 0;
}

.services-megamenu__list a:hover {
    text-decoration: underline;
}

.services-megamenu__view-all a {
    margin-top: 10px;
    font-weight: 600;
}
</style>
