<script setup lang="ts">
import { ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import NavBar from "@/component/NavBar.vue";
import Footer from "@/component/Footer.vue";

// Define props interface
interface Employee {
    id: number;
    full_name: string;
    employee_code: string;
    department: string;
    position: string;
    email: string;
}

interface Props {
    employee?: Employee;
    success?: string;
    error?: string;
    appeal_tracking_code?: string;
}

const props = defineProps<Props>();

// Form steps
const currentStep = ref(1); // 1: Verify Employee, 2: Appeal Form
const verifiedEmployee = ref<Employee | null>(props.employee || null);

// Step 1: Employee Verification Form
const verificationForm = useForm({
    employee_code: "",
});

// Step 2: Appeal Submission Form
const appealForm = useForm({
    employee_code: "",
    appeal_title: "",
    appeal_description: "",
    email: "",
});

const loading = ref(false);

// If employee is already verified (from backend or session), go to step 2
if (verifiedEmployee.value) {
    currentStep.value = 2;
    appealForm.employee_code = verifiedEmployee.value.employee_code;
    appealForm.email = verifiedEmployee.value.email;
} else {
    // Check if there's employee data from session (from error redirect)
    const sessionEmployee = (window as any).history?.state?.employee;
    if (sessionEmployee) {
        verifiedEmployee.value = sessionEmployee;
        currentStep.value = 2;
        appealForm.employee_code = sessionEmployee.employee_code;
        appealForm.email = sessionEmployee.email;
    }
}

// Step 1: Verify Employee
const verifyEmployee = () => {
    loading.value = true;

    verificationForm.post("/verify-employee", {
        onSuccess: (page) => {
            // Employee found, move to step 2
            verifiedEmployee.value = page.props.employee as Employee;
            currentStep.value = 2;
            appealForm.employee_code = verifiedEmployee.value.employee_code;
            appealForm.email = verifiedEmployee.value.email;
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

// Step 2: Submit Appeal
const submitAppeal = () => {
    loading.value = true;

    appealForm.post("/submit-appeal", {
        onSuccess: () => {
            loading.value = false;
        },
        onError: (errors) => {
            loading.value = false;
            console.log("Appeal submission errors:", errors);
        },
        onFinish: () => {
            loading.value = false;
        },
        preserveState: true,
        preserveScroll: true,
    });
};

// Go back to step 1
const goBackToVerification = () => {
    currentStep.value = 1;
    verifiedEmployee.value = null;
    appealForm.reset();
    verificationForm.reset();
};

// Check for flash messages or validation errors
const hasSuccess = computed(
    () => props.success || appealForm.recentlySuccessful
);
const hasError = computed(
    () => props.error || verificationForm.hasErrors || appealForm.hasErrors
);
const message = computed(() => {
    if (hasSuccess.value)
        return (
            props.success ||
            "Appeal submitted successfully! You will receive updates via email."
        );
    if (hasError.value) {
        // Show more detailed error messages - prioritize appeal form errors
        const errorMessage =
            props.error ||
            Object.values(appealForm.errors)[0] ||
            Object.values(verificationForm.errors)[0] ||
            "An error occurred";

        return errorMessage;
    }
    return "";
});

const messageClass = computed(() => ({
    "bg-green-100 text-green-800 border border-green-200": hasSuccess.value,
    "bg-red-100 text-red-800 border border-red-200": hasError.value,
}));
</script>

<template>
    <div class="min-h-screen flex flex-col bg-white">
        <!-- Navigation -->
        <div class="max-w-7xl mx-auto w-full sticky top-0 sm:top-2 z-50">
            <NavBar />
        </div>

        <!-- Hero Section -->
        <section
            class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-slate-800 overflow-hidden max-w-7xl w-full mt-4 mx-auto"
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
                            id="appeal-grid"
                            x="0"
                            y="0"
                            width="50"
                            height="50"
                            patternUnits="userSpaceOnUse"
                        >
                            <circle cx="25" cy="25" r="2" fill="#3b82f6" />
                            <path
                                d="M0 25h50M25 0v50"
                                stroke="#3b82f6"
                                stroke-width="0.5"
                                opacity="0.3"
                            />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#appeal-grid)" />
                </svg>
            </div>

            <!-- Floating Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-16 sm:top-20 left-4 sm:left-10 w-20 h-20 sm:w-32 sm:h-32 bg-gradient-to-r from-amber-400 to-orange-400 rounded-full opacity-10 animate-pulse"
                ></div>
                <div
                    class="absolute top-32 sm:top-40 right-8 sm:right-20 w-16 h-16 sm:w-24 sm:h-24 bg-gradient-to-r from-orange-400 to-red-500 rounded-full opacity-8 animate-bounce"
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
                            class="bg-gradient-to-r from-amber-500 to-orange-600 rounded-2xl p-4 mr-4"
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
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                ></path>
                            </svg>
                        </div>
                    </div>

                    <h1
                        class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-4 sm:mb-6 leading-tight"
                    >
                        የሰራተኛ አቤቱታ
                        <span
                            class="bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text text-transparent block"
                        >
                            ማስገቢያ ቅጽ
                        </span>
                    </h1>

                    <!-- Description -->
                    <p
                        class="text-base sm:text-lg md:text-xl text-blue-100 max-w-3xl mx-auto mb-8 leading-relaxed"
                    >
                        የሰራተኛ ኮድዎን በመጠቀም የመምሪያ ወይም የሥራ ቦታ ለውጥ አቤቱታ ያስገቡ። የእርስዎ
                        አቤቱታ በሥርዓቱ አስተዳዳሪዎች ይገመገማል።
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
                <!-- Progress Steps -->
                <div class="mb-8 sm:mb-12">
                    <div class="flex items-center justify-center space-x-4">
                        <!-- Step 1 -->
                        <div class="flex items-center">
                            <div
                                :class="[
                                    'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2',
                                    currentStep >= 1
                                        ? 'bg-blue-500 text-white border-blue-500'
                                        : 'bg-gray-200 text-gray-500 border-gray-300',
                                ]"
                            >
                                1
                            </div>
                            <span
                                :class="[
                                    'ml-2 text-sm font-medium',
                                    currentStep >= 1
                                        ? 'text-blue-600'
                                        : 'text-gray-500',
                                ]"
                            >
                                የሰራተኛ ማረጋገጫ
                            </span>
                        </div>

                        <!-- Divider -->
                        <div
                            :class="[
                                'w-16 h-1 rounded',
                                currentStep >= 2
                                    ? 'bg-blue-500'
                                    : 'bg-gray-300',
                            ]"
                        ></div>

                        <!-- Step 2 -->
                        <div class="flex items-center">
                            <div
                                :class="[
                                    'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2',
                                    currentStep >= 2
                                        ? 'bg-blue-500 text-white border-blue-500'
                                        : 'bg-gray-200 text-gray-500 border-gray-300',
                                ]"
                            >
                                2
                            </div>
                            <span
                                :class="[
                                    'ml-2 text-sm font-medium',
                                    currentStep >= 2
                                        ? 'text-blue-600'
                                        : 'text-gray-500',
                                ]"
                            >
                                አቤቱታ ማስገባት
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div
                    class="bg-gradient-to-br from-white to-gray-50 rounded-2xl sm:rounded-3xl shadow-2xl border border-gray-200 overflow-hidden"
                >
                    <!-- Success/Error Messages - Only show once at the top -->
                    <div
                        v-if="message && (hasSuccess || hasError)"
                        :class="messageClass"
                        class="p-4 sm:p-6 mx-6 sm:mx-8 mt-6 sm:mt-8 rounded-xl flex items-start gap-3"
                    >
                        <svg
                            v-if="hasSuccess"
                            class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            ></path>
                        </svg>
                        <svg
                            v-else-if="hasError"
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
                            {{ message }}
                        </div>
                    </div>

                    <!-- Success State with Tracking Code -->
                    <div v-if="props.appeal_tracking_code" class="p-6 sm:p-8">
                        <div class="text-center">
                            <div class="mb-6">
                                <div
                                    class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4"
                                >
                                    <svg
                                        class="w-8 h-8 text-green-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                        ></path>
                                    </svg>
                                </div>
                                <h2
                                    class="text-2xl font-bold text-gray-900 mb-2"
                                >
                                    አቤቱታዎ በተሳካ ሁኔታ ተላክዋል!
                                </h2>
                                <p class="text-gray-600">
                                    የአቤቱታዎን መከታተያ ኮድ ይዘው ይጠብቁ
                                </p>
                            </div>

                            <div
                                class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6"
                            >
                                <p
                                    class="text-sm text-blue-800 font-medium mb-2"
                                >
                                    የመከታተያ ኮድ
                                </p>
                                <p
                                    class="text-2xl font-bold text-blue-600 tracking-wider"
                                >
                                    {{ props.appeal_tracking_code }}
                                </p>
                            </div>

                            <div class="text-sm text-gray-600 space-y-1">
                                <p>• የአቤቱታዎ በ24 ሰዓት ውስጥ ይገመገማል</p>
                                <p>• ውጤቱ በኢሜል ይላክልዎታል</p>
                                <p>• የመከታተያ ኮድዎን ይቀመጡ</p>
                            </div>

                            <!-- Track Appeal Button -->
                            <div class="mt-6 pt-6 border-t border-blue-200">
                                <a
                                    href="/track-appeal"
                                    class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors duration-200"
                                >
                                    <svg
                                        class="w-4 h-4 mr-2"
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
                                    የአቤቱታ ሁኔታ ይከታተሉ
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Step 1: Employee Verification -->
                    <div
                        v-else-if="currentStep === 1"
                        class="px-6 sm:px-8 py-8 sm:py-10"
                    >
                        <div class="text-center mb-8">
                            <div
                                class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4"
                            >
                                <svg
                                    class="w-8 h-8 text-blue-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    ></path>
                                </svg>
                            </div>
                            <h2
                                class="text-xl sm:text-2xl font-bold text-gray-900 mb-2"
                            >
                                የሰራተኛ ማረጋገጫ
                            </h2>
                            <p class="text-gray-600">
                                የሰራተኛ ኮድዎን ያስገቡ እና መለያዎትን ያረጋግጡ
                            </p>
                        </div>

                        <form
                            @submit.prevent="verifyEmployee"
                            class="space-y-6"
                        >
                            <div>
                                <label
                                    for="employee_code"
                                    class="block text-sm font-semibold text-gray-900 mb-2"
                                >
                                    የሰራተኛ ኮድ *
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
                                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V4a2 2 0 114 0v2m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"
                                            ></path>
                                        </svg>
                                    </div>
                                    <input
                                        id="employee_code"
                                        v-model="verificationForm.employee_code"
                                        type="text"
                                        required
                                        class="block w-full pl-12 pr-4 py-3 sm:py-4 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                        placeholder="የእርስዎን የሰራተኛ ኮድ ያስገቡ (ለምሳሌ: EMP-2025-7XH3YEKSS9)"
                                        :class="{
                                            'border-red-300 focus:ring-red-500':
                                                verificationForm.errors
                                                    .employee_code,
                                        }"
                                    />
                                </div>
                                <!-- Remove individual field error display to avoid duplication -->
                                <p class="mt-2 text-xs text-gray-500">
                                    የሰራተኛ ኮድዎን በትክክል ያስገቡ። ከ3-50 ቁምፊ መካከል መሆን
                                    አለበት።
                                </p>
                            </div>

                            <button
                                type="submit"
                                :disabled="
                                    verificationForm.processing ||
                                    loading ||
                                    !verificationForm.employee_code
                                "
                                class="w-full flex justify-center items-center py-3 sm:py-4 px-6 border border-transparent text-sm sm:text-base font-semibold rounded-xl text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg hover:shadow-xl"
                            >
                                <svg
                                    v-if="
                                        verificationForm.processing || loading
                                    "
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
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                    ></path>
                                </svg>
                                {{
                                    verificationForm.processing || loading
                                        ? "እየፈልግ ነው..."
                                        : "ማረጋገጥ"
                                }}
                            </button>
                        </form>
                    </div>

                    <!-- Step 2: Appeal Submission -->
                    <div
                        v-else-if="currentStep === 2 && verifiedEmployee"
                        class="px-6 sm:px-8 py-8 sm:py-10"
                    >
                        <!-- Employee Confirmation -->
                        <div
                            class="bg-green-50 border border-green-200 rounded-xl p-4 sm:p-6 mb-8"
                        >
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0"
                                >
                                    <svg
                                        class="w-6 h-6 text-green-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                        ></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3
                                        class="text-lg font-semibold text-green-900 mb-2"
                                    >
                                        የሰራተኛ መረጃ ተረጋግጧል
                                    </h3>
                                    <div
                                        class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm"
                                    >
                                        <div>
                                            <span
                                                class="font-medium text-green-800"
                                                >ስም:
                                            </span>
                                            <span class="text-green-700">{{
                                                verifiedEmployee.full_name
                                            }}</span>
                                        </div>
                                        <div>
                                            <span
                                                class="font-medium text-green-800"
                                                >መምሪያ:
                                            </span>
                                            <span class="text-green-700">{{
                                                verifiedEmployee.department
                                            }}</span>
                                        </div>
                                        <div>
                                            <span
                                                class="font-medium text-green-800"
                                                >የሥራ ቦታ:
                                            </span>
                                            <span class="text-green-700">{{
                                                verifiedEmployee.position
                                            }}</span>
                                        </div>
                                        <div>
                                            <span
                                                class="font-medium text-green-800"
                                                >ኢሜል:
                                            </span>
                                            <span class="text-green-700">{{
                                                verifiedEmployee.email
                                            }}</span>
                                        </div>
                                    </div>
                                    <button
                                        @click="goBackToVerification"
                                        class="mt-3 text-sm text-green-600 hover:text-green-700 font-medium"
                                    >
                                        ← ወደ የሰራተኛ ማረጋገጫ ተመለስ
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Appeal Form -->
                        <div class="text-center mb-8">
                            <h2
                                class="text-xl sm:text-2xl font-bold text-gray-900 mb-2"
                            >
                                አቤቱታ ማስገቢያ ቅጽ
                            </h2>
                            <p class="text-gray-600">የአቤቱታዎን ዝርዝር ያሟሉ</p>
                        </div>

                        <form @submit.prevent="submitAppeal" class="space-y-6">
                            <!-- Appeal Title -->
                            <div>
                                <label
                                    for="appeal_title"
                                    class="block text-sm font-semibold text-gray-900 mb-2"
                                >
                                    የአቤቱታ ርዕስ *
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
                                        id="appeal_title"
                                        v-model="appealForm.appeal_title"
                                        type="text"
                                        required
                                        maxlength="255"
                                        class="block w-full pl-12 pr-4 py-3 sm:py-4 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                        placeholder="ለምሳሌ: የመምሪያ ለውጥ ጥያቄ"
                                        :class="{
                                            'border-red-300 focus:ring-red-500':
                                                appealForm.errors.appeal_title,
                                        }"
                                    />
                                </div>
                                <!-- Show individual field errors only if not showing global error -->
                                <p
                                    v-if="
                                        appealForm.errors.appeal_title &&
                                        !message
                                    "
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ appealForm.errors.appeal_title }}
                                </p>
                                <p class="mt-2 text-xs text-gray-500">
                                    ከ5-255 ቁምፊ መካከል መሆን አለበት
                                </p>
                            </div>

                            <!-- Appeal Description -->
                            <div>
                                <label
                                    for="appeal_description"
                                    class="block text-sm font-semibold text-gray-900 mb-2"
                                >
                                    የአቤቱታ ዝርዝር ምክንያት *
                                </label>
                                <textarea
                                    id="appeal_description"
                                    v-model="appealForm.appeal_description"
                                    rows="6"
                                    required
                                    maxlength="2000"
                                    class="block w-full px-4 py-3 sm:py-4 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base resize-none"
                                    placeholder="የአቤቱታዎን ምክንያት በዝርዝር ያብራሩ... ለምሳሌ፡ የመምሪያ ለውጥ፣ የሥራ ቦታ ለውጥ ወይም ሌላ ጉዳይ"
                                    :class="{
                                        'border-red-300 focus:ring-red-500':
                                            appealForm.errors
                                                .appeal_description,
                                    }"
                                ></textarea>
                                <!-- Show individual field errors only if not showing global error -->
                                <p
                                    v-if="
                                        appealForm.errors.appeal_description &&
                                        !message
                                    "
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ appealForm.errors.appeal_description }}
                                </p>
                                <p class="mt-2 text-xs text-gray-500">
                                    ከ20-2000 ቁምፊ መካከል መሆን አለበት ({{
                                        appealForm.appeal_description.length
                                    }}/2000)
                                </p>
                            </div>

                            <!-- Email (editable) -->
                            <div>
                                <label
                                    for="email"
                                    class="block text-sm font-semibold text-gray-900 mb-2"
                                >
                                    የኢሜል አድራሻ *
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
                                                d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                            ></path>
                                        </svg>
                                    </div>
                                    <input
                                        id="email"
                                        v-model="appealForm.email"
                                        type="email"
                                        required
                                        class="block w-full pl-12 pr-4 py-3 sm:py-4 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                        :class="{
                                            'border-red-300 focus:ring-red-500':
                                                appealForm.errors.email,
                                        }"
                                    />
                                </div>
                                <!-- Show individual field errors only if not showing global error -->
                                <p
                                    v-if="appealForm.errors.email && !message"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ appealForm.errors.email }}
                                </p>
                                <p class="mt-2 text-xs text-gray-500">
                                    የአቤቱታዎ ውጤት ወደዚህ ኢሜል ይላካል
                                </p>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4">
                                <button
                                    type="submit"
                                    :disabled="appealForm.processing || loading"
                                    class="w-full flex justify-center items-center py-3 sm:py-4 px-6 border border-transparent text-sm sm:text-base font-semibold rounded-xl text-white bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl"
                                >
                                    <svg
                                        v-if="appealForm.processing || loading"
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
                                        class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform duration-200"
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
                                    {{
                                        appealForm.processing || loading
                                            ? "እየተላክ ነው..."
                                            : "አቤቱታ ላክ"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Additional Info (shown on both steps) -->
                    <div
                        v-if="!props.appeal_tracking_code"
                        class="bg-blue-50 border-t border-blue-100 px-6 sm:px-8 py-6"
                    >
                        <div class="flex items-start gap-3">
                            <div
                                class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center"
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
                                        d="M13 16h-1v-4h-1m-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                    ></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3
                                    class="text-sm font-semibold text-blue-900 mb-2"
                                >
                                    አስፈላጊ መረጃ
                                </h3>
                                <ul
                                    class="text-xs sm:text-sm text-blue-800 space-y-1"
                                >
                                    <li>• የሰራተኛ ኮድዎ በኢሜል የተላከልዎት መሆን አለበት</li>
                                    <li>• አቤቱታዎ በ24 ሰዓት ውስጥ ይገመገማል</li>
                                    <li>• ውጤቱ በኢሜል ይላክልዎታል</li>
                                    <li>• በጊዜ አንድ አቤቱታ ብቻ ማስገባት ይችላሉ</li>
                                </ul>

                                <!-- Track Appeal Button -->
                                <div class="mt-4 pt-4 border-t border-blue-200">
                                    <a
                                        href="/track-appeal"
                                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-all duration-200 hover:scale-105 shadow-md hover:shadow-lg"
                                    >
                                        <svg
                                            class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-2"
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
                                        የአቤቱታ ሁኔታ ይከታተሉ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>

<style scoped>
/* Add any component-specific styles here */
</style>
