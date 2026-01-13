<template>
    <Head>
        <title>{{trans("Contact Us") }} | {{seo.website_name}}</title>
    </Head>
    <app-layout>


        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="container">
                <div class="row align-items-center justify-content-center m-auto">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title color-white wow fadeIn animated" data-wow-delay=".1s">
                                    {{ trans("Contact Us") }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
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
                    <div class="col-xl-7">

                        <div class="contact-us__form-wrapper mb-30 mb-xs-25">
                            <h3 class="section__title mb-10 wow fadeInLeft animated" data-wow-delay=".3s">
                                {{ trans("Send a message") }}</h3>
                            <p class="mb-40 mb-sm-25 mb-xs-20 wow fadeInLeft animated" data-wow-delay=".5s">
                                {{ trans("Fill out the form below and we'll get back to you as soon as possible") }}</p>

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
                    <div class="col-xl-5">

                        <div class="contact-us__widget mb-30 wow fadeInRight animated" data-wow-delay=".3s">
                            <h3 class="contact-us__widget-title mb-20">
                                <i class="fa-solid fa-map-location-dot me-2"></i> {{ trans("Our Branches") }}
                            </h3>
                            <div v-if="branchesWithCoords && branchesWithCoords.length > 0">
                                <div class="contact-us__map-shell">
                                    <div ref="mapEl" class="contact-us__map"></div>
                                </div>

<!--                                <div class="contact-us__branches-compact">-->
<!--                                    <div-->
<!--                                        v-for="branch in branches"-->
<!--                                        :key="branch.id"-->
<!--                                        class="contact-us__branch-row"-->
<!--                                    >-->
<!--                                        <div class="contact-us__branch-main">-->
<!--                                            <div class="branch-name">-->
<!--                                                {{ branch.name?.[locale] || branch.name }}-->
<!--                                            </div>-->
<!--                                            <div class="branch-meta text-muted">-->
<!--                                                <span v-if="branch.city">{{ branch.city?.[locale] || branch.city }}</span>-->
<!--                                                <span v-if="branch.phone">-->
<!--                                                    <span class="mx-2">•</span>-->
<!--                                                    <a :href="'tel:' + (branch.phone?.[locale] || branch.phone)">-->
<!--                                                        {{ branch.phone?.[locale] || branch.phone }}-->
<!--                                                    </a>-->
<!--                                                </span>-->
<!--                                            </div>-->
<!--                                        </div>-->

<!--                                        <div class="contact-us__branch-actions">-->
<!--                                            <button-->
<!--                                                v-if="hasValidCoords(branch)"-->
<!--                                                type="button"-->
<!--                                                class="rr-btn rr-btn-secondary rr-btn-sm"-->
<!--                                                @click="focusBranchOnMap(branch)"-->
<!--                                            >-->
<!--                                                <i class="fa-solid fa-location-crosshairs me-2"></i>{{ trans('Show on map') }}-->
<!--                                            </button>-->

<!--                                            <a-->
<!--                                                v-if="hasValidCoords(branch)"-->
<!--                                                class="rr-btn rr-btn-secondary rr-btn-sm"-->
<!--                                                :href="getOpenStreetMapLink(branch)"-->
<!--                                                target="_blank"-->
<!--                                                rel="noopener"-->
<!--                                            >-->
<!--                                                <i class="fa-brands fa-openstreetmap me-2"></i>{{ trans('OpenStreetMap') }}-->
<!--                                            </a>-->

<!--                                            <button-->
<!--                                                type="button"-->
<!--                                                class="rr-btn rr-btn-sm"-->
<!--                                                @click="openComplaintModal(branch)"-->
<!--                                            >-->
<!--                                                <i class="fa-solid fa-exclamation-triangle me-2"></i>{{ trans("Complaint") }}-->
<!--                                            </button>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                            </div>
                            <div v-else class="text-muted">
                                <p>{{ trans("No branches with coordinates available") }}</p>
                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </section>

        <!-- FAQs on contact page -->
        <FaqSection :faqs="faqs"/>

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
                                    {{
                                        trans("Thank you for submitting your complaint! We will review it and get back to you soon.")
                                    }}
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
import {computed, onMounted, onBeforeUnmount, ref, nextTick} from 'vue'
import {usePage, useForm, Head} from '@inertiajs/vue3'
import FaqSection from '@/Components/FaqSection.vue'
import 'leaflet/dist/leaflet.css'
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png'
import markerIcon from 'leaflet/dist/images/marker-icon.png'
import markerShadow from 'leaflet/dist/images/marker-shadow.png'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
const branches = computed(() => page.props.branches || [])
const faqs = computed(() => page.props.faqs || [])
const submitSuccess = ref(false)

// Branch Locator Map (OpenStreetMap via Leaflet)
const mapEl = ref(null)
const osmMap = ref(null)
const osmMarkers = ref(new Map())
const isMapReady = ref(false)
const leafletLib = ref(null)

const hasValidCoords = (b) => {
    const lat = Number(b?.lat)
    const lng = Number(b?.lng)
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return false
    // Treat (0,0) as invalid: common placeholder/bad data that pulls the map off Syria.
    if (lat === 0 && lng === 0) return false
    return Math.abs(lat) <= 90 && Math.abs(lng) <= 180
}

const branchesWithCoords = computed(() => (branches.value || []).filter((b) => hasValidCoords(b)))

const getBranchTitle = (b) => {
    const name = b?.name ? (b.name[locale.value] || b.name) : ''
    const city = b?.city ? (b.city[locale.value] || b.city) : ''
    return [name, city].map((x) => String(x || '').trim()).filter(Boolean).join(' — ')
}

const getOpenStreetMapLink = (b) => {
    const lat = Number(b?.lat)
    const lng = Number(b?.lng)
    return `https://www.openstreetmap.org/?mlat=${encodeURIComponent(lat)}&mlon=${encodeURIComponent(lng)}#map=18/${encodeURIComponent(lat)}/${encodeURIComponent(lng)}`
}

const getBranchPopupHtml = (b) => {
    const name = b?.name ? (b.name[locale.value] || b.name) : ''
    const city = b?.city ? (b.city[locale.value] || b.city) : ''
    const address = b?.address ? (b.address[locale.value] || b.address) : ''
    const phone = b?.phone ? (b.phone[locale.value] || b.phone) : ''
    const lat = Number(b?.lat)
    const lng = Number(b?.lng)

    const safe = (x) => String(x || '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]))
    const toWhatsAppNumber = (raw) => {
        // wa.me requires an international number WITHOUT "+" and without spaces/dashes.
        // Keep digits only; if it starts with 00 -> drop it.
        let s = String(raw || '').trim()
        if (!s) return ''
        s = s.replace(/[^\d+]/g, '')
        if (s.startsWith('00')) s = s.slice(2)
        if (s.startsWith('+')) s = s.slice(1)
        s = s.replace(/\D/g, '')
        return s
    }
    const waNumber = toWhatsAppNumber(phone)
    const waUrl = waNumber ? `https://wa.me/${encodeURIComponent(waNumber)}` : ''

    const parts = []
    if (name) parts.push(`<div style="font-weight:700;margin-bottom:6px;">${safe(name)}</div>`)
    if (city) parts.push(`<div style="margin-bottom:4px;"><strong>${safe(trans('City'))}:</strong> ${safe(city)}</div>`)
    if (address) parts.push(`<div style="margin-bottom:4px;"><strong>${safe(trans('Address'))}:</strong> ${safe(address)}</div>`)
    if (phone) {
        if (waUrl) {
            parts.push(
                `<div style="margin-bottom:8px;"><strong>${safe(trans('WhatsApp'))}:</strong> <a target="_blank" rel="noopener" href="${safe(waUrl)}">${safe(phone)}</a></div>`
            )
        } else {
            parts.push(`<div style="margin-bottom:8px;"><strong>${safe(trans('Phone'))}:</strong> ${safe(phone)}</div>`)
        }
    }

    if (Number.isFinite(lat) && Number.isFinite(lng)) {
        const url = getOpenStreetMapLink(b)
        parts.push(`<div><a target="_blank" rel="noopener" href="${safe(url)}">${safe(trans('Open in OpenStreetMap'))}</a></div>`)
    }

    return `<div style="min-width:320px;max-width:520px;">${parts.join('')}</div>`
}

const initBranchMap = async () => {
    if (typeof window === 'undefined') return
    if (!mapEl.value) return
    if (osmMap.value) return

    if (!leafletLib.value) {
        const leaflet = await import('leaflet')
        leafletLib.value = leaflet?.default || leaflet
    }
    const L = leafletLib.value

    // Fix Leaflet default marker icons under Vite
    delete L.Icon.Default.prototype._getIconUrl
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: markerIcon2x,
        iconUrl: markerIcon,
        shadowUrl: markerShadow,
    })

    // Focus on Syria by default
    // Approx bounding box for Syria (southWest -> northEast)
    const syriaBounds = L.latLngBounds([32.0, 35.7], [37.35, 42.4])
    const defaultCenter = [34.8021, 38.9968]

    osmMap.value = L.map(mapEl.value, {
        zoomControl: true,
        attributionControl: true,
        // Keep the map focused around Syria (prevents drifting too far away)
        maxBounds: syriaBounds,
        maxBoundsViscosity: 1.0,
    }).setView(defaultCenter, 7)

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      //  maxZoom: 5,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(osmMap.value)

    osmMarkers.value = new Map()
    const bounds = []

    for (const b of branchesWithCoords.value || []) {
        if (!hasValidCoords(b)) continue
        const lat = Number(b.lat)
        const lng = Number(b.lng)
        const marker = L.marker([lat, lng], { title: getBranchTitle(b) }).addTo(osmMap.value)
        marker.bindPopup(getBranchPopupHtml(b), { maxWidth: 520, minWidth: 320 })
        osmMarkers.value.set(b.id, marker)
        bounds.push([lat, lng])
    }

    if (bounds.length) {
        // Only zoom to markers if they're in Syria; otherwise keep Syria focus.
        const allInSyria = bounds.every(([lat, lng]) => syriaBounds.contains([lat, lng]))
        if (allInSyria) {
            osmMap.value.fitBounds(bounds, { padding: [40, 40] })
        } else {
            osmMap.value.fitBounds(syriaBounds, { padding: [20, 20] })
        }
    } else {
        // If no branch coords are provided yet, zoom to Syria.
        osmMap.value.fitBounds(syriaBounds, { padding: [20, 20] })
    }

    isMapReady.value = true
    setTimeout(() => osmMap.value?.invalidateSize(), 0)
}

