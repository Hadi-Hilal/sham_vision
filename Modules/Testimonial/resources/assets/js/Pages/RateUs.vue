<template>
    <Head>
        <title>{{ trans('Rate Us') }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">
                                    {{ trans('Rate Us') }}
                                </h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans('Home') }}</Link></span></li>
                                        <li class="active"><span>{{ trans('Rate Us') }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="latest-blog__area mt-25 pb-90 overflow-hidden latest-blog-bg">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="rate-us-card">
                            <h3 class="rate-us-title">{{ trans('Share your experience') }}</h3>
                            <p class="rate-us-subtitle">
                                {{ trans('Your feedback helps us improve our services.') }}
                            </p>

                            <div v-if="successMessage" class="alert alert-success mb-4">
                                {{ successMessage }}
                            </div>

                            <div v-if="errors.form" class="alert alert-danger mb-4">
                                {{ errors.form }}
                            </div>

                            <form @submit.prevent="submitForm">
                                <div class="row g-3">
                                      <div class="col-12 mb-3">
                                        <label class="form-label">{{ trans('Rating') }} *</label>
                                        <div class="rating-input">
                                            <button
                                                v-for="star in 5"
                                                :key="star"
                                                type="button"
                                                class="rating-star"
                                                :class="{ active: star <= form.rating }"
                                                :aria-pressed="star <= form.rating"
                                                @click="setRating(star)"
                                            >
                                                <i class="fa-solid fa-star"></i>
                                            </button>
                                            <span class="rating-value" v-if="form.rating">{{ form.rating }}/5</span>
                                        </div>
                                        <div v-if="errors.rating" class="text-danger small mt-1">{{ errors.rating }}</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">{{ trans('Name') }} *</label>
                                        <input
                                            v-model.trim="form.name"
                                            type="text"
                                            class="form-control"
                                            :class="{ 'is-invalid': errors.name }"
                                            required
                                        />
                                        <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">{{ trans('Email') }}</label>
                                        <input
                                            v-model.trim="form.email"
                                            type="email"
                                            class="form-control"
                                            :class="{ 'is-invalid': errors.email }"
                                        />
                                        <div v-if="errors.email" class="invalid-feedback">{{ errors.email }}</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">{{ trans('Position / Company') }}</label>
                                        <input
                                            v-model.trim="form.position"
                                            type="text"
                                            class="form-control"
                                            :class="{ 'is-invalid': errors.position }"
                                        />
                                        <div v-if="errors.position" class="invalid-feedback">{{ errors.position }}</div>
                                    </div>


                                    <div class="col-12 mb-3">
                                        <label class="form-label">{{ trans('Your Testimonial') }} *</label>
                                        <textarea
                                            v-model.trim="form.quote"
                                            rows="4"
                                            class="form-control"
                                            :class="{ 'is-invalid': errors.quote }"
                                            required
                                        ></textarea>
                                        <div v-if="errors.quote" class="invalid-feedback">{{ errors.quote }}</div>
                                    </div>
                                </div>

                                <button type="submit" class="rr-btn mt-4" :disabled="isSubmitting">
                                    <span v-if="isSubmitting">{{ trans('Submitting...') }}</span>
                                    <span v-else>{{ trans('Submit') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </app-layout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { usePage, Link, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const seo = computed(() => page.props.seo)

const form = reactive({
    name: '',
    email: '',
    position: '',
    quote: '',
    rating: 0,
})

const errors = reactive({})
const isSubmitting = ref(false)
const successMessage = ref('')
const avatarInput = ref(null)

const setRating = (value) => {
    form.rating = value
}

const validateForm = () => {
    const nextErrors = {}

    if (!form.name || form.name.length < 2) {
        nextErrors.name = trans('Please enter your name.')
    }

    if (form.email) {
        const emailPattern = /^\S+@\S+\.\S+$/
        if (!emailPattern.test(form.email)) {
            nextErrors.email = trans('Please enter a valid email.')
        }
    }

    if (!form.rating || form.rating < 1) {
        nextErrors.rating = trans('Please select a rating.')
    }

    if (!form.quote || form.quote.length < 5) {
        nextErrors.quote = trans('Please share a short testimonial.')
    }



    return nextErrors
}

const resetForm = () => {
    form.name = ''
    form.email = ''
    form.position = ''

    form.quote = ''
    form.rating = 0


}

const submitForm = async () => {
    successMessage.value = ''
    Object.keys(errors).forEach((key) => {
        delete errors[key]
    })

    const nextErrors = validateForm()
    if (Object.keys(nextErrors).length) {
        Object.assign(errors, nextErrors)
        return
    }

    isSubmitting.value = true
    try {
        const payload = new FormData()
        payload.append('name', form.name)
        if (form.email) payload.append('email', form.email)
        if (form.position) payload.append('position', form.position)

        payload.append('quote', form.quote)
        payload.append('rating', String(form.rating))


        const response = await fetch('/api/testimonials/submit', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
            },
            body: payload,
        })

        if (response.status === 422) {
            const data = await response.json()
            if (data?.errors) {
                Object.entries(data.errors).forEach(([key, messages]) => {
                    errors[key] = Array.isArray(messages) ? messages[0] : messages
                })
            }
            return
        }

        if (!response.ok) {
            errors.form = trans('Something went wrong. Please try again.')
            return
        }

        const data = await response.json()
        successMessage.value = data.message || trans('Thank you! Your testimonial is pending approval.')
        resetForm()
    } catch (error) {
        errors.form = trans('Something went wrong. Please try again.')
    } finally {
        isSubmitting.value = false
    }
}
</script>

<script>
export default {
    components: {
        AppLayout,
    },
}
</script>

<style scoped>
.input[type=text]{
    margin: 0 !important;
}
.rate-us-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
}

.rate-us-title {
    margin-bottom: 8px;
    font-weight: 600;
}

.rate-us-subtitle {
    margin-bottom: 24px;
    color: #666666;
}

.rating-input {
    display: flex;
    align-items: center;
    gap: 8px;
}

.rating-star {
    background: transparent;
    border: none;
    color: #d4d4d4;
    font-size: 22px;
    padding: 0;
    cursor: pointer;
}

.rating-star.active {
    color: #f5a623;
}

.rating-value {
    font-weight: 600;
    color: #333333;
}
</style>
