<!-- resources/js/Pages/Index.vue -->
<template>
    <Head>
        <title>{{trans("Home") }} | {{seo.website_name}}</title>
    </Head>
    <app-layout>
        <!--        <section class="banner__area p-relative z-1">-->
        <!--            <div class="swiper banner_parallax-slider p-relative" v-if="slides.length">-->
        <!--                <div class="swiper-wrapper">-->
        <!--                    <div class="swiper-slide" v-for="(slide, index) in slides" :key="slide.id">-->
        <!--                        <div class="banner banner__space">-->
        <!--                            <div-->
        <!--                                class="banner__thumb-bg"-->
        <!--                                :data-background="slideBackground(slide, index)"-->
        <!--                                :style="{ backgroundImage: 'url(' + slideBackground(slide, index) + ')' }"-->
        <!--                            ></div>-->
        <!--                            <div class="container">-->
        <!--                                <div class="banner__space-shape-wrapper">-->

        <!--                                    <div class="banner__space-shape-wrapper-bottom-shape">-->
        <!--                                        <img :src="asset_path + 'images/banner-2/banner-2-botom-shape.svg'" alt="shape">-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->

        <!--                &lt;!&ndash; If we need navigation buttons (hero slides) &ndash;&gt;-->
        <!--                <div class="banner__navigation d-none d-lg-block">-->
        <!--                    &lt;!&ndash; Original arrow directions for hero slider &ndash;&gt;-->
        <!--                    <button class="banner__button-next">-->
        <!--                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">-->
        <!--                            <path d="M19 10H1" stroke="#001D08" stroke-width="2" stroke-linecap="round"-->
        <!--                                  stroke-linejoin="round"/>-->
        <!--                            <path d="M10 1L1 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round"-->
        <!--                                  stroke-linejoin="round"/>-->
        <!--                        </svg>-->
        <!--                    </button>-->

        <!--                    <button class="banner__button-prev">-->
        <!--                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">-->
        <!--                            <path d="M1 10H19" stroke="#001D08" stroke-width="2" stroke-linecap="round"-->
        <!--                                  stroke-linejoin="round"/>-->
        <!--                            <path d="M10 1L19 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round"-->
        <!--                                  stroke-linejoin="round"/>-->
        <!--                        </svg>-->
        <!--                    </button>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </section>-->

        <!-- Hero banner (single image/GIF instead of slides) -->
        <section class="hero-banner__area position-relative overflow-hidden">
            <!-- Background video -->
            <div class="hero-banner__bg" aria-hidden="true">
                <video class="hero-banner__video" autoplay muted loop playsinline>
                    <source :src="`${asset_path}/images/home.mp4`" type="video/mp4">
                </video>
            </div>
            <div class="hero-banner__overlay"></div>

            <!-- Hero content -->
            <div class="container h-100">
                <div class="row align-items-center justify-content-center text-center h-100">
                    <div class="col-xl-10 col-lg-11">
                        <h1 class="hero-banner__title mt-15">
                            <span>
                                {{ trans('Sham Vision…') }} <span
                                style="color: #CC3333"> {{ trans('Your logo shines with us') }} </span>
                            </span>
                        </h1>

                        <p class="hero-banner__subtitle">
                            <span>
                                {{
                                    trans('We showcase your logo and identity in a professional manner, creating a strong visual presence that reflects you and places your brand where it deserves to be.')
                                }}
                            </span>
                        </p>

                        <div class="hero-banner__cta d-flex flex-wrap justify-content-center mb-3">

                            <Link
                                :href="route('contact-us')"
                                class="rr-btn"
                            >
                                {{ trans('Get a price quote') }}
                            </Link>
                        </div>

                        <!-- Statistics inside hero -->
                        <div class="hero-banner__stats d-none d-lg-block">
                            <div class="row g-3 justify-content-center">
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                                    <div class="latest-counter__counter-box wow fadeInLeft animated"
                                         data-wow-delay="1s">
                                        <div class="latest-counter__content text-center">
                                            <div class="latest-counter__content__counter-img">
                                                <img :src="asset_path + 'images/counter/home1-counter-up-1.svg'"
                                                     alt="img not found">
                                            </div>
                                            <h5 dir="ltr"><span class="count">1500</span>+</h5>
                                            <span>{{ trans('Satisfied Customer') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                                    <div class="latest-counter__content text-center wow fadeInLeft animated"
                                         data-wow-delay="1.2s">
                                        <div class="latest-counter__content__counter-img">
                                            <img :src="asset_path + 'images/counter/home1-counter-up-2.svg'"
                                                 alt="img not found">
                                        </div>
                                        <h5 dir="ltr"><span class="count">10000</span>+</h5>
                                        <span>{{ trans('Completed Projects') }}</span>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                                    <div class="latest-counter__content text-center wow fadeInLeft animated"
                                         data-wow-delay="1.4s">
                                        <div class="latest-counter__content__counter-img man-icon">
                                            <img :src="asset_path + 'images/counter/home1-counter-up-3.svg'"
                                                 alt="img not found">
                                        </div>
                                        <h5 dir="ltr"><span class="count">260</span>+</h5>
                                        <span>{{ trans('Experienced Team') }}</span>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                                    <div class="latest-counter__content text-center wow fadeInLeft animated"
                                         data-wow-delay="1.6s">
                                        <div class="latest-counter__content__counter-img ellipse-icon">
                                            <img :src="asset_path + 'images/counter/home1-counter-up-4.svg'"
                                                 alt="img not found">
                                        </div>
                                        <h5 dir="ltr"><span class="count">12</span>+</h5>
                                        <span>{{ trans('Years Of Experience') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rr-btn hero-banner__btn hero-banner__btn--outline d-inline-block d-lg-none"
                            @click="scrollToSection('home-explore')"
                        >
                            <span><i class="fa-thin fa-chevrons-down fa-lg "></i></span>
                        </button>

                    </div>
                </div>
            </div>
        </section>

              <section
            v-if="clientsWithMinLength.length"
            class="trusted-by__area section-space overflow-hidden py-0 mt-5"
        >
            <div class="container">
<!--                <div class="blog-top heading-space2 justify-content-center mb-40">-->
<!--                    <div class="latest-blog__title-wrapper text-center">-->
<!--                        <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s">-->
<!--                            {{ trans('Trusted by') }}-->
<!--                        </h6>-->
<!--                        <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">-->
<!--                            {{ trans('Trusted by leading brands') }}-->
<!--                        </h2>-->
<!--                    </div>-->
<!--                </div>-->

                <div class="swiper trusted-by__slider">
                    <div class="swiper-wrapper align-items-center">
                        <div
                            v-for="client in clientsWithMinLength"
                            :key="client.id + '-' + client._repeatKey"
                            class="swiper-slide trusted-by__slide"
                        >
                            <div class="trusted-by__item">
                                <div class="trusted-by__logo-wrapper">
                                    <a
                                        v-if="client.link"
                                        :href="client.link"
                                        target="_blank"
                                        rel="noopener"
                                        class="trusted-by__logo-link"
                                    >
                                        <img
                                            :src="storage_path + client.image"
                                            :alt="translatedClientName(client)"
                                            class="trusted-by__logo"
                                            loading="lazy"
                                        />
                                    </a>
                                    <div v-else class="trusted-by__logo-link">
                                        <img
                                            :src="storage_path + client.image"
                                            :alt="translatedClientName(client)"
                                            class="trusted-by__logo"
                                            loading="lazy"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- services-5__area start -->
        <section id="home-explore" class="services-5__area section-space position-relative" v-if="services.length">
            <div class="container custom-container">
                <!-- Services section title (matching Blog Posts design) -->
                <div class="blog-top heading-space2 justify-content-center mb-40">
                    <div class="latest-blog__title-wrapper text-center">
                        <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s">
                            <i class="fa fa-briefcase mx-1"></i> {{ trans('Our Services') }}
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
                                    <h2 class="services__item__title">
                                        <Link
                                            v-if="service.slug"
                                            :href="route('services.show', service.slug)"
                                        >
                                            {{ service.title?.[locale] || service.title }}
                                        </Link>
                                        <span v-else>
                                            {{ service.title?.[locale] || service.title }}
                                        </span>
                                    </h2>
                                    <span v-if="service.items_count">
                                        {{ service.items_count }} {{ trans('Items') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- If we need navigation buttons (services slider) -->
            <div class="banner__navigation banner__navigation-3 services-5__navigation mt-10">
                <!-- NEXT button -->
                <button class="banner__button-next services-5__button services-5__button-next">
                    <!-- In Arabic (RTL) show right-pointing arrow for next -->
                    <svg v-if="locale === 'ar'" width="20" height="20" viewBox="0 0 20 20" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 10H19" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M10 1L19 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <!-- In English (LTR) keep original design: left-pointing arrow for next -->
                    <svg v-else width="20" height="20" viewBox="0 0 20 20" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 10H1" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M10 1L1 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>

                <!-- PREV button -->
                <button class="banner__button-prev services-5__button services-5__button-prev">
                    <!-- In Arabic (RTL) show left-pointing arrow for prev -->
                    <svg v-if="locale === 'ar'" width="20" height="20" viewBox="0 0 20 20" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 10H1" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M10 1L1 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <!-- In English (LTR) keep original design: right-pointing arrow for prev -->
                    <svg v-else width="20" height="20" viewBox="0 0 20 20" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 10H19" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M10 1L19 10L10 19" stroke="#001D08" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </section>
        <section class="latest-about2__area section-space overflow-hidden">
            <div class="container p-relative z-index-1">
                <div class="latest-about2__all-shape">
                    <div class="latest-about2__all-shape-bg-shape">
                        <img class="upDown-bottom" :src="asset_path + 'images/about-us/about2-bg-shape.svg'"
                             alt="img not found">
                    </div>
                    <div class="latest-about2__all-shape-circle-shape">
                        <img class="zooming" :src="asset_path + 'images/about-us/logo-thump.svg'"
                             alt="img not found">
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="latest-about2__content">
                            <h6 class="latest-about2__content-subtitle">{{ trans('About Us') }}</h6>
                            <h2 class="latest-about2__content-title">
                                {{ trans('More than 12 years of experience in the field') }}</h2>
                            <div class="latest-about2__content-description">
                                <p>
                                    {{
                                        trans('Sham Vision is one of the leading companies in Syria, with more than 10 years of experience in providing comprehensive and innovative solutions that meet the needs of the advertising and publicity sector. The company has branches in Damascus, Aleppo, and the Idlib region, providing all printing and advertising supplies, including raw materials, inks, and the latest specialized machinery. Thanks to its exclusive agencies from leading Chinese companies, the company guarantees high-quality products at competitive prices. The organization continuously strives to enhance its leadership by expanding its network and focusing on innovation and quality in its services')
                                    }}</p>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6 mt-3">
                        <div class="latest-about2__media">
                            <div class="latest-about2__media-img1 mt-10">
                                <img :src="storage_path  + settings.about_us_img1" class="img-fluid"
                                     alt="img not found">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trusted by (Clients slider) -->

<!--        <div class="latest-cta2__area section-space d-none d-md-block" v-show="settings.hero_img"-->
<!--             :style="{ backgroundImage: `url('${storage_path + settings.hero_img}')` }">-->
<!--        </div>-->

             <!-- FAQs area start -->
        <FaqSection :faqs="faqs"/>
        <!-- FAQs area end -->
        <!-- Brand area start -->
        <PartnersBrand/>
        <!-- Brand area end -->



        <!-- blog-news area start -->
        <section class="latest-blog__area section-space overflow-hidden latest-blog-bg mt-0">
            <div class="container">
                <div class="blog-top heading-space2">
                    <div class="latest-blog__title-wrapper">
                        <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s"><i
                            class="fa fa-newspaper mx-1"></i> {{ trans('Blog Posts') }}</h6>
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
                                                        <Link
                                                            :href="route('blogs.index', { category: post.category.slug })"><i
                                                            class="fa-regular fa-tag"></i> {{
                                                                post.category.name[locale]
                                                            }}</Link></span>
                                                </div>

                                                <div class="latest-blog__item-text-bottom">
                                                    <Link :href="route('blogs.show' , post.slug)"><h4>
                                                        {{ post.title[locale] }}</h4>
                                                    </Link>
                                                    <Link :href="route('blogs.show', post.slug)"
                                                          class="readmore d-flex align-items-center">
                                                        {{ trans('Read More') }}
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
import {usePage, useForm, Link, Head} from '@inertiajs/vue3'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const settings = computed(() => page.props.settings)
const asset_path = computed(() => page.props.asset_path || '')
const storage_path = computed(() => page.props.storage_path || '')
const locale = computed(() => page.props.locale)
const posts = computed(() => page.props.posts || [])
const services = computed(() => page.props.services || [])
const slides = computed(() => page.props.slides || [])
const clients = computed(() => page.props.clients || [])
const faqs = computed(() => page.props.faqs || [])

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

// Smooth scroll to section by id (used for "Explore More" button)
const scrollToSection = (id) => {
    if (typeof window === 'undefined') return;

    const el = document.getElementById(id);
    if (!el) return;

    const rect = el.getBoundingClientRect();
    const start = window.pageYOffset;
    const offset = start + rect.top - 80; // adjust for header
    const duration = 1200; // <-- make longer for slower scroll
    const startTime = performance.now();

    const animate = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // smooth easing

        window.scrollTo(0, start + (offset - start) * eased);

        if (progress < 1) {
            requestAnimationFrame(animate);
        }
    };

    requestAnimationFrame(animate);
};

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

// Clients slider helpers
const translatedClientName = (client) => translateField(client.name)

// Ensure at least 5 items in slider by repeating clients array if needed
const clientsWithMinLength = computed(() => {
    const raw = clients.value || []
    if (!raw.length) return []

    const min = 5
    const result = []
    let repeatKey = 0

    while (result.length < min) {
        for (const c of raw) {
            result.push({
                ...c,
                _repeatKey: repeatKey,
            })
            if (result.length >= min) break
        }
        repeatKey++
        if (repeatKey > 5) break // safety guard
    }

    return result
})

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
                    const duration = 8000; // ms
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

            // Initialize Trusted by (clients) Swiper
            const clientsEl = document.querySelector('.trusted-by__slider');
            if (clientsEl && !clientsEl.swiper && clientsWithMinLength.value.length) {
                const count = clientsWithMinLength.value.length;
                new window.Swiper('.trusted-by__slider', {
                    slidesPerView: 5,
                    spaceBetween: 30,
                    loop: count > 5,
                    autoplay: count > 5 ? {
                        delay: 2200,
                        disableOnInteraction: false,
                    } : false,
                    breakpoints: {
                        1400: {
                            slidesPerView: 5,
                        },
                        1200: {
                            slidesPerView: 4,
                        },
                        992: {
                            slidesPerView: 3,
                        },
                        768: {
                            slidesPerView: 3,
                        },
                        576: {
                            slidesPerView: 2,
                        },
                        0: {
                            slidesPerView: 2,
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
import PartnersBrand from '@/Components/PartnersBrand.vue'
import FaqSection from '@/Components/FaqSection.vue'

export default {
    components: {
        AppLayout
    }

};
</script>

<style scoped>
/* Hero banner styles */
.hero-banner__area {
    min-height: calc(100vh - 100px);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    color: #fff;
    height: 100vh;
}

.hero-banner__bg {
    position: absolute;
    inset: 0;
}

.hero-banner__video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-banner__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(0, 0, 0, 0.80), rgba(0, 0, 0, 0.45));
}

.hero-banner__title {
    padding: 80px 50px 20px;
    position: relative;
    color: #fff;
    font-weight: 700;
}

.hero-banner__subtitle {
    position: relative;
    color: #ffffff;
    max-width: 800px;
    margin: 0 auto 1.3rem;
   font-size: 2rem;
}

.hero-banner__cta {
    position: relative;
    gap: 14px;
}

.hero-banner__btn {
    border-radius: 999px;
    padding: 0.85rem 1.9rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 0.98rem;
}


.hero-banner__btn--outline {
    background-color: transparent;
    border: 1px solid #ffffff;
    color: #ffffff;
}

.hero-banner__btn--outline:hover {
    background-color: rgba(255, 255, 255, 0.12);
}

.hero-banner__stats {
    position: relative;
    margin-top: 2.5rem;
}

.hero-banner__stats .latest-counter__counter-box,
.hero-banner__stats .latest-counter__content {

    border-radius: 18px;
    padding: 18px 14px;
}


.hero-banner__stats .latest-counter__content span {
    color: #ffffff;
}

@media (max-width: 991.98px) {
    .hero-banner__area {
        min-height: 70vh;
    }

    .hero-banner__btn--outline {
        margin-top: 50px;
    }

    .hero-banner__title {
        margin-top: 0;
    }
}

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

/* Trusted by (clients) slider */
.trusted-by__area {
    padding-top: 0;
    padding-bottom: 80px;
}

.trusted-by__slider {
    padding: 10px 0 20px;
}

.trusted-by__slide {
    display: flex;
    align-items: center;
    justify-content: center;
}

.trusted-by__item {
    padding: 12px 16px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.04);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.trusted-by__item:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
}

.trusted-by__logo-wrapper {
    max-width: 120px;
    max-height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.trusted-by__logo-link {
    display: flex;
    align-items: center;
    justify-content: center;
}

.trusted-by__logo {
    max-width: 100%;
    max-height: 60px;
    object-fit: contain;
    filter: grayscale(35%);
    opacity: 0.9;
    transition: all 0.2s ease;
}

.trusted-by__item:hover .trusted-by__logo {
    filter: grayscale(0%);
    opacity: 1;
}

@media (max-width: 991.98px) {
    .trusted-by__area {
        padding-bottom: 60px;
    }
}
</style>
