<template>
    <Head>
        <title>{{trans("Contact Us") }} | {{seo.website_name}}</title>
    </Head>
    <app-layout>


    <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg ">
        <div class="banner-home__middel-shape inner-top-shape"></div>
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-12">
                    <div class="breadcrumb__content text-center">
                        <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                            <h1 class="breadcrumb__title color-white wow fadeIn animated" data-wow-delay=".1s">{{ trans("Contact Us") }}</h1>
                        </div>
                        <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                            <nav>
                                <ul>
                                    <li><span><a href="/">{{ trans("Home") }}</a></span></li>
                                    <li class="active"><span>{{ trans("Contact Us") }}</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--contact-us-start-->
    <section class="contact-us__area mt-25 overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="contact-us__form-wrapper mb-30 mb-xs-25">
                        <h3 class="section__title mb-10 wow fadeInLeft animated" data-wow-delay=".3s">{{ trans("Send a message") }}</h3>
                        <p class="mb-40 mb-sm-25 mb-xs-20 wow fadeInLeft animated" data-wow-delay=".5s">{{ trans("Fill out the form below and we'll get back to you as soon as possible") }}</p>

                        <form @submit.prevent="handleSubmit" class="contact-us__form">
                            <div class="row wow fadeInLeft animated" data-wow-delay=".9s">
                                <div class="col-sm-6">
                                    <div class="contact-us__input">
                                        <label :for="'name'" class="form-label">
                                            {{ trans('Name') }} <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            v-model="contactForm.name"
                                            name="name"
                                            id="name"
                                            type="text"
                                            :placeholder="trans('Name')"
                                            :class="{ 'error': contactForm.errors.name }"
                                            :disabled="contactForm.processing"
                                            required>
                                        <div v-if="contactForm.errors.name" class="text-danger mt-1 small">
                                            {{ contactForm.errors.name }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="contact-us__input">
                                        <label :for="'email'" class="form-label">
                                            {{ trans('Email') }} <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            v-model="contactForm.email"
                                            name="email"
                                            id="email"
                                            type="email"
                                            :placeholder="trans('Email')"
                                            :class="{ 'error': contactForm.errors.email }"
                                            :disabled="contactForm.processing"
                                            required>
                                        <div v-if="contactForm.errors.email" class="text-danger mt-1 small">
                                            {{ contactForm.errors.email }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="contact-us__input">
                                        <label :for="'mobile'" class="form-label">
                                            {{ trans('Phone') }} <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            v-model="contactForm.mobile"
                                            name="mobile"
                                            id="mobile"
                                            type="text"
                                            :placeholder="trans('Phone')"
                                            :class="{ 'error': contactForm.errors.mobile }"
                                            :disabled="contactForm.processing"
                                            required>
                                        <div v-if="contactForm.errors.mobile" class="text-danger mt-1 small">
                                            {{ contactForm.errors.mobile }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="contact-us__input">
                                        <label :for="'subject'" class="form-label">
                                            {{ trans('Subject') }} <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            v-model="contactForm.subject"
                                            name="subject"
                                            id="subject"
                                            type="text"
                                            :placeholder="trans('Subject')"
                                            :class="{ 'error': contactForm.errors.subject }"
                                            :disabled="contactForm.processing"
                                            required>
                                        <div v-if="contactForm.errors.subject" class="text-danger mt-1 small">
                                            {{ contactForm.errors.subject }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="contact-us__textarea">
                                        <label :for="'message'" class="form-label">
                                            {{ trans('Message') }} <span class="text-danger">*</span>
                                        </label>
                                        <textarea
                                            v-model="contactForm.message"
                                            name="message"
                                            id="message"
                                            cols="30"
                                            rows="10"
                                            :placeholder="trans('Message')"
                                            :class="{ 'error': contactForm.errors.message }"
                                            :disabled="contactForm.processing"
                                            required></textarea>
                                        <div v-if="contactForm.errors.message" class="text-danger mt-1 small">
                                            {{ contactForm.errors.message }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button
                                        type="submit"
                                        class="rr-btn mt-30"
                                        :disabled="contactForm.processing"
                                        :class="{ 'opacity-50': contactForm.processing }">
                                        <span v-if="contactForm.processing">
                                            <i class="fa-solid fa-spinner fa-spin me-2"></i>{{ trans("Sending...") }}
                                        </span>
                                        <span v-else>
                                            <i class="fa-solid fa-paper-plane me-2"></i>{{ trans("Send Message") }}
                                        </span>
                                    </button>
                                </div>
                                <div v-if="submitSuccess" class="col-12 mt-3">
                                    <div class="alert alert-success">
                                        {{ trans("Thank you for contacting us! We will get back to you soon.") }}
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-4">

                        <div class="contact-us__widget mb-30 wow fadeInRight animated" data-wow-delay=".3s">
                            <h3 class="contact-us__widget-title mb-20">
                                <i class="fa-solid fa-map-location-dot me-2"></i> {{ trans("Our Branches") }}
                            </h3>
                            <div class="contact-us__branches-list" v-if="branches && branches.length > 0">
                                <div class="accordion contact-us__branches-accordion" id="branchesAccordion">
                                    <div
                                        v-for="branch in branches"
                                        :key="branch.id"
                                        class="accordion-item contact-us__branch-item"
                                    >
                                        <h3
                                            class="accordion-header"
                                            :id="`branch-heading-${branch.id}`"
                                        >
                                            <button
                                                class="accordion-button d-flex justify-content-between"
                                                type="button"
                                                @click="toggleBranch(branch.id)"
                                                :class="{ collapsed: !isBranchOpen(branch.id) }"
                                                :aria-expanded="isBranchOpen(branch.id)"
                                                :aria-controls="`branch-collapse-${branch.id}`"
                                            >
                                                <span class="branch-name">
                                                    {{ branch.name[locale] || branch.name }}
                                                </span>
                                            </button>
                                        </h3>
                                        <div
                                            :id="`branch-collapse-${branch.id}`"
                                            class="accordion-collapse collapse"
                                            :class="{ show: isBranchOpen(branch.id) }"
                                            :aria-labelledby="`branch-heading-${branch.id}`"
                                            data-bs-parent="#branchesAccordion"
                                        >
                                            <div class="accordion-body">
                                                <div class="branch-info">
                                                    <p v-if="branch.city" class="mb-4 d-flex align-items-center">
                                                        <span class="branch-icon-wrapper me-3">
                                                            <i class="fa-regular fa-city"></i>
                                                        </span>
                                                        <span>
                                                            <strong>{{ trans("City") }}: </strong> {{ branch.city[locale] || branch.city }}
                                                        </span>
                                                    </p>
                                                    <p v-if="branch.address" class="mb-4 d-flex align-items-center">
                                                        <span class="branch-icon-wrapper me-3">
                                                            <i class="fa-regular fa-location-dot"></i>
                                                        </span>
                                                        <span>
                                                            <strong>{{ trans("Address") }}: </strong> {{ branch.address[locale] || branch.address }}
                                                        </span>
                                                    </p>
                                                    <p v-if="branch.phone" class="mb-0 d-flex align-items-center">
                                                        <span class="branch-icon-wrapper me-3">
                                                            <i class="fa-regular fa-phone"></i>
                                                        </span>
                                                        <span>
                                                            <strong>{{ trans("Phone") }}: </strong>
                                                            <a :href="'tel:' + (branch.phone[locale] || branch.phone)">
                                                                {{ branch.phone[locale] || branch.phone }}
                                                            </a>
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="mt-4">
                                                    <button
                                                        type="button"
                                                        class="rr-btn"
                                                        style="gap:0"
                                                        @click="openComplaintModal(branch)"
                                                    >
                                                        <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                                        {{ trans("Submit a complaint on branch") }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-muted">
                                <p>{{ trans("No branches available") }}</p>
                            </div>
                        </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Complaint Modal -->
    <div
        v-if="showComplaintModal"
        class="modal-overlay"
        @click.self="closeComplaintModal"
        @keydown.esc="closeComplaintModal"
    >
        <div class="modal-content" @click.stop>
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-exclamation-triangle me-2"></i>
                    {{ trans("Submit a complaint on branch") }}
                </h5>
                <button type="button" class="btn-close" @click="closeComplaintModal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="handleComplaintSubmit" class="contact-us__form">
                    <div class="row">
                        <div class="col-12">
                            <div class="contact-us__input">
                                <label :for="'complaint-branch'" class="form-label">
                                    {{ trans("Branch") }} <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    :value="selectedBranch ? (selectedBranch.name[locale] || selectedBranch.name) : ''"
                                    disabled
                                >
                                <input type="hidden" v-model="complaintForm.branch_id">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="contact-us__input">
                                <label :for="'complaint-name'" class="form-label">
                                    {{ trans("Name") }} <span class="text-danger">*</span>
                                </label>
                                <input
                                    v-model="complaintForm.name"
                                    type="text"
                                    :placeholder="trans('Name')"
                                    :class="{ 'error': complaintForm.errors.name }"
                                    :disabled="complaintForm.processing"
                                    required
                                >
                                <div v-if="complaintForm.errors.name" class="text-danger mt-1 small">
                                    {{ complaintForm.errors.name }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="contact-us__input">
                                <label :for="'complaint-mobile'" class="form-label">
                                    {{ trans("Phone") }} <span class="text-danger">*</span>
                                </label>
                                <input
                                    v-model="complaintForm.mobile"
                                    type="text"
                                    :placeholder="trans('Phone')"
                                    :class="{ 'error': complaintForm.errors.mobile }"
                                    :disabled="complaintForm.processing"
                                    required
                                >
                                <div v-if="complaintForm.errors.mobile" class="text-danger mt-1 small">
                                    {{ complaintForm.errors.mobile }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="contact-us__textarea">
                                <label :for="'complaint-description'" class="form-label">
                                    {{ trans("Description") }} <span class="text-danger">*</span>
                                </label>
                                <textarea
                                    v-model="complaintForm.description"
                                    rows="5"
                                    :placeholder="trans('Please describe your complaint')"
                                    :class="{ 'error': complaintForm.errors.description }"
                                    :disabled="complaintForm.processing"
                                    required
                                ></textarea>
                                <div v-if="complaintForm.errors.description" class="text-danger mt-1 small">
                                    {{ complaintForm.errors.description }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12" v-if="complaintSuccess">
                            <div class="alert alert-success mb-3">
                                {{ trans("Thank you for submitting your complaint! We will review it and get back to you soon.") }}
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="rr-btn rr-btn-secondary"
                            @click="closeComplaintModal"
                            :disabled="complaintForm.processing"
                        >
                            {{ trans("Cancel") }}
                        </button>
                        <button
                            type="submit"
                            class="rr-btn"
                            :disabled="complaintForm.processing"
                            :class="{ 'opacity-50': complaintForm.processing }"
                        >
                            <span v-if="complaintForm.processing">
                                <i class="fa-solid fa-spinner fa-spin me-2"></i>{{ trans("Submitting...") }}
                            </span>
                            <span v-else>
                                <i class="fa-solid fa-paper-plane me-2"></i>{{ trans("Submit Complaint") }}
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </app-layout>
</template>

<script setup>
import {computed, onMounted, nextTick, ref} from 'vue'
import {usePage, useForm, router, Head} from '@inertiajs/vue3'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
const branches = computed(() => page.props.branches || [])
const openBranchId = ref(null)
const submitSuccess = ref(false)

const contactForm = useForm({
    name: '',
    email: '',
    mobile: '',
    subject: '',
    message: '',
})

const handleSubmit = () => {
    if (contactForm.processing) {
        return false;
    }

    // Validate required fields
    if (!contactForm.name || !contactForm.name.trim()) {
        return false;
    }

    if (!contactForm.email || !contactForm.email.trim()) {
        return false;
    }

    if (!contactForm.mobile || !contactForm.mobile.trim()) {
        return false;
    }

    if (!contactForm.subject || !contactForm.subject.trim()) {
        return false;
    }

    if (!contactForm.message || !contactForm.message.trim()) {
        return false;
    }

    let contactUrl = '/contact-us';
    try {
        if (typeof route !== 'undefined' && route) {
            contactUrl = route('contact-us.store');
        } else {
            const currentLocale = page.props.locale || '';
            contactUrl = currentLocale ? `/${currentLocale}/contact-us` : '/contact-us';
        }
    } catch (e) {
        const currentLocale = page.props.locale || '';
        contactUrl = currentLocale ? `/${currentLocale}/contact-us` : '/contact-us';
    }

    contactForm.post(contactUrl, {
        preserveScroll: true,
        preserveState: true,
        onBefore: () => {
            submitSuccess.value = false;
        },
        onSuccess: () => {
            submitSuccess.value = true;
            contactForm.reset();
            contactForm.clearErrors();
            setTimeout(() => {
                submitSuccess.value = false;
            }, 5000);
        },
        onError: () => {
            submitSuccess.value = false;
        },
    });

    return false;
}

// Complaint Modal Logic
const showComplaintModal = ref(false)
const selectedBranch = ref(null)
const complaintSuccess = ref(false)

const complaintForm = useForm({
    name: '',
    mobile: '',
    branch_id: null,
    description: '',
})

const openComplaintModal = (branch) => {
    selectedBranch.value = branch
    complaintForm.reset()
    complaintForm.clearErrors()
    complaintForm.branch_id = branch.id
    complaintSuccess.value = false
    showComplaintModal.value = true
    // Prevent body scroll when modal is open
    document.body.style.overflow = 'hidden'
}

const closeComplaintModal = () => {
    if (!complaintForm.processing) {
        showComplaintModal.value = false
        selectedBranch.value = null
        complaintForm.reset()
        complaintForm.clearErrors()
        complaintSuccess.value = false
        // Restore body scroll
        document.body.style.overflow = ''
    }
}

const handleComplaintSubmit = (e) => {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    if (complaintForm.processing) {
        return false;
    }

    // Validate required fields
    if (!complaintForm.branch_id) {
        alert(trans('Please select a branch'));
        return false;
    }

    if (!complaintForm.name || !complaintForm.name.trim()) {
        return false;
    }

    if (!complaintForm.description || !complaintForm.description.trim()) {
        return false;
    }

    if (!complaintForm.mobile || !complaintForm.mobile.trim()) {
        return false;
    }

    let complaintUrl = '/complaint';
    try {
        if (typeof route !== 'undefined' && route) {
            complaintUrl = route('complaint.store');
        } else {
            const currentLocale = page.props.locale || '';
            complaintUrl = currentLocale ? `/${currentLocale}/complaint` : '/complaint';
        }
    } catch (e) {
        const currentLocale = page.props.locale || '';
        complaintUrl = currentLocale ? `/${currentLocale}/complaint` : '/complaint';
    }

    complaintForm.post(complaintUrl, {
        preserveScroll: true,
        preserveState: true,
        onBefore: () => {
            complaintSuccess.value = false;
        },
        onSuccess: () => {
            complaintSuccess.value = true;
            // Don't reset form on success, let user see the success message
            setTimeout(() => {
                complaintSuccess.value = false;
                closeComplaintModal();
            }, 3000);
        },
        onError: (errors) => {
            complaintSuccess.value = false;
            console.error('Complaint submission error:', errors);
        },
        onFinish: () => {
            // Form processing finished
        }
    });

    return false;
}

// Branch accordion helpers
const toggleBranch = (id) => {
    openBranchId.value = openBranchId.value === id ? null : id
}

const isBranchOpen = (id) => {
    return openBranchId.value === id
}

onMounted(() => {
    nextTick(() => {
        // Open first branch by default if available
        if (branches.value && branches.value.length > 0) {
            openBranchId.value = branches.value[0].id
        }
    })
})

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

input[type="email"].error,
input[type="text"].error,
textarea.error {
    border-color: #dc3545;
}


.contact-us__branch-item {
    padding: 5px;

}

.contact-us__branch-item .branch-name {
    color: #cc4444;
    font-size: 18px;
    font-weight: 600;
}

.contact-us__branch-item .branch-info {
    font-size: 14px;
    color: #333333;
}

.contact-us__branch-item .branch-info a {
    color: #cc4444;
    text-decoration: none;
}

.contact-us__branch-item .branch-info a:hover {
    text-decoration: underline;
}

.alert {
    padding: 12px 20px;
    border-radius: 4px;
}

.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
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

.contact-us__input .form-label,
.contact-us__textarea .form-label {
    margin-bottom: 8px;
}

.branch-icon-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background-color: #FFE5D9;
    border-radius: 50%;
    flex-shrink: 0;
}

.branch-icon-wrapper i {
    color: #cc4444;
    font-size: 18px;
}

.contact-us__branch-item .branch-name .branch-icon-wrapper {
    margin-right: 10px;
}

.contact-us__widget-title .fa-map-location-dot {
    color: #cc4444;
}

.rr-btn i {
    font-size: 14px;
}

/* Complaint Modal Styles */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.modal-content {
    background: white;
    border-radius: 8px;
    max-width: 720px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #dee2e6;
}

.modal-title {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    color: #333;
}

.btn-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #666;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-close:hover {
    color: #000;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 20px;
    border-top: 1px solid #dee2e6;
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

/* Secondary button style to match theme */
.rr-btn.rr-btn-secondary {
    background-color: #ffffff;
    color: #cc4444;
    border: 1px solid #cc4444;
}

.rr-btn.rr-btn-secondary:hover {
    background-color: #ffe5d9;
    color: #cc4444;
}

/* Complaint modal form inputs - match contact form styling */
.modal-content .contact-us__form .contact-us__input input,
.modal-content .contact-us__form .contact-us__textarea textarea {
    width: 100%;
    margin-left: 0;
    margin-bottom: 30px;
    background: var(--rr-common-white, #ffffff);
    padding: 13px 20px;
    border-radius: 12px;
    border: 1px solid #333333;
}

.modal-content .contact-us__form .contact-us__input input:disabled {
    background-color: #f5f5f5;
    opacity: 1;
}

@media (max-width: 767.98px) {
    .modal-content .contact-us__form .row > [class*="col-"] {
        margin-bottom: 15px;
    }
}

@media (max-width: 575.98px) {
    .modal-content {
        max-width: 100%;
        margin: 0;
    }
}

</style>
