<template>
    <Head>
        <title>{{trans("Reset Password")}} | {{seo.website_name}}</title>
    </Head>

    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg ">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">
                <div class="banner-all-shape-wrapper">
                </div>
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title color-white wow fadeIn animated" data-wow-delay=".1s">{{ trans("Reset Password") }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><a href="/">{{ trans("Home") }}</a></span></li>
                                        <li class="active"><span>{{ trans("Reset Password") }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--auth-start-->
        <section class="contact-us__area mt-25 overflow-hidden">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <div class="contact-us__form-wrapper mb-30 mb-xs-25">
                            <h3 class="section__title mb-10 wow fadeInLeft animated" data-wow-delay=".3s">{{ trans("Set New Password") }}</h3>
                            <p class="mb-40 mb-sm-25 mb-xs-20 wow fadeInLeft animated" data-wow-delay=".5s">{{ trans("Enter your email and new password to reset your account") }}</p>

                            <form @submit.prevent="form.post(route('password.update'))" class="contact-us__form">
                                <input :value="form.token" name="token" type="hidden">
                                <div class="row wow fadeInLeft animated" data-wow-delay=".7s">
                                    <div class="col-12">
                                        <div class="contact-us__input">
                                            <label :for="'email'" class="form-label">
                                                {{ trans('Email') }} <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                id="email"
                                                v-model="form.email"
                                                autofocus
                                                name="email"
                                                type="email"
                                                :placeholder="trans('Email')"
                                                :class="{ 'error': errors.email }"
                                                :disabled="form.processing"
                                                required>
                                            <div v-if="errors.email" class="text-danger mt-1 small">
                                                {{ errors.email }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-us__input">
                                            <label :for="'password'" class="form-label">
                                                {{ trans('Password') }} <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                id="password"
                                                v-model="form.password"
                                                name="password"
                                                type="password"
                                                :placeholder="trans('Password')"
                                                :class="{ 'error': errors.password }"
                                                :disabled="form.processing"
                                                required>
                                            <div v-if="errors.password" class="text-danger mt-1 small">
                                                {{ errors.password }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-us__input">
                                            <label :for="'password_confirmation'" class="form-label">
                                                {{ trans('Confirm Password') }} <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                id="password_confirmation"
                                                v-model="form.password_confirmation"
                                                name="password_confirmation"
                                                type="password"
                                                :placeholder="trans('Confirm Password')"
                                                :class="{ 'error': errors.password_confirmation }"
                                                :disabled="form.processing"
                                                required>
                                            <div v-if="errors.password_confirmation" class="text-danger mt-1 small">
                                                {{ errors.password_confirmation }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button
                                            type="submit"
                                            class="rr-btn mt-30"
                                            :disabled="form.processing"
                                            :class="{ 'opacity-50': form.processing }">
                                            <span v-if="form.processing">
                                                <i class="fa-solid fa-spinner fa-spin me-2"></i>{{ trans("Resetting...") }}
                                            </span>
                                            <span v-else>
                                                <i class="fa-solid fa-key me-2"></i>{{ trans("Reset Password") }}
                                            </span>
                                        </button>
                                    </div>
                                    <div class="col-12 mt-3 text-center">
                                        <Link :href="route('login')" class="text-decoration-none">
                                            <i class="fa-solid fa-arrow-left me-2"></i>{{ trans("Back to Login") }}
                                        </Link>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </app-layout>
</template>


<script>
import {computed} from 'vue';
import {usePage, Link, useForm, Head} from '@inertiajs/vue3';
import AppLayout from '@/Layouts/App.vue';

export default {
    components: {
        AppLayout, Link, Head
    },
    props: {
        errors: Object
    },
    setup() {
        const page = usePage();

        const seo = computed(() => page.props.seo)
        const trans = (key) => {
            try {
                return page.props.translations?.[key] || key;
            } catch (e) {
                return key;
            }
        };
        const params = new URLSearchParams(window.location.search);
        const form = useForm({
            email: '',
            password: '',
            remember: false,
            token: params.get('token') || ''
        });

        return {form, seo, trans};
    }
}

</script>

<style scoped>
.rr-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

.rr-btn.opacity-50 {
    opacity: 0.5;
}

input[type="email"]:disabled,
input[type="password"]:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

input[type="email"].error,
input[type="password"].error {
    border-color: #dc3545;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    font-size: 14px;
    color: #333;
}

.form-label .text-danger {
    color: #dc3545;
    font-weight: bold;
}

.contact-us__input .form-label {
    margin-bottom: 8px;
}

.rr-btn i {
    font-size: 14px;
}

.text-decoration-none {
    color: var(--rr-theme-primary);
    transition: color 0.3s ease;
}

.text-decoration-none:hover {
    color: var(--rr-theme-primary);
    text-decoration: underline !important;
}
</style>