const focusBranchOnMap = (branch) => {
    if (!isMapReady.value) return
    if (!branch || !hasValidCoords(branch)) return

    const marker = osmMarkers.value.get(branch.id)
    if (!marker || !osmMap.value) return

    const lat = Number(branch.lat)
    const lng = Number(branch.lng)
    osmMap.value.setView([lat, lng], Math.max(osmMap.value.getZoom() || 0, 12), { animate: true })
    marker.openPopup()
}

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

onMounted(() => {
    nextTick(() => {
        initBranchMap().catch((e) => console.warn('OpenStreetMap init failed:', e))
    })
})

onBeforeUnmount(() => {
    try {
        osmMap.value?.remove()
    } catch (e) {
        // ignore
    }
    osmMap.value = null
    osmMarkers.value = new Map()
    isMapReady.value = false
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

.page-banner {
    position: relative;
    height: 400px !important;

    padding: 0 !important;
    display: flex;
    align-items: center;
    background-size: cover !important;
    background-repeat: no-repeat !important;
    background-position: center !important;
    background-attachment: fixed;
}


.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 1;
    pointer-events: none;
}

.breadcrumb__area .container {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
}

.breadcrumb__area .banner-home__middel-shape {
    position: relative;
    z-index: 2;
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

input[type="email"].error,
input[type="text"].error,
textarea.error {
    border-color: #dc3545;
}


.contact-us__branch-item {
    padding: 2px;

}

.contact-us__branch-item .branch-name {
    color: #cc4444;
    font-size: 18px;
    font-weight: 600;
}

.contact-us__map-shell {
    width: 100%;
    margin-bottom: 16px;
}

.contact-us__map {
    width: 100%;
    height: 500px;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.08);
    background: #f5f5f5;
}

.contact-us__map :deep(.leaflet-popup-content) {
    margin: 14px 18px;
    font-size: 15px;
    line-height: 1.5;
    min-width: 320px;
}

.contact-us__map :deep(.leaflet-popup-content-wrapper) {
    border-radius: 14px;
}

.contact-us__map :deep(.leaflet-popup-content a) {
    color: #cc4444;
    font-weight: 700;
    text-decoration: none;
}

.contact-us__map :deep(.leaflet-popup-content a:hover) {
    text-decoration: underline;
}

.contact-us__branches-compact {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.contact-us__branch-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid rgba(0, 0, 0, 0.06);
    background: #ffffff;
}

.contact-us__branch-main .branch-name {
    color: #cc4444;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 2px;
}

.contact-us__branch-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.rr-btn.rr-btn-sm {
    padding: 10px 14px;
    font-size: 13px;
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
