<template>
    <Head>
        <title>{{trans("Login")}} | {{seo.website_name}}</title>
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
                                <h1 class="breadcrumb__title color-white wow fadeIn animated" data-wow-delay=".1s">{{ trans("Login") }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><a href="/">{{ trans("Home") }}</a></span></li>
                                        <li class="active"><span>{{ trans("Login") }}</span></li>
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
                            <h3 class="section__title mb-10 wow fadeInLeft animated" data-wow-delay=".3s">{{ trans("Sign In to Your Account") }}</h3>
                            <p class="mb-40 mb-sm-25 mb-xs-20 wow fadeInLeft animated" data-wow-delay=".5s">{{ trans("Enter your credentials to access your account") }}</p>

                            <form @submit.prevent="form.post(route('login'))" class="contact-us__form">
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
                                    <div class="col-12">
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
                                    <div class="col-12">
                                        <div class="contact-us__input">
                                            <div class="">
                                                <input id="remember" v-model="form.remember" class="" type="checkbox"/>
                                                <label class="mx-2" for="remember">{{ trans("Remember Me") }}</label>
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
                                                <i class="fa-solid fa-spinner fa-spin me-2"></i>{{ trans("Signing In...") }}
                                            </span>
                                            <span v-else>
                                                <i class="fa-solid fa-sign-in-alt me-2"></i>{{ trans("Sign In") }}
                                            </span>
                                        </button>
                                    </div>
                                    <div class="col-12 mt-3 text-center">
                                        <Link :href="route('password.request')" class="text-decoration-none">
                                            <i class="fa-solid fa-key me-2"></i>{{ trans("Forgot Password") }}
                                        </Link>
                                        <span class="mx-2">|</span>
                                        <Link :href="route('register')" class="text-decoration-none">
                                            <i class="fa-solid fa-user-plus me-2"></i>{{ trans("I Don't Have Account!") }}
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

        const form = useForm({
            email: '',
            password: '',
            remember: false,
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

.form-check {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 0;
}

.form-check-input {
    width: 18px;
    height: 18px;
    margin-top: 0;
    margin-right: 0;
    cursor: pointer;
    border: 1px solid rgba(0, 29, 8, 0.3);
    border-radius: 2px;
    background-color: var(--rr-common-white);
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    position: relative;
    flex-shrink: 0;
}

.form-check-input:checked {
    background-color: var(--rr-theme-primary);
    border-color: var(--rr-theme-primary);
}

.form-check-input:checked::before {
    content: "\f00c";
    font-family: "Font Awesome 6 Pro", "Font Awesome 5 Pro", "Font Awesome 6 Free", "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: var(--rr-common-white);
    font-size: 11px;
    line-height: 1;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-check-input:focus {
    box-shadow: none;
    outline: 2px solid rgba(204, 68, 68, 0.2);
    outline-offset: 2px;
}

.form-check-label {
    margin-bottom: 0;
    cursor: pointer;
    color: var(--rr-text-body);
    font-size: 14px;
    font-weight: 400;
    user-select: none;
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
