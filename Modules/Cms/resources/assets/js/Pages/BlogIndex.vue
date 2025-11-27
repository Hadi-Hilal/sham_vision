<template>
    <head>
        <title>{{ trans("Blogs") }} | {{ seo.website_name }}</title>
    </head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">{{ trans("Blogs") }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')" >{{ trans("Home") }}</Link></span></li>
                                        <li class="active"><span>{{ trans("Blogs") }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- blog-news area start -->
        <section class="latest-blog__area mt-25 pb-90 overflow-hidden latest-blog-bg">
            <div class="container">
                <div class="row mb-minus-30">
                    <template v-if="blogs.data && blogs.data.length > 0">
                        <div v-for="blog in blogs.data" :key="blog.id" class="col-lg-4 col-md-6 mb-30">
                            <div class="swiper-slide latest-blog__item-slide">
                                <div class="latest-blog__item-slide-inner">
                                    <div class="latest-blog__item-media">
                                        <Link :href="route('blogs.show', blog.slug)">
                                            <img :src="blog.image_link" :alt="blog.title" class="img-fluid">
                                        </Link>
                                    </div>
                                    <div class="latest-blog__item-text news">
                                        <div class="latest-blog__item-text-meta d-flex">
                                            <div class="latest-blog__item-text-meta-calender">
                                                <h4>{{ blog.created_at_day }}</h4>
                                                <p>{{ blog.created_at_month }}</p>
                                            </div>
                                            <span>
                                                <Link :href="route('blogs.index', { category: blog.category.slug })"><i
                                                        class="fa-regular fa-tag"></i> {{ blog.category.name }}</Link>
                                            </span>
                                        </div>

                                        <div class="latest-blog__item-text-bottom">
                                            <Link :href="route('blogs.show', blog.slug)"><h4>{{ blog.title }}</h4></Link>
                                            <Link :href="route('blogs.show', blog.slug)" class="readmore d-flex align-items-center">{{ trans("Read More") }} <i :class="arrowIcon"></i></Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h3 class="text-muted"> {{ trans("No blogs found") }} <i class="fa fa-xmark text-danger"></i></h3>
                            </div>
                        </div>
                    </template>
                </div>

                <div v-if="blogs.last_page > 1" class="bottom-button d-flex justify-content-center mt-30">
                    <Link
                        v-if="blogs.links && blogs.links[0] && blogs.links[0].url"
                        :href="blogs.links[0].url"
                        class="page-link"
                    >
                        <i class="fa-solid fa-angles-left"></i>
                    </Link>
                    <template v-for="(link, index) in blogs.links" :key="index">
                        <Link
                            v-if="link.url && index > 0 && index < blogs.links.length - 1 && parseInt(link.label) <= 3"
                            :href="link.url"
                            :class="['page-link', link.active ? 'active' : '']"
                        >
                            <i :class="`fa-solid fa-${link.label}`"></i>
                        </Link>
                    </template>
                    <Link
                        v-if="blogs.links && blogs.links[blogs.links.length - 1] && blogs.links[blogs.links.length - 1].url"
                        :href="blogs.links[blogs.links.length - 1].url"
                        class="page-link"
                    >
                        <i class="fa-solid fa-angles-right"></i>
                    </Link>
                </div>
            </div>
        </section>
        <!-- blog-news area end -->

           <!-- Brand area start -->
        <section class="main-brand__area section-space">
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
    </app-layout>
</template>

<script setup>
import {computed, nextTick, onMounted} from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
const blogs = computed(() => page.props.blogs)

onMounted(() => {
    nextTick(() => {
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

        }
    });
});

const arrowIcon = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-arrow-left'
        : 'fa-solid fa-arrow-right';
});
</script>

<script>
export default {
    components: {
        AppLayout
    }
};
</script>

<style scoped>
.breadcrumb__title.color-white,
.breadcrumb__menu a.color-white,
.breadcrumb__menu span.color-white {
    color: #ffffff !important;
}

.page-link {
    padding: 8px 12px;
    margin: 0 4px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
}

.page-link.active {
    background-color: var(--rr-theme-primary);
    color: white;
    border-color: var(--rr-theme-primary);
}

.page-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}
</style>

