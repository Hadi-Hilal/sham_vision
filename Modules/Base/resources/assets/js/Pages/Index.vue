<!-- resources/js/Pages/Index.vue -->
<template>
    <head>
        <title>{{trans("Home") }} | {{seo.website_name}}</title>
    </head>
    <app-layout>
        <section class="banner__area p-relative z-1">
            <div class="swiper banner_parallax-slider p-relative" v-if="slides.length">
                <div class="swiper-wrapper">
                    <div class="swiper-slide" v-for="(slide, index) in slides" :key="slide.id">
                        <div class="banner banner__space">
                            <div
                                class="banner__thumb-bg"
                                :data-background="slideBackground(slide, index)"
                                :style="{ backgroundImage: 'url(' + slideBackground(slide, index) + ')' }"
                            ></div>
                            <div class="container">
                                <div class="banner__space-shape-wrapper">
                                    <div class="banner__space-shape-wrapper-top-black-shape">
                                        <img :src="asset_path + 'images/banner-2/banner-2-top-black-shape.svg'" alt="shape">
                                    </div>
                                    <div class="banner__space-shape-wrapper-bottom-shape">
                                        <img :src="asset_path + 'images/banner-2/banner-2-botom-shape.svg'" alt="shape">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xxl-9 col-xl-9 col-lg-10">
                                        <div class="banner__content p-relative z-index-1">

                                            <h2 class="banner__title wow fade-in-bottom" data-wow-delay="400ms" v-if="translateSlideTitle(slide)">
                                                {{ translateSlideTitle(slide) }}
                                            </h2>
                                            <p class="h5 wow fade-in-bottom" data-wow-delay="400ms" v-if="translateSlideText(slide)">
                                                {{ translateSlideText(slide) }}
                                            </p>

                                            <div class="banner-home-2__btn__wrapper-2 d-flex flex-wrap mt-40 mt-md-35 mt-sm-30 mt-xs-25" v-if="translateSlideBtnText(slide)">
                                                <Link
                                                    v-if="slide.btn_link"
                                                    :href="slide.btn_link"
                                                    class="rr-btn btn-hover-white wow fadeInLeft animated"
                                                    data-wow-delay="1s"
                                                >
                                                    {{ translateSlideBtnText(slide) }}
                                                </Link>
                                                <span
                                                    v-else
                                                    class="rr-btn btn-hover-white wow fadeInLeft animated"
                                                    data-wow-delay="1s"
                                                >
                                                    {{ translateSlideBtnText(slide) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- If we need navigation buttons -->
                <div class="banner__navigation d-none d-lg-block">
                    <button class="banner__button-next">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 10H1" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 1L1 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <button class="banner__button-prev">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 10H19" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 1L19 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </section>


        <!-- services-5__area start -->
        <section class="services-5__area section-space position-relative" v-if="services.length">
            <div class="container custom-container">
                <!-- Services section title (matching Blog Posts design) -->
                <div class="blog-top heading-space2 justify-content-center mb-40">
                    <div class="latest-blog__title-wrapper text-center">
                        <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s">
                            {{ trans('Our Services') }}
                        </h6>
                        <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">
                            {{ trans('Discover What We Offer') }}
                        </h2>
                    </div>
                </div>

                <!-- Services slider -->
                <div class="swiper services-5__active">
                    <div class="swiper-wrapper">
                        <div
                            class="swiper-slide"
                            v-for="service in services"
                            :key="service.id || service.slug"
                        >
                            <div class="services-1__item">
                                <div class="services__item__thumb-border">
                                    <div class="services__item__thumb">
                                        <Link
                                            v-if="service.slug"
                                            :href="route('services.show', service.slug)"
                                        >
                                            <img
                                                :src="service.image_link"
                                                :alt="service.title?.[locale] || service.title"
                                            >
                                        </Link>
                                        <img
                                            v-else
                                            :src="service.image_link"
                                            :alt="service.title?.[locale] || service.title"
                                        >
                                    </div>
                                </div>
                                <div class="services__item__text text-center">
                                    <h4 class="services__item__title">
                                        <Link
                                            v-if="service.slug"
                                            :href="route('services.show', service.slug)"
                                        >
                                            {{ service.title?.[locale] || service.title }}
                                        </Link>
                                        <span v-else>
                                            {{ service.title?.[locale] || service.title }}
                                        </span>
                                    </h4>
                                    <span v-if="service.items_count">
                                        {{ service.items_count }} {{ trans('Items') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- If we need navigation buttons -->
            <div class="banner__navigation banner__navigation-3 services-5__navigation mt-5">
                <button class="banner__button-next services-5__button services-5__button-next">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 10H1" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M10 1L1 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <button class="banner__button-prev services-5__button services-5__button-prev">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 10H19" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M10 1L19 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </section>

        <section class="latest-counter__area section-space latest-counter-bg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="latest-counter__counter-box wow fadeInLeft animated" data-wow-delay="1s">
                            <div class="latest-counter__content text-center">
                                <div class="latest-counter__content__counter-img mt-40">
                                    <img :src="asset_path + 'images//counter/home1-counter-up-1.svg'"
                                         alt="img not found">
                                </div>
                                <h5 dir="ltr"><span class="count">1500</span>+</h5>
                                <span>{{ trans('Satisfied Customer') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="latest-counter__content text-center wow fadeInLeft animated" data-wow-delay="1.2s">
                            <div class="latest-counter__content__counter-img">
                                <img :src="asset_path + 'images//counter/home1-counter-up-2.svg'" alt="img not found">
                            </div>
                            <h5 dir="ltr"><span class="count">10000</span>+</h5>
                            <span>{{ trans('Completed Projects') }}</span>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="latest-counter__content text-center wow fadeInLeft animated" data-wow-delay="1.4s">
                            <div class="latest-counter__content__counter-img man-icon">
                                <img :src="asset_path + 'images//counter/home1-counter-up-3.svg'" alt="img not found">
                            </div>
                            <h5 dir="ltr"><span class="count">260</span>+</h5>
                            <span>{{ trans('Experienced Team') }}</span>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="latest-counter__content text-center wow fadeInLeft animated" data-wow-delay="1.6s">
                            <div class="latest-counter__content__counter-img ellipse-icon">
                                <img :src="asset_path + 'images//counter/home1-counter-up-4.svg'" alt="img not found">
                            </div>
                            <h5 dir="ltr"><span class="count">10</span>+</h5>
                            <span>{{ trans('Years Of Experience') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- latest-counter area start -->

               <!-- Brand area start -->
        <section class="main-brand__area section-space ">
            <div class="brand__area">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <!-- Brand section title (matching Blog Posts design) -->
                            <div class="blog-top heading-space2 justify-content-center mb-40">
                                <div class="latest-blog__title-wrapper text-center">
                                    <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s">
                                        {{ trans('Our Partners') }}
                                    </h6>
                                    <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">
                                        {{ trans('One Group. Multiple Specializations') }}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="swiper brand__active wow fadeIn" data-wow-delay=".3s">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="brand__item text-center  wow fadeIn animated" data-wow-delay=".1s">
                                            <div class="brand__thumb">
                                                <img class="img-fluid"
                                                     :src="asset_path + 'images/partners/Shamex.png'"
                                                     alt="Shamex">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand__item text-center  wow fadeIn animated" data-wow-delay=".2s">
                                            <div class="brand__thumb">
                                                <img class="img-fluid"
                                                     :src="asset_path + 'images/partners/Sham_Media.png'"
                                                     alt="Sham Media">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand__item text-center  wow fadeIn animated" data-wow-delay=".3s">
                                            <div class="brand__thumb">
                                                <img class="img-fluid"
                                                     :src="asset_path + 'images/partners/Ali_Pasha.png'"
                                                     alt="Ali Pasa">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Brand area end -->
    <div class="latest-cta2__area latest-counter-bg p-relative overflow-hidden " >
        <div class="container overflow-hidden position-relative z-index-1">
            <div class="row">
                <div class="col-xl-12">
                    <div class="latest-cta2__content text-center">
                        <h2 class="latest-cta2__content-title mt-3">{{trans('Need urgent printing? Get in touch — our team delivers fast and flawlessly')}}</h2>
                        <p class="latest-cta2__content-description mb-40 text-white opacity">{{trans('Feel Free')}}, <Link :href="route('contact-us')">{{trans('Contact Us')}}</Link></p>

                    </div>
                </div>
            </div>
        </div>
    </div>
        <!-- blog-news area start -->
        <section class="latest-blog__area section-space overflow-hidden latest-blog-bg mt-0">
            <div class="container">
                <div class="blog-top heading-space2">
                    <div class="latest-blog__title-wrapper">
                        <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s">{{ trans('Blog Posts') }}</h6>
                        <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">
                            {{ trans('Read Latest News & Blogs') }}</h2>
                    </div>
                    <div class="latest-blog__button-right fadeInRight animated" data-wow-delay=".3s">
                        <button class="small-btn small-btn-transparent blog__slider-button-prev">
                            <svg width="10" height="18" viewBox="0 0 10 18" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 17L1 9L9 1" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button class="small-btn small-btn-transparent blog__slider-button-next">
                            <svg width="10" height="18" viewBox="0 0 10 18" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 17L9 9L1 1" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="latest-blog__item mb-30 wow fadeInLeft animated" data-wow-delay=".8s">
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <div v-if="posts.length === 0" class="swiper-slide">
                                        <div class="text-center p-4">
                                            <p>{{ trans('No blog posts available at the moment.') }}</p>
                                        </div>
                                    </div>
                                    <div v-for="post in posts" :key="post.id"
                                         class="swiper-slide latest-blog__item-slide pb-30">
                                        <div class="latest-blog__item-slide-inner">
                                            <div class="latest-blog__item-media">
                                                <Link :href="route('blogs.show' , post.slug)">
                                                    <img
                                                        :src="post.image_link"
                                                        :alt="post.title" class="img-fluid">
                                                </Link>
                                            </div>
                                            <div class="latest-blog__item-text news">
                                                <div class="latest-blog__item-text-meta d-flex">
                                                    <div class="latest-blog__item-text-meta-calender">
                                                        <h4>{{ formatDate(post.created_at, 'day') }}</h4>
                                                        <p>{{ formatDate(post.created_at, 'month') }}</p>
                                                    </div>
                                                    <span>
                                                        <Link :href="route('blogs.index', { category: post.category.slug })"><i
                                                        class="fa-regular fa-tag"></i> {{ post.category.name[locale] }}</Link></span>
                                                </div>

                                                <div class="latest-blog__item-text-bottom">
                                                    <Link :href="route('blogs.show' , post.slug)"><h4>{{ post.title[locale] }}</h4>
                                                    </Link>
                                                    <Link :href="route('blogs.show', post.slug)"
                                                       class="readmore d-flex align-items-center">{{ trans('Read More') }}
                                                        <i :class="arrowIcon"></i></Link>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- blog-news area end -->




<!--        &lt;!&ndash; latest-newsletter area start &ndash;&gt;-->
<!--        <section class="latest-newsletter__area section-spaceoverflow-hidden latest-newsletter-bg">-->
<!--            <div class="container p-relative">-->
<!--                <div class="latest-newsletter__all-shape">-->
<!--                    <div class="latest-newsletter__pen-shape">-->
<!--                        <img class="zooming" :src="asset_path + 'images//newsletter/pen.svg'" alt="img not found">-->
<!--                    </div>-->
<!--                    <div class="latest-newsletter__bg-shape">-->
<!--                        <img class="upDown" :src="asset_path + 'images//newsletter/bg-Frame.svg'" alt="img not found">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="row">-->
<!--                    <div class="col-xl-12">-->
<!--                        <div class="latest-newsletter__content text-center">-->
<!--                            <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">-->
<!--                                {{ trans('Subscribe To Our Newsletter') }}</h2>-->
<!--                            <p class="title wow fadeInLeft animated" data-wow-delay=".1s">-->
<!--                                {{ trans('Professional printing services can provide you with high-quality prints that will look great and last a long time. We have the equipment and expertise.') }}</p>-->
<!--                            <form @submit.prevent="handleSubscribe"-->
<!--                                  class="search custom-search d-flex wow fadeInRight animated" data-wow-delay=".4s">-->
<!--                                <input-->
<!--                                    type="email"-->
<!--                                    v-model="subscribeForm.email"-->
<!--                                    :placeholder="trans('Your Email')"-->
<!--                                    :class="{ 'error': subscribeForm.errors.email }"-->
<!--                                    :disabled="subscribeForm.processing"-->
<!--                                    required-->
<!--                                    autocomplete="email">-->
<!--                                <button-->
<!--                                    type="submit"-->
<!--                                    class="rr-btn"-->
<!--                                    :disabled="subscribeForm.processing || !subscribeForm.email || !subscribeForm.email.trim()"-->
<!--                                    :class="{ 'opacity-50': subscribeForm.processing }">-->
<!--                                    <span v-if="subscribeForm.processing">{{ trans('Subscribing...') }}</span>-->
<!--                                    <span v-else>{{ trans('Subscribe Now') }} <i class="fa fa-send mx-1"></i></span>-->
<!--                                </button>-->
<!--                            </form>-->
<!--                            <div v-if="subscribeForm.errors.email" class="mt-3 text-danger" style="min-height: 20px;">-->
<!--                                {{ subscribeForm.errors.email }}-->
<!--                            </div>-->
<!--                            <div v-if="subscribeSuccess" class="mt-3 text-success" style="min-height: 20px;">-->
<!--                                {{ trans('Thank you for subscribing!') }}-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </section>-->
<!--        &lt;!&ndash; latest-newsletter area end &ndash;&gt;-->
    </app-layout>
</template>

<script setup>
import {computed, onMounted, nextTick, ref} from 'vue'
import {usePage, useForm, Link} from '@inertiajs/vue3'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale)
const posts = computed(() => page.props.posts || [])
const services = computed(() => page.props.services || [])
const slides = computed(() => page.props.slides || [])

const translateField = (value) => {
    if (!value) {
        return '';
    }

    // If it's already a string, just return it.
    if (typeof value === 'string') {
        return value;
    }

    // If it's an object/array of translations, pick the current locale if available.
    const loc = locale.value;
    if (typeof value === 'object' && value !== null) {
        if (value[loc]) {
            return value[loc];
        }
    }

    return '';
};

const translateSlideTitle = (slide) => translateField(slide.title);
const translateSlideText = (slide) => translateField(slide.text);
const translateSlideBtnText = (slide) => translateField(slide.btn_text);
const slideBackground = (slide, index) => {
    if (slide.image) {
        return `${page.props.storage_path || asset_path.value}slides/${slide.image}`.replace('slides/slides/', 'slides/');
    }
    // fallback to existing static images if no slide image
    const bgIndex = (index % 3) + 1;
    return asset_path.value + `images//banner-2/banner-2-bg-img-${bgIndex}.png`;
}
const subscribeSuccess = ref(false)

const subscribeForm = useForm({
    email: '',
})

const formatDate = (dateString, type = 'full') => {
    if (!dateString) return '';
    const date = new Date(dateString);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    if (type === 'day') {
        return date.getDate().toString().padStart(2, '0');
    } else if (type === 'month') {
        return months[date.getMonth()];
    }
    return date.toLocaleDateString();
}

// Handle subscribe form submission
const handleSubscribe = (e) => {
    // Prevent default form submission
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Validate email before submission
    if (!subscribeForm.email || !subscribeForm.email.trim()) {
        return false;
    }

    // Prevent multiple submissions
    if (subscribeForm.processing) {
        return false;
    }

    // Get the subscribe route - try route helper first, fallback to direct URL
    let subscribeUrl = '/subscribe';
    try {
        if (typeof route !== 'undefined' && route) {
            subscribeUrl = route('subscribe');
        } else {
            // Fallback to direct URL if route helper fails
            const locale = page.props.locale || '';
            subscribeUrl = locale ? `/${locale}/subscribe` : '/subscribe';
        }
    } catch (e) {
        // Fallback to direct URL if route helper fails
        const locale = page.props.locale || '';
        subscribeUrl = locale ? `/${locale}/subscribe` : '/subscribe';
    }

    subscribeForm.post(subscribeUrl, {
        preserveScroll: true,
        preserveState: true,
        only: [], // Don't reload any props
        onBefore: () => {
            subscribeSuccess.value = false;
        },
        onSuccess: () => {
            subscribeSuccess.value = true;
            subscribeForm.reset();
            subscribeForm.clearErrors();
            setTimeout(() => {
                subscribeSuccess.value = false;
            }, 5000);
        },
        onError: (errors) => {
            subscribeSuccess.value = false;
            // Errors are automatically handled by Inertia
        },
        onFinish: () => {
            // Form processing finished
        }
    });

    return false;
}

const arrowIcon = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-arrow-left'
        : 'fa-solid fa-arrow-right';
});

onMounted(() => {
    nextTick(() => {
        // Initialize simple count-up animation for latest-counter__content numbers
        try {
            if (typeof window !== 'undefined') {
                const counters = document.querySelectorAll('.latest-counter__content .count');

                const animateCount = (el) => {
                    if (!el || el.dataset.countInitialized === '1') return;

                    const rawText = el.textContent || '';
                    const target = parseInt(rawText.replace(/[^\d]/g, ''), 10);
                    if (!target || isNaN(target)) return;

                    el.dataset.countInitialized = '1';

                    // Increase duration for a slower, smoother count-up
                    const duration = 6000; // ms
                    const start = 0;
                    const startTime = performance.now();

                    const step = (now) => {
                        const progress = Math.min((now - startTime) / duration, 1);
                        const value = Math.floor(start + (target - start) * progress);
                        el.textContent = value.toString();

                        if (progress < 1) {
                            requestAnimationFrame(step);
                        } else {
                            el.textContent = target.toString();
                        }
                    };

                    requestAnimationFrame(step);
                };

                if (counters.length) {
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver((entries, obs) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    animateCount(entry.target);
                                    obs.unobserve(entry.target);
                                }
                            });
                        }, {threshold: 0.3});

                        counters.forEach((el) => observer.observe(el));
                    } else {
                        counters.forEach((el) => animateCount(el));
                    }
                }
            }
        } catch (e) {
            // Fail silently if the browser doesn't support required APIs
        }

        // Initialize Brand Swiper (Partners) - Show 3 slides
        if (window.Swiper) {
            const brandEl = document.querySelector('.brand__active');
            if (brandEl && !brandEl.swiper) {
                new window.Swiper('.brand__active', {
                    slidesPerView: 3,
                    spaceBetween: 30,
                    loop: true,
                    autoplay: {
                        delay: 2000,
                        disableOnInteraction: false,
                    },
                    breakpoints: {
                        1200: {
                            slidesPerView: 3,
                        },
                        992: {
                            slidesPerView: 3,
                        },
                        768: {
                            slidesPerView: 2,
                        },
                        576: {
                            slidesPerView: 2,
                        },
                        0: {
                            slidesPerView: 1,
                        },
                    },
                });
            }

            // Initialize Services Swiper
            const servicesEl = document.querySelector('.services-5__active');
            if (servicesEl && !servicesEl.swiper && services.value.length) {
                const servicesCount = services.value.length;
                new window.Swiper('.services-5__active', {
                    slidesPerView: 4,
                    spaceBetween: 30,
                    loop: servicesCount > 4,
                    autoplay: servicesCount > 4 ? {
                        delay: 2500,
                        disableOnInteraction: false,
                    } : false,
                    navigation: {
                        prevEl: '.services-5__button-prev',
                        nextEl: '.services-5__button-next',
                    },
                    breakpoints: {
                        1400: {
                            slidesPerView: 4,
                        },
                        1200: {
                            slidesPerView: 3,
                        },
                        992: {
                            slidesPerView: 3,
                        },
                        768: {
                            slidesPerView: 2,
                        },
                        0: {
                            slidesPerView: 1,
                        },
                    },
                });
            }

            // Initialize Blog Swiper - Show 3 slides
            const blogEl = document.querySelector('.mySwiper');
            if (blogEl && !blogEl.swiper) {
                const postsCount = posts.value.length;
                new window.Swiper('.mySwiper', {
                    slidesPerView: 3,
                    spaceBetween: 30,
                    loop: postsCount > 3, // Only loop if we have more than 3 posts
                    autoplay: postsCount > 3 ? {
                        delay: 3000,
                        disableOnInteraction: false,
                    } : false,
                    navigation: {
                        prevEl: '.blog__slider-button-prev',
                        nextEl: '.blog__slider-button-next',
                    },
                    breakpoints: {
                        1200: {
                            slidesPerView: 3,
                        },
                        992: {
                            slidesPerView: 3,
                        },
                        768: {
                            slidesPerView: 2,
                        },
                        576: {
                            slidesPerView: 2,
                        },
                        0: {
                            slidesPerView: 1,
                        },
                    },
                });
            }
        }
    });
});

</script>

<script>


import AppLayout from '@/Layouts/App.vue';

export default {
    components: {
        AppLayout
    }

};
</script>

<style scoped>
/* Add styles specific to the Index page here */
.rr-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

.rr-btn.opacity-50 {
    opacity: 0.5;
}

input[type="email"]:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

input[type="email"].error {
    border-color: #dc3545;
}

.search.custom-search {
    justify-content: center;
    gap: 10px;
}

.search.custom-search input {
    flex: 0 0 auto;
    min-width: 300px;
}

.search.custom-search button {
    flex: 0 0 auto;
    white-space: nowrap;
}
</style>
