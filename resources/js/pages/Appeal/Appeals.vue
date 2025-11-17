<script setup lang="ts">
import { Head, router } from "@inertiajs/vue3";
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
import {
    Avatar,
    AvatarFallback,
    AvatarImage,
} from "../../components/ui/avatar";
import { Input } from "../../components/ui/input";
import {
    FileText,
    Users,
    Clock,
    CheckCircle,
    XCircle,
    Eye,
    Search,
    Filter,
    Calendar,
    MessageSquare,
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

interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
}

const props = defineProps<{
    appeals: PaginatedResponse<Appeal>;
    filters?: {
        search?: string;
        status?: string;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Dashboard", href: route("dashboard") },
    { title: "አቤቱታዎች ማኔጅመንት", href: route("appeals.index") },
];

// Local state
const searchQuery = ref(props.filters?.search || "");
const statusFilter = ref(props.filters?.status || "");

// Computed properties
const totalAppeals = computed(() => props.appeals.total);
const pendingAppeals = computed(
    () =>
        props.appeals.data.filter((appeal) => appeal.status === "pending")
            .length
);
const approvedAppeals = computed(
    () =>
        props.appeals.data.filter((appeal) => appeal.status === "approved")
            .length
);
const rejectedAppeals = computed(
    () =>
        props.appeals.data.filter((appeal) => appeal.status === "rejected")
            .length
);

// Methods
function applyFilters() {
    router.get(
        route("appeals.index"),
        {
            search: searchQuery.value,
            status: statusFilter.value,
            page: 1,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
}

function clearFilters() {
    searchQuery.value = "";
    statusFilter.value = "";
    router.get(route("appeals.index"));
}

function viewAppeal(appealId: number) {
    router.visit(route("appeals.show", appealId));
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
            return FileText;
    }
}

function formatDate(dateString: string) {
    return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "short",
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

function changePage(page: number) {
    router.get(
        route("appeals.index"),
        {
            ...props.filters,
            page,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
}
</script>

<template>
    <Head title="Appeals Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1
                        class="text-3xl font-bold text-gray-900 dark:text-gray-100"
                    >
                        የአቤቱታዎች ማኔጅመንት
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        የሰራተኞች አቤቱታዎችን ይመልከቱ እና ይያዙ
                    </p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >ጠቅላላ አቤቱታዎች</CardTitle
                        >
                        <FileText class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ totalAppeals }}</div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >በመጠባበቅ ላይ</CardTitle
                        >
                        <Clock class="h-4 w-4 text-yellow-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-yellow-600">
                            {{ pendingAppeals }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">የጸደቁ</CardTitle>
                        <CheckCircle class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">
                            {{ approvedAppeals }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >የውድቅ ሆኑ</CardTitle
                        >
                        <XCircle class="h-4 w-4 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">
                            {{ rejectedAppeals }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Filters -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Filter class="w-5 h-5" />
                        ማጣሪያዎች
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <Input
                                v-model="searchQuery"
                                placeholder="በሰራተኛ ስም፣ ኮድ ወይም አቤቱታ ርዕስ ይፈልጉ..."
                                class="w-full"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                        <div class="flex-shrink-0">
                            <select
                                v-model="statusFilter"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <option value="">ሁሉም ሁኔታዎች</option>
                                <option value="pending">በመጠባበቅ ላይ</option>
                                <option value="approved">የጸደቁ</option>
                                <option value="rejected">የውድቅ ሆኑ</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <Button @click="applyFilters">
                                <Search class="w-4 h-4 mr-2" />
                                ፈልግ
                            </Button>
                            <Button @click="clearFilters" variant="outline">
                                አጽዳ
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Appeals List -->
            <div class="grid gap-6">
                <div
                    v-for="appeal in appeals.data"
                    :key="appeal.id"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-200"
                >
                    <div class="p-6">
                        <!-- Header Row -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-start gap-4">
                                <Avatar
                                    class="w-12 h-12 border-2 border-gray-200"
                                >
                                    <AvatarFallback
                                        class="bg-gradient-to-r from-blue-500 to-purple-500 text-white"
                                    >
                                        {{ getInitials(appeal.employee_name) }}
                                    </AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <h3
                                        class="text-lg font-semibold text-gray-900 dark:text-gray-100"
                                    >
                                        {{ appeal.appeal_title }}
                                    </h3>
                                    <div
                                        class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400 mt-1"
                                    >
                                        <span class="font-medium">{{
                                            appeal.employee_name
                                        }}</span>
                                        <span>•</span>
                                        <span>{{ appeal.employee_code }}</span>
                                        <span>•</span>
                                        <span>{{
                                            appeal.current_department
                                        }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <Badge
                                    :class="getStatusColor(appeal.status)"
                                    class="flex items-center gap-1"
                                >
                                    <component
                                        :is="getStatusIcon(appeal.status)"
                                        class="w-3 h-3"
                                    />
                                    {{ appeal.status_label }}
                                </Badge>
                                <span
                                    class="text-xs text-gray-500 dark:text-gray-400"
                                >
                                    {{ appeal.tracking_code }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Preview -->
                        <div class="mb-4">
                            <p
                                class="text-gray-700 dark:text-gray-300 text-sm line-clamp-2"
                            >
                                {{ appeal.appeal_description }}
                            </p>
                        </div>

                        <!-- Footer Row -->
                        <div
                            class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700"
                        >
                            <div
                                class="flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400"
                            >
                                <div class="flex items-center gap-1">
                                    <Calendar class="w-3 h-3" />
                                    <span>
                                        {{
                                            formatDate(appeal.created_at)
                                        }}</span
                                    >
                                </div>
                                <div
                                    v-if="appeal.reviewed_at"
                                    class="flex items-center gap-1"
                                >
                                    <MessageSquare class="w-3 h-3" />
                                    <span
                                        >ተገምግሞ:
                                        {{
                                            formatDate(appeal.reviewed_at)
                                        }}</span
                                    >
                                </div>
                                <div
                                    v-if="appeal.reviewer"
                                    class="flex items-center gap-1"
                                >
                                    <Users class="w-3 h-3" />
                                    <span>በ {{ appeal.reviewer.name }}</span>
                                </div>
                            </div>
                            <Button @click="viewAppeal(appeal.id)" size="sm">
                                <Eye class="w-4 h-4 mr-2" />
                                ዝርዝር ይመልከቱ
                            </Button>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="appeals.data.length === 0" class="text-center py-12">
                    <div
                        class="bg-gray-50 dark:bg-gray-800 rounded-lg p-8 max-w-md mx-auto"
                    >
                        <FileText
                            class="w-12 h-12 text-gray-400 mx-auto mb-4"
                        />
                        <h3
                            class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2"
                        >
                            ምንም አቤቱታዎች አልተገኙም
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            በአሁኑ ጊዜ ምንም የሰራተኛ አቤቱታዎች የሉም።
                        </p>
                        <Button @click="clearFilters" variant="outline">
                            ማጣሪያዎችን አጽዳ
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div
                v-if="appeals.last_page > 1"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-gray-700 dark:text-gray-300">
                    {{ appeals.from }}-{{ appeals.to }} ከ
                    {{ appeals.total }} ውጤቶች
                </div>
                <div class="flex items-center gap-2">
                    <Button
                        @click="changePage(appeals.current_page - 1)"
                        :disabled="appeals.current_page === 1"
                        variant="outline"
                        size="sm"
                    >
                        ቀዳሚ
                    </Button>
                    <template
                        v-for="page in Math.min(appeals.last_page, 5)"
                        :key="page"
                    >
                        <Button
                            @click="changePage(page)"
                            :variant="
                                page === appeals.current_page
                                    ? 'default'
                                    : 'outline'
                            "
                            size="sm"
                        >
                            {{ page }}
                        </Button>
                    </template>
                    <Button
                        @click="changePage(appeals.current_page + 1)"
                        :disabled="appeals.current_page === appeals.last_page"
                        variant="outline"
                        size="sm"
                    >
                        ቀጣይ
                    </Button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
