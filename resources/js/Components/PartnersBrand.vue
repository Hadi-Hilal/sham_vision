<template>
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
                                    <i class="fa fa-handshake mx-1"></i> {{ trans('Our Partners') }}
                                </h6>
                                <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">
                                    {{ trans('One Group, Multiple Specializations') }}
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="swiper brand__active wow fadeIn" data-wow-delay=".3s">
                            <div class="swiper-wrapper">
                                <div
                                    v-for="(partner, index) in partners"
                                    :key="index"
                                    class="swiper-slide"
                                >
                                    <div
                                        class="brand__item text-center wow fadeIn animated"
                                        :data-wow-delay="partner.delay"
                                    >
                                        <div class="brand__thumb">
                                            <img
                                                @click="window.open('http://ali-pasha.com', '_blank')"
                                                 class="img-fluid"
                                                 :src="asset_path + partner.src"
                                                 :alt="partner.alt"
                                            >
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
</template>

<script setup>
import {computed, nextTick, onMounted} from 'vue'
import {usePage} from '@inertiajs/vue3'

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const asset_path = computed(() => page.props.asset_path || '')

const partners = [
    {
        url: 'https://shamexstore.com',
        src: 'images/partners/shamex.png',
        alt: 'Shamex',
        delay: '.1s',

    },
    {
        url: 'http://sham-media.net',
        src: 'images/partners/sham_media.png',
        alt: 'Sham Media',
        delay: '.2s',
    },
    {
        url: 'https://ali-pasha.com',
        src: 'images/partners/ali_pasha.png',
        alt: 'Ali Pasa',
        delay: '.3s',
    },
]

onMounted(() => {
    nextTick(() => {
        // Initialize Brand Swiper (Partners) - Show 3 slides
        if (window.Swiper) {
            const brandEl = document.querySelector('.brand__active')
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
                })
            }
        }
    })
})
</script>

















