<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { ref, computed } from "vue";
import { route } from "ziggy-js";
import AppLayout from "../../layouts/AppLayout.vue";
import { Button } from "../../components/ui/button";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "../../components/ui/card";
import { Badge } from "../../components/ui/badge";
import { Textarea } from "../../components/ui/textarea";
import {
    Avatar,
    AvatarFallback,
    AvatarImage,
} from "../../components/ui/avatar";
import {
    ArrowLeft,
    Clock,
    CheckCircle,
    XCircle,
    User,
    Mail,
    Building,
    Briefcase,
    Calendar,
    MessageSquare,
    Send,
} from "lucide-vue-next";
import { BreadcrumbItem } from "../../types";

interface Appeal {
    id: number;
    tracking_code: string;
    employee_code: string;
    employee_name: string;
    employee_email: string;
    current_department: string;
    current_position: string;
    appeal_title: string;
    appeal_description: string;
    status: "pending" | "approved" | "rejected";
    status_label: string;
    admin_response?: string;
    reviewer?: {
        id: number;
        name: string;
    };
    reviewed_at?: string;
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    appeal: Appeal;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Dashboard", href: route("dashboard") },
    { title: "አቤቱታዎች ማኔጅመንት", href: route("appeals.index") },
    { title: `አቤቱታ ${props.appeal.tracking_code}`, href: "#" },
];

// Form for reviewing appeal
const reviewForm = useForm({
    status: "",
    admin_response: "",
});

const isReviewing = ref(false);

// Methods
function startReview(status: "approved" | "rejected") {
    reviewForm.status = status;
    isReviewing.value = true;
}

function cancelReview() {
    isReviewing.value = false;
    reviewForm.reset();
}

function submitReview() {
    reviewForm.put(route("appeals.review", props.appeal.id), {
        onSuccess: () => {
            isReviewing.value = false;
            reviewForm.reset();
        },
    });
}

function goBack() {
    router.visit(route("appeals.index"));
}

function getStatusColor(status: string) {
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
}

function getStatusIcon(status: string) {
    switch (status) {
        case "pending":
            return Clock;
        case "approved":
            return CheckCircle;
        case "rejected":
            return XCircle;
        default:
            return Clock;
    }
}

function formatDate(dateString: string) {
    return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
}

function getInitials(name: string) {
    return name
        .split(" ")
        .map((n) => n.charAt(0))
        .join("")
        .toUpperCase();
}

const canReview = computed(() => props.appeal.status === "pending");
const isApprovalForm = computed(() => reviewForm.status === "approved");
const isRejectionForm = computed(() => reviewForm.status === "rejected");
</script>

