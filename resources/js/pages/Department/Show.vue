<script setup lang="ts">
import { Head, router } from "@inertiajs/vue3";
import {
    ArrowLeft,
    Users,
    Mail,
    Phone,
    Calendar,
    ExternalLink,
} from "lucide-vue-next";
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
import { BreadcrumbItem } from "../../types";

interface Employee {
    id: number;
    full_name: string;
    first_name: string;
    last_name: string;
    position: string;
    profile_picture?: string | null;
    email: string;
    phone: string;
    date_joined: string;
    social_links: {
        linkedin?: string | null;
        facebook?: string | null;
        twitter?: string | null;
        github?: string | null;
        personal_website?: string | null;
    };
}

interface Department {
    id: number;
    name: string;
    description: string;
    created_at: string;
    updated_at: string;
}

interface Statistics {
    total_employees: number;
    positions_breakdown: Array<{
        position: string;
        count: number;
        percentage: number;
    }>;
    recent_joiners: Employee[];
    employees_with_social: number;
}

const props = defineProps<{
    department: Department;
    employees: Employee[];
    statistics: Statistics;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Human Resource", href: route("dashboard") },
    { title: "የስራ ክፍሎች", href: route("departments.index") },
    { title: "የክፍል ትንተና", href: route("department.analytics") },
    { title: props.department.name, href: "" },
];

function viewEmployeeDetails(employeeId: number) {
    router.visit(route("employees.index", employeeId));
}

function getInitials(firstName: string, lastName: string): string {
    return `${firstName?.charAt(0) || ""}${lastName?.charAt(0) || ""}`;
}

function formatDate(dateString: string): string {
    return new Date(dateString).toLocaleDateString("en-GB");
}
</script>

<template>
    <Head :title="`${department.name} - Department Details`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Button
                        @click="router.visit(route('department.analytics'))"
                        variant="outline"
                        size="sm"
                    >
                        <ArrowLeft class="w-4 h-4 mr-2" />
                        ወደ ትንተና ገጽ
                    </Button>
                    <div>
                        <h1
                            class="text-3xl font-bold text-gray-900 dark:text-gray-100"
                        >
                            {{ department.name }}
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">
                            {{ department.description }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Department Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium"
                            >ጠቅላላ ሰራተኞች</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.total_employees }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium"
                            >የስራ ቦታ ዓይነቶች</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.positions_breakdown.length }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium"
                            >ማህበራዊ ዝርዝር ያላቸው</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.employees_with_social }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium"
                            >አዳዲስ ሰራተኞች</CardTitle
                        >
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.recent_joiners.length }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Positions Breakdown -->
            <Card>
                <CardHeader>
                    <CardTitle>የስራ ቦታዎች ስብስብ</CardTitle>
                    <CardDescription
                        >በዚህ ክፍል ውስጥ ያሉ የስራ ቦታዎች እና ሰራተኞች ብዛት</CardDescription
                    >
                </CardHeader>
                <CardContent>
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"
                    >
                        <div
                            v-for="position in statistics.positions_breakdown"
                            :key="position.position"
                            class="flex items-center justify-between p-4 border rounded-lg"
                        >
                            <div>
                                <div class="font-medium">
                                    {{ position.position }}
                                </div>
                                <div class="text-sm text-gray-600">
                                    {{ position.percentage }}%
                                </div>
                            </div>
                            <Badge>{{ position.count }}</Badge>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Employees Grid -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Users class="w-5 h-5" />
                        ሰራተኞች ({{ employees.length }})
                    </CardTitle>
                    <CardDescription
                        >በ{{ department.name }} ክፍል ውስጥ ያሉ
                        ሰራተኞች</CardDescription
                    >
                </CardHeader>
                <CardContent>
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
                    >
                        <div
                            v-for="employee in employees"
                            :key="employee.id"
                            class="border rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer"
                            @click="viewEmployeeDetails(employee.id)"
                        >
                            <!-- Employee Header -->
                            <div class="flex items-center space-x-4 mb-4">
                                <Avatar class="w-12 h-12">
                                    <AvatarImage
                                        v-if="employee.profile_picture"
                                        :src="`/storage/${employee.profile_picture}`"
                                        :alt="employee.full_name"
                                    />
                                    <AvatarFallback>
                                        {{
                                            getInitials(
                                                employee.first_name,
                                                employee.last_name
                                            )
                                        }}
                                    </AvatarFallback>
                                </Avatar>
                                <div class="flex-1">
                                    <h3 class="font-semibold">
                                        {{ employee.full_name }}
                                    </h3>
                                    <Badge variant="secondary" class="text-xs">
                                        {{ employee.position }}
                                    </Badge>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="space-y-2 text-sm">
                                <div class="flex items-center gap-2">
                                    <Mail class="w-4 h-4 text-gray-500" />
                                    <span class="truncate">{{
                                        employee.email
                                    }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Phone class="w-4 h-4 text-gray-500" />
                                    <span>{{ employee.phone }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Calendar class="w-4 h-4 text-gray-500" />
                                    <span>{{
                                        formatDate(employee.date_joined)
                                    }}</span>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div
                                v-if="
                                    Object.values(employee.social_links).some(
                                        (link) => link
                                    )
                                "
                                class="mt-4 pt-3 border-t"
                            >
                                <div class="flex gap-2 flex-wrap">
                                    <a
                                        v-if="employee.social_links.linkedin"
                                        :href="employee.social_links.linkedin"
                                        target="_blank"
                                        class="text-xs text-blue-600 hover:underline flex items-center gap-1"
                                        @click.stop
                                    >
                                        LinkedIn
                                        <ExternalLink class="w-3 h-3" />
                                    </a>
                                    <a
                                        v-if="employee.social_links.github"
                                        :href="employee.social_links.github"
                                        target="_blank"
                                        class="text-xs text-gray-700 hover:underline flex items-center gap-1"
                                        @click.stop
                                    >
                                        GitHub <ExternalLink class="w-3 h-3" />
                                    </a>
                                    <a
                                        v-if="
                                            employee.social_links
                                                .personal_website
                                        "
                                        :href="
                                            employee.social_links
                                                .personal_website
                                        "
                                        target="_blank"
                                        class="text-xs text-green-600 hover:underline flex items-center gap-1"
                                        @click.stop
                                    >
                                        Website <ExternalLink class="w-3 h-3" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
