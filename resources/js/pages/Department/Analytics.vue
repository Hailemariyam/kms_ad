<script setup lang="ts">
import { Head, router } from "@inertiajs/vue3";
import { Building, Users, Eye, BarChart3, TrendingUp } from "lucide-vue-next";
import { computed } from "vue";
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
import Chart from "primevue/chart";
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
}

interface Position {
    position: string;
    count: number;
    employees: string[];
}

interface Department {
    id: number;
    name: string;
    description: string;
    employees_count: number;
    employees: Employee[];
    positions: Position[];
}

interface Statistics {
    total_departments: number;
    total_employees: number;
    departments_with_employees: number;
    departments_without_employees: number;
    average_employees_per_department: number;
    largest_department: { name: string; employees_count: number };
    most_common_positions: Array<{ position: string; count: number }>;
    departments_by_size: Array<{
        id: number;
        name: string;
        employees_count: number;
    }>;
}

const props = defineProps<{
    departments: Department[];
    statistics: Statistics;
    error?: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Human Resource", href: route("dashboard") },
    { title: "የስራ ክፍሎች", href: route("departments.index") },
    { title: "የክፍል ትንተና", href: route("department.analytics") },
];

// Chart data for departments by size
const departmentSizeChartData = computed(() => ({
    labels: props.statistics.departments_by_size.map((d) => d.name),
    datasets: [
        {
            label: "ሰራተኞች ብዛት",
            data: props.statistics.departments_by_size.map(
                (d) => d.employees_count
            ),
            backgroundColor: [
                "#3b82f6",
                "#10b981",
                "#f59e0b",
                "#ef4444",
                "#8b5cf6",
                "#06b6d4",
                "#84cc16",
                "#f97316",
                "#ec4899",
                "#6b7280",
            ],
        },
    ],
}));

// Chart data for positions distribution
const positionsChartData = computed(() => ({
    labels: props.statistics.most_common_positions.map((p) => p.position),
    datasets: [
        {
            label: "የስራ ቦታዎች",
            data: props.statistics.most_common_positions.map((p) => p.count),
            backgroundColor: [
                "#3b82f6",
                "#10b981",
                "#f59e0b",
                "#ef4444",
                "#8b5cf6",
            ],
        },
    ],
}));

const chartOptions = {
    responsive: true,
    plugins: {
        legend: { display: true, position: "bottom" as const },
    },
};

function viewDepartmentDetails(departmentId: number) {
    router.visit(route("department.show.analytics", departmentId));
}

function getInitials(firstName: string, lastName: string): string {
    return `${firstName?.charAt(0) || ""}${lastName?.charAt(0) || ""}`;
}
</script>

<template>
    <Head title="Department Analytics" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1
                        class="text-3xl font-bold text-gray-900 dark:text-gray-100"
                    >
                        የስራ ክፍል ትንተና
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        በእያንዳንዱ የስራ ክፍል ውስጥ ያሉ ሰራተኞችን እና የስራ ቦታዎችን ይመልከቱ
                    </p>
                </div>
                <Button
                    @click="router.visit(route('departments.index'))"
                    variant="outline"
                >
                    <Building class="w-4 h-4 mr-2" />
                    ወደ ክፍሎች ዝርዝር
                </Button>
            </div>

            <!-- Error Message -->
            <div
                v-if="props.error"
                class="bg-red-50 border border-red-200 rounded-lg p-4"
            >
                <p class="text-red-800">{{ props.error }}</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >ጠቅላላ ክፍሎች</CardTitle
                        >
                        <Building class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.total_departments }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >ጠቅላላ ሰራተኞች</CardTitle
                        >
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.total_employees }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >አማካይ በክፍል</CardTitle
                        >
                        <BarChart3 class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ statistics.average_employees_per_department }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium"
                            >ትልቁ ክፍል</CardTitle
                        >
                        <TrendingUp class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-lg font-bold">
                            {{ statistics.largest_department?.name }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            {{
                                statistics.largest_department?.employees_count
                            }}
                            ሰራተኞች
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle>ክፍሎች በሰራተኞች ብዛት</CardTitle>
                        <CardDescription
                            >በእያንዳንዱ ክፍል ውስጥ ያሉ ሰራተኞች ብዛት</CardDescription
                        >
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="bar"
                            :data="departmentSizeChartData"
                            :options="chartOptions"
                            class="h-80"
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>ታዋቂ የስራ ቦታዎች</CardTitle>
                        <CardDescription
                            >በድርጅቱ ውስጥ በጣም የተለመዱ የስራ ቦታዎች</CardDescription
                        >
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="doughnut"
                            :data="positionsChartData"
                            :options="chartOptions"
                            class="h-80"
                        />
                    </CardContent>
                </Card>
            </div>

            <!-- Departments Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <Card
                    v-for="department in departments"
                    :key="department.id"
                    class="hover:shadow-lg transition-shadow"
                >
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <div>
                                <CardTitle class="text-lg">{{
                                    department.name
                                }}</CardTitle>
                                <CardDescription>{{
                                    department.description
                                }}</CardDescription>
                            </div>
                            <Badge variant="secondary">
                                {{ department.employees_count }} ሰራተኞች
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <!-- Positions Summary -->
                        <div class="mb-4">
                            <h4 class="text-sm font-medium mb-2">የስራ ቦታዎች:</h4>
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="position in department.positions"
                                    :key="position.position"
                                    variant="outline"
                                    class="text-xs"
                                >
                                    {{ position.position }} ({{
                                        position.count
                                    }})
                                </Badge>
                            </div>
                        </div>

                        <!-- Employee Avatars Preview -->
                        <div class="mb-4">
                            <h4 class="text-sm font-medium mb-2">ሰራተኞች:</h4>
                            <div class="flex -space-x-2">
                                <Avatar
                                    v-for="(
                                        employee, index
                                    ) in department.employees.slice(0, 5)"
                                    :key="employee.id"
                                    class="w-8 h-8 border-2 border-white"
                                >
                                    <AvatarImage
                                        v-if="employee.profile_picture"
                                        :src="`/storage/${employee.profile_picture}`"
                                        :alt="employee.full_name"
                                    />
                                    <AvatarFallback class="text-xs">
                                        {{
                                            getInitials(
                                                employee.first_name,
                                                employee.last_name
                                            )
                                        }}
                                    </AvatarFallback>
                                </Avatar>
                                <div
                                    v-if="department.employees.length > 5"
                                    class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 border-2 border-white flex items-center justify-center text-xs font-medium"
                                >
                                    +{{ department.employees.length - 5 }}
                                </div>
                            </div>
                        </div>

                        <!-- View Details Button -->
                        <Button
                            @click="viewDepartmentDetails(department.id)"
                            class="w-full"
                            variant="outline"
                        >
                            <Eye class="w-4 h-4 mr-2" />
                            ዝርዝር ይመልከቱ
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
