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
            <div class="container-fluid">
                <div class="mega__menu-wrapper p-relative">
                    <div class="header__main px-5">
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
                                                    :href="route('home')"
                                                    class="main-nav-home main-nav-link"
                                                >

                                                    <span class="main-nav-home-text">
                                                        {{ trans("Home") }}
                                                    </span>
                                                </Link>
                                            </li>

                                            <li class="has-dropdown"
                                                :class="{ active: isActive('services.index') || isActive('services.show') }">
                                                <Link
                                                    :href="route('services.index')"
                                                    class="main-nav-link"
                                                >
                                                    {{ trans('Our Services') }}
                                                </Link>
                                                <ul class="submenu">

                                                    <li v-for="service in servicesList" :key="service.id">
                                                        <Link :href="getServiceUrl(service)">
                                                            {{ service.title[locale] || service.title }}
                                                        </Link>
                                                    </li>
                                                    <li class="services-megamenu__view-all">
                                                        <Link :href="route('services.index')">
                                                            <strong>{{ trans('View All Services') }}</strong>
                                                        </Link>
                                                    </li>


                                                </ul>
                                            </li>
                                            <li :class="{ active: isActive('projects.index') || isActive('projects.show') }">
                                                <Link
                                                    :href="route('projects.index')"
                                                    class="main-nav-link"
                                                >
                                                    {{ trans('Our Projects') }}
                                                </Link>
                                            </li>

                                            <li :class="{ active: isActive('our-clients') }">
                                                <Link
                                                    :href="route('our-clients')"
                                                    class="main-nav-link"
                                                >
                                                    {{ trans('Our Clients') }}
                                                </Link>
                                            </li>

                                            <!--                                            <li class="has-dropdown  d-none d-lg-inline">-->
                                            <!--                                                <Link href="#">{{ trans('Our Partners') }}</Link>-->
                                            <!--                                                <ul class="submenu partners-menu-cards">-->
                                            <!--                                                    <div class="services-megamenu__logos">-->
                                            <!--                                                        <div-->
                                            <!--                                                            v-for="card in serviceCards"-->
                                            <!--                                                            :key="card.alt"-->
                                            <!--                                                            class="service-card-data"-->
                                            <!--                                                            @click="openExternal(card.url)"-->
                                            <!--                                                        >-->
                                            <!--                                                            <div class="service-card-inner">-->
                                            <!--                                                                <div class="service-card-front">-->
                                            <!--                                                                    <img-->
                                            <!--                                                                        class="img-fluid"-->
                                            <!--                                                                        :src="asset_path + card.src"-->
                                            <!--                                                                        :alt="card.alt"-->
                                            <!--                                                                    >-->
                                            <!--                                                                </div>-->
                                            <!--                                                                <div class="service-card-back">-->
                                            <!--                                                                    <p>{{ card.textKey }}</p>-->
                                            <!--                                                                </div>-->
                                            <!--                                                            </div>-->
                                            <!--                                                        </div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                </ul>-->
                                            <!--                                            </li>-->

                                            <li :class="{ active: isActive('about-us') }">
                                                <Link
                                                    :href="route('about-us')"
                                                    class="main-nav-link"
                                                >
                                                    {{ trans("About Us") }}
                                                </Link>
                                            </li>

                                            <li :class="{ active: isActive('contact-us') }">
                                                <Link
                                                    :href="route('contact-us')"
                                                    class="main-nav-link"
                                                >
                                                    {{ trans("Contact Us") }}
                                                </Link>
                                            </li>

                                            <li>
                                                <a
                                                    href="https://jobs.shamadvertising.com"
                                                    class="main-nav-link" target="_blank"
                                                >
                                                    {{ trans("Our Jobs") }}
                                                </a>
                                            </li>

                                            <li class="has-dropdown" :class="pages.length === 0 ? 'd-none' : ''">
                                                <Link
                                                    :href="pages.length ? route('page.view' , pages[0].slug) : '#'"
                                                    class="main-nav-link"
                                                >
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

                                            <li v-if="auth?.type === 'admin'"
                                                :class="{ active: isActive('admin.dashboard.index') }">
                                                <a
                                                    :href="route('admin.dashboard.index')"
                                                    class="nav-link main-nav-link"
                                                >
                                                    {{ trans("Dashboard") }}
                                                </a>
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

    <!-- Cookie consent banner -->
    <div
        v-if="showCookieBanner"
        class="cookie-banner"
        :class="{'cookie-banner-rtl': locale === 'ar'}"
    >
        <div class="cookie-banner__text">
            {{ trans('We use cookies to improve your experience. By using our site, you agree to our cookie policy.') }}
        </div>
        <div class="cookie-banner__actions">
            <button
                type="button"
                class="cookie-banner__btn cookie-banner__btn-accept"
                @click="acceptCookies"
            >
                {{ trans('Accept') }}
            </button>
            <button
                type="button"
                class="cookie-banner__btn cookie-banner__btn-decline"
                @click="hideCookieBanner"
            >
                {{ trans('Close') }}
            </button>
        </div>
    </div>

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
                    <div class="col-md-3">
                        <div class="footer__widget footer__widget-item-1">
                            <div class="footer__widget-title">
                                <h4>{{ trans('Follow Us') }}</h4>
                            </div>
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

                    <div class="col-lg-4 col-md-5 col-sm-6">
                        <div class="footer__widget footer__widget-item-2">
                            <div class="footer__widget-title">
                                <h4>{{ trans('About Us') }}</h4>
                            </div>
                            <div class="footer__content">
                                <p class="text-white">{{ seo.about_us }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="footer__widget footer__widget-item-3">
                            <div class="footer__widget-title">
                                <h4>{{ trans('Quick Links') }}</h4>
                            </div>
                            <div class="footer__link">
                                <ul class="text-white">
                                    <Link :href="route('services.index')">
                                        <i :class="iconDirection"></i> {{ trans("Our Services") }}
                                    </Link>
                                    <Link :href="route('projects.index')">
                                        <i :class="iconDirection"></i> {{ trans("Our Projects") }}
                                    </Link>

                                    <Link :href="route('our-clients')">
                                        <i :class="iconDirection"></i> {{ trans("Our Clients") }}
                                    </Link>
                                    <Link :href="route('blogs.index')">
                                        <i :class="iconDirection"></i> {{ trans("Blogs") }}
                                    </Link>
                                  <Link :href="route('testimonials.rate-us')">
                                        <i :class="iconDirection"></i> {{ trans("Rate Us") }}
                                    </Link>

                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="footer__widget footer__widget-item-4">
                            <div class="footer__widget-title">
                                <h4></h4>
                            </div>
                            <div class="footer__link">
                                <ul class="text-white">
                                    <Link :href="route('about-us')">
                                        <i :class="iconDirection"></i> {{ trans("About Us") }}
                                    </Link>

                                    <Link :href="route('testimonials.index')">
                                        <i :class="iconDirection"></i> {{ trans("Testimonials") }}
                                    </Link>

                                    <a
                                        href="https://jobs.shamadvertising.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <i :class="iconDirection"></i> {{ trans("Our Jobs") }}
                                    </a>
                                    <Link :href="route('contact-us')">
                                        <i :class="iconDirection"></i> {{ trans("Contact Us") }}
                                    </Link>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="footer__bottom-wrapper footer__bottom-home-1-bg">
                <div class="container">
                    <div class="footer__bottom">
                        <div class="footer__copyright">
                            <p>{{ trans('All rights are reserved') }} 2026 © <strong
                                style="color: #cc4444">{{ seo.website_name }}</strong></p>
                        </div>

                        <div class=" footer__copyright">
                            <p class="text-white">{{ trans('Developed By') }} 🤍 <a class="fw-bold"
                                                                                   style="color: #cc4444"
                                                                                   target="_blank"
                                                                                   href="http://sham-media.net">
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
const showCookieBanner = ref(false)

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
        src: 'images/partners/ali_pasha.png',
        alt: 'Ali Pasha',
        textKey: trans('Start online shopping'),
    },
    {
        url: 'https://shamexstore.com',
        src: 'images/partners/shamex.png',
        alt: 'Shamex',
        textKey: trans('Start your business'),
    },
    {
        url: 'http://sham-media.net',
        src: 'images/partners/sham_media.png',
        alt: 'Sham Media',
        textKey: trans('Start your digital excellence'),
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

const COOKIE_CONSENT_KEY = 'cookie_consent_status';

const initCookieBanner = () => {
    if (typeof window === 'undefined') return;
    try {
        const stored = window.localStorage.getItem(COOKIE_CONSENT_KEY);
        showCookieBanner.value = stored !== 'accepted';
    } catch (e) {
        showCookieBanner.value = true;
    }
};

const acceptCookies = () => {
    try {
        window.localStorage.setItem(COOKIE_CONSENT_KEY, 'accepted');
    } catch (e) {
        // ignore write errors
    }
    showCookieBanner.value = false;
};

const hideCookieBanner = () => {
    showCookieBanner.value = false;
};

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

    // Initialize cookie banner visibility based on previous consent
    initCookieBanner();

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
    background: rgba(0, 0, 0, 0.15);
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

[dir='rtl'] .s-soft a {
    border-radius: 8px 0 0 8px;
}

[dir='ltr'] .s-soft a {
    border-radius: 0 8px 8px 0;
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


/* Official Facebook Navy Blue */
.bg-facebook {
    background-color: #1877F2;
}

/* Official Telegram Sky Blue */
.bg-telegram {
    background-color: #24A1DE;
}

/* Official Instagram Gradient */
/* Note: Since Instagram uses a gradient, a linear-gradient is more authentic */
.bg-instagram {
    background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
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
    flex-direction: row;
    align-items: stretch;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

.service-card-data {
    perspective: 1000px;
    cursor: pointer;
}

.service-card-inner {
    position: relative;
    width: 200px;
    height: 120px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    transition: transform 0.6s ease, box-shadow 0.3s ease;
    transform-style: preserve-3d;
    background-color: #ffffff;
}

.service-card-data:hover .service-card-inner {
    transform: rotateY(180deg);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.16);
}

.service-card-front,
.service-card-back {
    position: absolute;
    inset: 0;
    border-radius: 15px;
    backface-visibility: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
}

.service-card-front {
    background-color: #ffffff;
}

.service-card-back {
    background-color: #cc3333;

    transform: rotateY(180deg);
}

.service-card-front img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
}

.service-card-back p {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #ffffff;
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

.main-nav-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.main-menu li > .main-nav-link::before {
    content: '|';
    color: #ffffff;
    font-weight: 500;
    margin-right: 10px;
    opacity: 0;
    transform: translateY(-1px);
    transition: opacity 0.2s ease;
}

html[dir='rtl'] .main-menu li > .main-nav-link::before {
    margin-right: 0;
    margin-left: 12px;
}

.main-menu li.active > .main-nav-link::before {
    opacity: 1;
    -webkit-animation: flicker-3 2.5s linear infinite both;
    animation: flicker-3 2.5s linear infinite both;
}

.partners-menu-cards {
    padding: 24px !important;

}

.cookie-banner {
    position: fixed;
    left: 50%;
    bottom: 16px;
    transform: translateX(-50%);
    max-width: 600px;
    width: calc(100% - 32px);
    background: rgba(0, 0, 0, 0.92);
    color: #ffffff;
    padding: 14px 18px;
    border-radius: 12px;
    box-shadow: 0 14px 40px rgba(0, 0, 0, 0.4);
    z-index: 1100;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px 18px;
    font-size: 14px;
}

.cookie-banner__text {
    flex: 1 1 220px;
}

.cookie-banner__actions {
    display: flex;
    gap: 10px;
    flex-shrink: 0;
}

.cookie-banner__btn {
    border: none;
    border-radius: 999px;
    padding: 8px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.cookie-banner__btn-accept {
    background-color: #cc3333;
    color: #ffffff;
}

.cookie-banner__btn-accept:hover {
    background-color: #e04444;
}

.cookie-banner__btn-decline {
    background-color: transparent;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.5);
}

.cookie-banner__btn-decline:hover {
    background-color: rgba(255, 255, 255, 0.08);
}

.cookie-banner-rtl {
    direction: rtl;
    text-align: right;
}

.cookie-banner-rtl .cookie-banner__actions {
    flex-direction: row-reverse;
}

@media (max-width: 991px) {
    .cookie-banner {
        display: none;
    }
}

</style>