<template>
    <Head :title="`Appeal ${appeal.tracking_code}`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button @click="goBack" variant="outline" size="sm">
                        <ArrowLeft class="w-4 h-4 mr-2" />
                        ተመለስ
                    </Button>
                    <div>
                        <h1
                            class="text-2xl font-bold text-gray-900 dark:text-gray-100"
                        >
                            አቤቱታ {{ appeal.tracking_code }}
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">
                            {{ appeal.appeal_title }}
                        </p>
                    </div>
                </div>
                <Badge
                    :class="getStatusColor(appeal.status)"
                    class="flex items-center gap-2 px-3 py-1"
                >
                    <component
                        :is="getStatusIcon(appeal.status)"
                        class="w-4 h-4"
                    />
                    {{ appeal.status_label }}
                </Badge>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Appeal Details -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <MessageSquare class="w-5 h-5" />
                                የአቤቱታ ዝርዝሮች
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div>
                                <h3
                                    class="font-semibold text-gray-900 dark:text-gray-100 mb-2"
                                >
                                    {{ appeal.appeal_title }}
                                </h3>
                                <div
                                    class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4"
                                >
                                    <p
                                        class="text-gray-700 dark:text-gray-300 leading-relaxed"
                                    >
                                        {{ appeal.appeal_description }}
                                    </p>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400"
                            >
                                <div class="flex items-center gap-1">
                                    <Calendar class="w-3 h-3" />
                                    <span>
                                        {{
                                            formatDate(appeal.created_at)
                                        }}</span
                                    >
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Admin Response -->
                    <Card v-if="appeal.admin_response">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <MessageSquare class="w-5 h-5" />
                                የአድሚን ምላሽ
                            </CardTitle>
                            <CardDescription v-if="appeal.reviewed_at">
                                {{ formatDate(appeal.reviewed_at) }}
                                <span v-if="appeal.reviewer">
                                    - በ {{ appeal.reviewer.name }}</span
                                >
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div
                                :class="[
                                    'rounded-lg p-4 border-l-4',
                                    appeal.status === 'approved'
                                        ? 'bg-green-50 border-green-400 dark:bg-green-900/20'
                                        : 'bg-red-50 border-red-400 dark:bg-red-900/20',
                                ]"
                            >
                                <p
                                    class="text-gray-700 dark:text-gray-300 leading-relaxed"
                                >
                                    {{ appeal.admin_response }}
                                </p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Review Form -->
                    <Card v-if="canReview">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Send class="w-5 h-5" />
                                አቤቱታውን ይገምግሙ
                            </CardTitle>
                            <CardDescription>
                                ይህንን አቤቱታ ማጽደቅ ወይም መሻር ይችላሉ
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="!isReviewing" class="flex gap-3">
                                <Button
                                    @click="startReview('approved')"
                                    class="bg-green-600 hover:bg-green-700"
                                >
                                    <CheckCircle class="w-4 h-4 mr-2" />
                                    አጽድቅ
                                </Button>
                                <Button
                                    @click="startReview('rejected')"
                                    variant="destructive"
                                >
                                    <XCircle class="w-4 h-4 mr-2" />
                                    አትቀበል
                                </Button>
                            </div>

                            <div v-else class="space-y-4">
                                <div
                                    class="flex items-center gap-2 p-3 rounded-lg"
                                    :class="[
                                        isApprovalForm
                                            ? 'bg-green-50 text-green-800 dark:bg-green-900/20'
                                            : 'bg-red-50 text-red-800 dark:bg-red-900/20',
                                    ]"
                                >
                                    <component
                                        :is="
                                            isApprovalForm
                                                ? CheckCircle
                                                : XCircle
                                        "
                                        class="w-5 h-5"
                                    />
                                    <span class="font-medium">
                                        {{
                                            isApprovalForm
                                                ? "አቤቱታውን እያጸደቁ ነው"
                                                : "አቤቱታውን እየሻሩ ነው"
                                        }}
                                    </span>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                    >
                                        ምላሽ ወይም አስተያየት *
                                    </label>
                                    <Textarea
                                        v-model="reviewForm.admin_response"
                                        rows="4"
                                        :placeholder="
                                            isApprovalForm
                                                ? 'አቤቱታው ለምን እንደጸደቀ ይግለጹ...'
                                                : 'አቤቱታው ለምን እንደተሻረ ይግለጹ...'
                                        "
                                        required
                                    />
                                    <p
                                        v-if="reviewForm.errors.admin_response"
                                        class="mt-1 text-sm text-red-600"
                                    >
                                        {{ reviewForm.errors.admin_response }}
                                    </p>
                                </div>

                                <div class="flex gap-3">
                                    <Button
                                        @click="submitReview"
                                        :disabled="
                                            reviewForm.processing ||
                                            !reviewForm.admin_response
                                        "
                                        :class="
                                            isApprovalForm
                                                ? 'bg-green-600 hover:bg-green-700'
                                                : ''
                                        "
                                        :variant="
                                            isApprovalForm
                                                ? 'default'
                                                : 'destructive'
                                        "
                                    >
                                        <Send class="w-4 h-4 mr-2" />
                                        {{
                                            reviewForm.processing
                                                ? "እየላክ..."
                                                : "ምላሽ ላክ"
                                        }}
                                    </Button>
                                    <Button
                                        @click="cancelReview"
                                        variant="outline"
                                    >
                                        ሰርዝ
                                    </Button>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Employee Info -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <User class="w-5 h-5" />
                                የሰራተኛ መረጃ
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="flex items-center gap-3">
                                <Avatar
                                    class="w-12 h-12 border-2 border-gray-200"
                                >
                                    <AvatarFallback
                                        class="bg-gradient-to-r from-blue-500 to-purple-500 text-white"
                                    >
                                        {{ getInitials(appeal.employee_name) }}
                                    </AvatarFallback>
                                </Avatar>
                                <div>
                                    <h3
                                        class="font-semibold text-gray-900 dark:text-gray-100"
                                    >
                                        {{ appeal.employee_name }}
                                    </h3>
                                    <p
                                        class="text-sm text-gray-600 dark:text-gray-400"
                                    >
                                        {{ appeal.employee_code }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center gap-2 text-sm">
                                    <Mail class="w-4 h-4 text-gray-400" />
                                    <span
                                        class="text-gray-600 dark:text-gray-400"
                                        >{{ appeal.employee_email }}</span
                                    >
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Building class="w-4 h-4 text-gray-400" />
                                    <span
                                        class="text-gray-600 dark:text-gray-400"
                                        >{{ appeal.current_department }}</span
                                    >
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Briefcase class="w-4 h-4 text-gray-400" />
                                    <span
                                        class="text-gray-600 dark:text-gray-400"
                                        >{{ appeal.current_position }}</span
                                    >
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Appeal Timeline -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Calendar class="w-5 h-5" />
                                የአቤቱታ ታሪክ
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-4">
                                <!-- Submitted -->
                                <div class="flex items-start gap-3">
                                    <div
                                        class="w-2 h-2 bg-blue-500 rounded-full mt-2"
                                    ></div>
                                    <div>
                                        <p
                                            class="text-sm font-medium text-gray-900 dark:text-gray-100"
                                        ></p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400"
                                        >
                                            {{ formatDate(appeal.created_at) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Processing -->
                                <div class="flex items-start gap-3">
                                    <div
                                        :class="[
                                            'w-2 h-2 rounded-full mt-2',
                                            appeal.status === 'pending'
                                                ? 'bg-yellow-500 animate-pulse'
                                                : 'bg-gray-300',
                                        ]"
                                    ></div>
                                    <div>
                                        <p
                                            class="text-sm font-medium text-gray-900 dark:text-gray-100"
                                        >
                                            በሂደት ላይ
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400"
                                        >
                                            {{
                                                appeal.status === "pending"
                                                    ? "አሁን እየታየ ነው"
                                                    : "ሂደቱ ተጠናቅቋል"
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Reviewed -->
                                <div
                                    v-if="appeal.reviewed_at"
                                    class="flex items-start gap-3"
                                >
                                    <div
                                        :class="[
                                            'w-2 h-2 rounded-full mt-2',
                                            appeal.status === 'approved'
                                                ? 'bg-green-500'
                                                : 'bg-red-500',
                                        ]"
                                    ></div>
                                    <div>
                                        <p
                                            class="text-sm font-medium text-gray-900 dark:text-gray-100"
                                        >
                                            {{
                                                appeal.status === "approved"
                                                    ? "አቤቱታ ጸድቋል"
                                                    : "አቤቱታ ውድቅ ሆኗል"
                                            }}
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400"
                                        >
                                            {{ formatDate(appeal.reviewed_at) }}
                                            <span v-if="appeal.reviewer">
                                                - በ
                                                {{ appeal.reviewer.name }}</span
                                            >
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
