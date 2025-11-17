<script setup lang="ts">
import { ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import NavBar from "@/component/NavBar.vue";
import Footer from "@/component/Footer.vue";

// Define props interface
interface AppealDetails {
    id: number;
    tracking_code: string;
    employee_name: string;
    employee_email: string;
    current_department: string;
    current_position: string;
    appeal_title: string;
    appeal_description: string;
    status: "pending" | "approved" | "rejected";
    status_label: string;
    admin_response: string | null;
    reviewer_name: string | null;
    reviewed_at: string | null;
    submitted_at: string;
    processing_hours: number;
    processing_days: number;
    status_progress: number;
}

interface Props {
    appeal?: AppealDetails;
    error?: string;
}

const props = defineProps<Props>();

// Form for tracking code input
const trackingForm = useForm({
    tracking_code: "",
});

const loading = ref(false);

// Submit tracking form
const submitTracking = () => {
    loading.value = true;

    trackingForm.post("/track-appeal", {
        onSuccess: () => {
            loading.value = false;
        },
        onError: () => {
            loading.value = false;
        },
        onFinish: () => {
            loading.value = false;
        },
    });
};

// Go back to tracking form
const goBackToTracking = () => {
    trackingForm.reset();
    // Clear the appeal data by redirecting
    window.location.href = "/track-appeal";
};

// Check for validation errors
const hasError = computed(() => props.error || trackingForm.hasErrors);
const errorMessage = computed(() => {
    return props.error || Object.values(trackingForm.errors)[0] || "";
});

// Status styling
const getStatusClass = (status: string) => {
    switch (status) {
        case "pending":
            return "bg-yellow-100 text-yellow-800 border-yellow-200";
        case "approved":
            return "bg-green-100 text-green-800 border-green-200";
        case "rejected":
            return "bg-red-100 text-red-800 border-red-200";
        default:
            return "bg-gray-100 text-gray-800 border-gray-200";
    }
};

const getStatusIcon = (status: string) => {
    switch (status) {
        case "pending":
            return "⏳";
        case "approved":
            return "✅";
        case "rejected":
            return "❌";
        default:
            return "❓";
    }
};

const formatTrackingCode = (code: string) => {
    return code.replace(/(.{3})/g, "$1 ").trim();
};
</script>

<template>
    <div class="min-h-screen flex flex-col bg-white">
        <!-- Navigation -->
        <div class="max-w-7xl mx-auto w-full sticky top-0 sm:top-2 z-50">
            <NavBar />
        </div>

        <!-- Hero Section -->
        <section
            class="relative bg-gradient-to-br from-slate-900 via-purple-900 to-slate-800 overflow-hidden max-w-7xl w-full mt-4 mx-auto"
        >
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <svg
                    class="w-full h-full"
                    viewBox="0 0 1000 1000"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <defs>
                        <pattern
                            id="track-grid"
                            x="0"
                            y="0"
                            width="50"
                            height="50"
                            patternUnits="userSpaceOnUse"
                        >
                            <circle cx="25" cy="25" r="2" fill="#8b5cf6" />
                            <path
                                d="M0 25h50M25 0v50"
                                stroke="#8b5cf6"
                                stroke-width="0.5"
                                opacity="0.3"
                            />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#track-grid)" />
                </svg>
            </div>

            <!-- Floating Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-16 sm:top-20 left-4 sm:left-10 w-20 h-20 sm:w-32 sm:h-32 bg-gradient-to-r from-purple-400 to-pink-400 rounded-full opacity-10 animate-pulse"
                ></div>
                <div
                    class="absolute top-32 sm:top-40 right-8 sm:right-20 w-16 h-16 sm:w-24 sm:h-24 bg-gradient-to-r from-pink-400 to-purple-500 rounded-full opacity-8 animate-bounce"
                    style="animation-duration: 3s"
                ></div>
            </div>

            <div
                class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 lg:pt-24 pb-12 sm:pb-16"
            >
                <div class="text-center">
                    <!-- Main Heading -->
                    <div class="flex items-center justify-center mb-6">
                        <div
                            class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl p-4 mr-4"
                        >
                            <svg
                                class="w-8 h-8 sm:w-10 sm:h-10 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                ></path>
                            </svg>
                        </div>
                    </div>

                    <h1
                        class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-4 sm:mb-6 leading-tight"
                    >
                        የአቤቱታ ሁኔታ
                        <span
                            class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent block"
                        >
                            መከታተያ
                        </span>
                    </h1>

                    <!-- Description -->
                    <p
                        class="text-base sm:text-lg md:text-xl text-purple-100 max-w-3xl mx-auto mb-8 leading-relaxed"
                    >
                        የመከታተያ ኮድዎን በመጠቀም የአቤቱታዎን ሁኔታ፣ ማሻሻያዎች እና የአስተዳዳሪ ምላሽ
                        ይከታተሉ።
                    </p>
                </div>
            </div>

            <!-- Wave Separator -->
            <div class="absolute bottom-0 left-0 right-0">
                <svg
                    class="w-full h-8 sm:h-12 lg:h-16 text-white"
                    fill="currentColor"
                    viewBox="0 0 1200 120"
                    preserveAspectRatio="none"
                >
                    <path
                        d="M0,60 C200,100 400,20 600,60 C800,100 1000,20 1200,60 L1200,120 L0,120 Z"
                    ></path>
                </svg>
            </div>
        </section>

        <!-- Main Content -->
        <main class="flex-1 bg-white">
            <div
                class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-16"
            >
                <!-- Tracking Form -->
                <div
                    v-if="!props.appeal"
                    class="bg-gradient-to-br from-white to-gray-50 rounded-2xl sm:rounded-3xl shadow-2xl border border-gray-200 overflow-hidden"
                >
                    <!-- Form Header -->
                    <div
                        class="bg-gradient-to-r from-purple-50 to-pink-50 border-b border-purple-100 px-6 sm:px-8 py-6 sm:py-8"
                    >
                        <div class="flex items-center gap-4">
                            <div
                                class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-3"
                            >
                                <svg
                                    class="w-6 h-6 text-white"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    ></path>
                                </svg>
                            </div>
                            <div>
                                <h2
                                    class="text-xl sm:text-2xl font-bold text-gray-900"
                                >
                                    የአቤቱታ መከታተያ
                                </h2>
                                <p
                                    class="text-gray-600 text-sm sm:text-base mt-1"
                                >
                                    የመከታተያ ኮድዎን ያስገቡ እና የአቤቱታዎን ሁኔታ ይመልከቱ
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <div class="px-6 sm:px-8 py-8 sm:py-10">
                        <!-- Error Messages -->
                        <div
                            v-if="hasError"
                            class="p-4 sm:p-5 rounded-xl mb-6 sm:mb-8 flex items-start gap-3 bg-red-100 text-red-800 border border-red-200"
                        >
                            <svg
                                class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                ></path>
                            </svg>
                            <div class="text-sm sm:text-base font-medium">
                                {{ errorMessage }}
                            </div>
                        </div>

                        <form
                            @submit.prevent="submitTracking"
                            class="space-y-6"
                        >
                            <div>
                                <label
                                    for="tracking_code"
                                    class="block text-sm font-semibold text-gray-900 mb-2"
                                >
                                    የመከታተያ ኮድ *
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                                    >
                                        <svg
                                            class="w-5 h-5 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a1.994 1.994 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                                            ></path>
                                        </svg>
                                    </div>
                                    <input
                                        id="tracking_code"
                                        v-model="trackingForm.tracking_code"
                                        type="text"
                                        required
                                        class="block w-full pl-12 pr-4 py-3 sm:py-4 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base uppercase"
                                        placeholder="የመከታተያ ኮድዎን ያስገቡ (ለምሳሌ: APL-ABC123)"
                                        :class="{
                                            'border-red-300 focus:ring-red-500':
                                                trackingForm.errors
                                                    .tracking_code,
                                        }"
                                        style="text-transform: uppercase"
                                    />
                                </div>
                                <p
                                    v-if="trackingForm.errors.tracking_code"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ trackingForm.errors.tracking_code }}
                                </p>
                                <p class="mt-2 text-xs text-gray-500">
                                    የመከታተያ ኮድዎን በኢሜል የላከልዎትን ይጠቀሙ
                                </p>
                            </div>

                            <button
                                type="submit"
                                :disabled="
                                    trackingForm.processing ||
                                    loading ||
                                    !trackingForm.tracking_code
                                "
                                class="w-full flex justify-center items-center py-3 sm:py-4 px-6 border border-transparent text-sm sm:text-base font-semibold rounded-xl text-white bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg hover:shadow-xl"
                            >
                                <svg
                                    v-if="trackingForm.processing || loading"
                                    class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <circle
                                        class="opacity-25"
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        stroke-width="4"
                                    ></circle>
                                    <path
                                        class="opacity-75"
                                        fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                    ></path>
                                </svg>
                                <svg
                                    v-else
                                    class="w-5 h-5 mr-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    ></path>
                                </svg>
                                {{
                                    trackingForm.processing || loading
                                        ? "እየፈልግ ነው..."
                                        : "አቤቱታ ፈልግ"
                                }}
                            </button>
                        </form>
                    </div>

                    <!-- Info Section -->
                    <div
                        class="bg-purple-50 border-t border-purple-100 px-6 sm:px-8 py-6"
                    >
                        <div class="flex items-start gap-3">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center"
                            >
                                <svg
                                    class="w-4 h-4 text-white"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                    ></path>
                                </svg>
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-semibold text-purple-900 mb-2"
                                >
                                    የመከታተያ መረጃ
                                </h3>
                                <ul
                                    class="text-xs sm:text-sm text-purple-800 space-y-1"
                                >
                                    <li>
                                        • የመከታተያ ኮድዎ የአቤቱታ ማስገቢያ ኢሜል ውስጥ ይገኛል
                                    </li>
                                    <li>
                                        • የአቤቱታ ሁኔታዎች: በመጠባበቅ ላይ፣ ጸድቋል፣ ውድቅ ሆኗል
                                    </li>
                                    <li>• የሁኔታ ለውጦች በወቅቱ በኢሜል ይደርስዎታል</li>
                                    <li>• ለድጋፍ እርዳታ የሲስተም አስተዳዳሪ ያነጋግሩ</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appeal Details Display -->
                <div
                    v-else
                    class="bg-gradient-to-br from-white to-gray-50 rounded-2xl sm:rounded-3xl shadow-2xl border border-gray-200 overflow-hidden"
                >
                    <!-- Header with Tracking Code -->
                    <div
                        class="bg-gradient-to-r from-purple-50 to-pink-50 border-b border-purple-100 px-6 sm:px-8 py-6 sm:py-8"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-3"
                                >
                                    <span class="text-lg font-bold text-white">
                                        {{ getStatusIcon(props.appeal.status) }}
                                    </span>
                                </div>
                                <div>
                                    <h2
                                        class="text-xl sm:text-2xl font-bold text-gray-900"
                                    >
                                        የአቤቱታ ሁኔታ
                                    </h2>
                                    <p
                                        class="text-gray-600 text-sm sm:text-base mt-1"
                                    >
                                        መከታተያ ኮድ:
                                        <span
                                            class="font-bold text-purple-600"
                                            >{{
                                                formatTrackingCode(
                                                    props.appeal.tracking_code
                                                )
                                            }}</span
                                        >
                                    </p>
                                </div>
                            </div>
                            <button
                                @click="goBackToTracking"
                                class="text-sm text-purple-600 hover:text-purple-700 font-medium flex items-center gap-1"
                            >
                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18"
                                    ></path>
                                </svg>
                                አዲስ ፍለጋ
                            </button>
                        </div>
                    </div>

                    <!-- Status Progress Bar -->
                    <div class="px-6 sm:px-8 py-6 bg-white">
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700"
                                    >የሂደት ሁኔታ</span
                                >
                                <span
                                    :class="getStatusClass(props.appeal.status)"
                                    class="px-3 py-1 text-xs font-bold rounded-full border"
                                >
                                    {{ props.appeal.status_label }}
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div
                                    class="h-3 rounded-full transition-all duration-500 bg-gradient-to-r"
                                    :class="{
                                        'from-yellow-400 to-yellow-600':
                                            props.appeal.status === 'pending',
                                        'from-green-400 to-green-600':
                                            props.appeal.status === 'approved',
                                        'from-red-400 to-red-600':
                                            props.appeal.status === 'rejected',
                                    }"
                                    :style="{
                                        width:
                                            props.appeal.status_progress + '%',
                                    }"
                                ></div>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="space-y-6">
                            <!-- Submission Step -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center"
                                >
                                    <svg
                                        class="w-4 h-4 text-white"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                                        ></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">
                                        አቤቱታ ተላክዋል
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        {{ props.appeal.submitted_at }}
                                    </p>
                                </div>
                            </div>

                            <!-- Processing Step -->
                            <div class="flex items-start gap-4">
                                <div
                                    :class="[
                                        'flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center',
                                        props.appeal.status === 'pending'
                                            ? 'bg-yellow-500 animate-pulse'
                                            : 'bg-gray-300',
                                    ]"
                                >
                                    <svg
                                        class="w-4 h-4 text-white"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                        ></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">
                                        በሂደት ላይ
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        <template
                                            v-if="
                                                props.appeal.status ===
                                                'pending'
                                            "
                                        >
                                            ከ
                                            {{
                                                props.appeal.processing_hours
                                            }}
                                            ሰዓት በፊት ተጀምሯል
                                            <template
                                                v-if="
                                                    props.appeal
                                                        .processing_days > 0
                                                "
                                            >
                                                ({{
                                                    props.appeal.processing_days
                                                }}
                                                {{
                                                    props.appeal
                                                        .processing_days === 1
                                                        ? "ቀን"
                                                        : "ቀናት"
                                                }})
                                            </template>
                                        </template>
                                        <template v-else> ሂደቱ ተጠናቅቋል </template>
                                    </p>
                                </div>
                            </div>

                            <!-- Review Step -->
                            <div
                                class="flex items-start gap-4"
                                v-if="props.appeal.status !== 'pending'"
                            >
                                <div
                                    :class="[
                                        'flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center',
                                        props.appeal.status === 'approved'
                                            ? 'bg-green-500'
                                            : 'bg-red-500',
                                    ]"
                                >
                                    <svg
                                        v-if="
                                            props.appeal.status === 'approved'
                                        "
                                        class="w-4 h-4 text-white"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 13l4 4L19 7"
                                        ></path>
                                    </svg>
                                    <svg
                                        v-else
                                        class="w-4 h-4 text-white"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"
                                        ></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">
                                        {{
                                            props.appeal.status === "approved"
                                                ? "አቤቱታ ጸድቋል"
                                                : "አቤቱታ ውድቅ ሆኗል"
                                        }}
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        {{ props.appeal.reviewed_at }}
                                        <template
                                            v-if="props.appeal.reviewer_name"
                                        >
                                            - በ {{ props.appeal.reviewer_name }}
                                        </template>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appeal Details -->
                    <div class="px-6 sm:px-8 py-6 bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            የአቤቱታ ዝርዝሮች
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-4">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >አመልካች</label
                                    >
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ props.appeal.employee_name }}
                                    </p>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >የወቅቱ መምሪያ</label
                                    >
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ props.appeal.current_department }}
                                    </p>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >የወቅቱ ሥራ ቦታ</label
                                    >
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ props.appeal.current_position }}
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >የመገናኛ ኢሜል</label
                                    >
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ props.appeal.employee_email }}
                                    </p>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >የአቤቱታ ርዕስ</label
                                    >
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ props.appeal.appeal_title }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >የአቤቱታ ዝርዝር</label
                            >
                            <div
                                class="mt-1 p-4 bg-white border border-gray-200 rounded-lg"
                            >
                                <p
                                    class="text-sm text-gray-900 leading-relaxed"
                                >
                                    {{ props.appeal.appeal_description }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Response -->
                    <div
                        v-if="props.appeal.admin_response"
                        class="px-6 sm:px-8 py-6 bg-white border-t border-gray-200"
                    >
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            የአስተዳዳሪ ምላሽ
                        </h3>
                        <div
                            :class="[
                                'p-4 rounded-lg border-l-4',
                                props.appeal.status === 'approved'
                                    ? 'bg-green-50 border-green-400'
                                    : 'bg-red-50 border-red-400',
                            ]"
                        >
                            <p class="text-sm text-gray-900 leading-relaxed">
                                {{ props.appeal.admin_response }}
                            </p>
                            <p class="text-xs text-gray-600 mt-2">
                                {{ props.appeal.reviewed_at }}
                                <template v-if="props.appeal.reviewer_name">
                                    - {{ props.appeal.reviewer_name }}
                                </template>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>

<style scoped>
input[style*="text-transform: uppercase"] {
    text-transform: uppercase !important;
}
</style>
