<script setup lang="ts">
import AppLayout from "../layouts/AppLayout.vue";
import { Head } from "@inertiajs/vue3";
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    CardDescription,
} from "../components/ui/card";
import { Separator } from "../components/ui/separator";
import { Badge } from "../components/ui/badge";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "../components/ui/table";
import {
    User,
    Award,
    BookOpen,
    Briefcase,
    GraduationCap,
    Layers,
    Star,
    FileText,
    CheckCircle,
    Share2,
    Projector,
} from "lucide-vue-next";
import Chart from "primevue/chart";

const props = defineProps<{
    stats: {
        employees: { total: number; recent: any[] };
        skills: { total: number; top: any[] };
        employeeSkills: { total: number };
        endorsements: { total: number; recent: any[] };
        knowledgeSharing: { total: number; recent: any[] };
        projects: { total: number; recent: any[] };
        achievements: { total: number; recent: any[] };
        certifications: { total: number; recent: any[] };
        education: { total: number; recent: any[] };
        experiences: { total: number; recent: any[] };
    };
}>();

const summaryCards = [
    {
        label: "ሰራተኞች",
        value: props.stats.employees.total,
        icon: User,
        color: "bg-blue-600",
    },
    {
        label: "የክህሎት ማረጋገጫዎች",
        value: props.stats.endorsements.total,
        icon: CheckCircle,
        color: "bg-green-600",
    },
    {
        label: "ፕሮጀክቶች",
        value: props.stats.projects.total,
        icon: Projector,
        color: "bg-pink-600",
    },
    {
        label: "ስኬቶች",
        value: props.stats.achievements.total,
        icon: Award,
        color: "bg-orange-500",
    },
    {
        label: "የምስክር ወረቀት",
        value: props.stats.certifications.total,
        icon: BookOpen,
        color: "bg-teal-600",
    },
];

// Helper: Map employee_id to employee name for tables
function getEmployeeName(id: number) {
    const emp = props.stats.employees.recent.find((e) => e.id === id);
    return emp ? `${emp.first_name} ${emp.last_name}` : `ID: ${id}`;
}

// Employees by Department (bar)
const departmentCounts = props.stats.employees.recent.reduce((acc, emp) => {
    acc[emp.department] = (acc[emp.department] || 0) + 1;
    return acc;
}, {});
const departmentChartData = {
    labels: Object.keys(departmentCounts),
    datasets: [
        {
            label: " በስራ ክፍል ሠራተኞች",
            data: Object.values(departmentCounts),
            backgroundColor: [
                "#3b82f6",
                "#f59e42",
                "#10b981",
                "#6366f1",
                "#f43f5e",
                "#a3e635",
            ],
        },
    ],
};
const departmentChartOptions = {
    responsive: true,
    plugins: { legend: { display: false } },
};

// Top Skills (pie) - Updated to work with skill_name directly
const skillLabels = props.stats.skills.top.map((s) => s.skill_name);
const skillCounts = props.stats.skills.top.map((s) => s.employees_count ?? 0);
const skillChartData = {
    labels: skillLabels,
    datasets: [
        {
            label: "ከፍተኛ ክህሎቶች",
            data: skillCounts,
            backgroundColor: [
                "#fbbf24",
                "#3b82f6",
                "#10b981",
                "#6366f1",
                "#f43f5e",
            ],
        },
    ],
};
const skillChartOptions = {
    responsive: true,
    plugins: { legend: { display: true, position: "bottom" } },
};

// Endorsements per Skill (bar) - Updated to work with skill_name directly
const endorsementSkillLabels = props.stats.endorsements.recent.map(
    (e) => e.skill_name ?? "አይታወቅም"
);
const endorsementSkillCounts = endorsementSkillLabels.reduce((acc, label) => {
    acc[label] = (acc[label] || 0) + 1;
    return acc;
}, {});
const endorsementSkillChartData = {
    labels: Object.keys(endorsementSkillCounts),
    datasets: [
        {
            label: "የክህሎት ማረጋገጫዎች በክህሎት",
            data: Object.values(endorsementSkillCounts),
            backgroundColor: "#10b981",
        },
    ],
};
const endorsementSkillChartOptions = {
    responsive: true,
    plugins: { legend: { display: false } },
};

// Projects by Role (doughnut)
const projectRoleLabels = props.stats.projects.recent.map(
    (p) => p.role ?? "አይታወቅም"
);
const projectRoleCounts = projectRoleLabels.reduce((acc, label) => {
    acc[label] = (acc[label] || 0) + 1;
    return acc;
}, {});
const projectRoleChartData = {
    labels: Object.keys(projectRoleCounts),
    datasets: [
        {
            label: "ፕሮጀክቶች በሚና",
            data: Object.values(projectRoleCounts),
            backgroundColor: [
                "#6366f1",
                "#f43f5e",
                "#3b82f6",
                "#fbbf24",
                "#10b981",
            ],
        },
    ],
};
const projectRoleChartOptions = {
    responsive: true,
    plugins: { legend: { display: true, position: "bottom" } },
};

// Achievements by Year (line)
const achievementYearLabels = props.stats.achievements.recent
    .map((a) => a.date_awarded?.slice(0, 4))
    .filter(Boolean);
const achievementYearCounts = achievementYearLabels.reduce((acc, year) => {
    acc[year] = (acc[year] || 0) + 1;
    return acc;
}, {});
const achievementYearChartData = {
    labels: Object.keys(achievementYearCounts),
    datasets: [
        {
            label: "በዓመት የተገኙ ስኬቶች",
            data: Object.values(achievementYearCounts),
            borderColor: "#f59e42",
            backgroundColor: "#fbbf24",
            fill: true,
            tension: 0.4,
        },
    ],
};
const achievementYearChartOptions = {
    responsive: true,
    plugins: { legend: { display: true, position: "bottom" } },
};
</script>

<template>
    <Head title="ዳሽቦርድ" />
    <AppLayout :breadcrumbs="[{ title: 'ዳሽቦርድ', href: '/dashboard' }]">
        <div class="flex flex-col gap-10 p-2 sm:p-6 min-h-screen">
            <!-- Summary Cards (KPI indicators) -->
            <div
                class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 mb-10"
            >
                <Card
                    v-for="card in summaryCards"
                    :key="card.label"
                    class="shadow-xl border border-gray-200 rounded-xl flex flex-col items-center justify-center py-6 px-4 transition hover:scale-[1.03] hover:shadow-2xl"
                >
                    <CardHeader
                        class="flex flex-col items-center gap-3 text-center"
                    >
                        <div
                            class="rounded-full p-3"
                            :class="card.color + ' bg-opacity-20'"
                        >
                            <component
                                :is="card.icon"
                                class="h-8 w-8 sm:h-10 sm:w-10"
                                :class="card.color"
                            />
                        </div>
                        <CardTitle class="text-lg font-semibold">{{
                            card.label
                        }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div
                            class="text-3xl sm:text-4xl font-extrabold tracking-tight"
                        >
                            {{ card.value }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts Section -->
            <div
                class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mb-10"
            >
                <Card class="shadow-lg border rounded-xl">
                    <CardHeader>
                        <CardTitle>ሠራተኞች በስራ ክፍል</CardTitle>
                        <CardDescription> የሰራተኞች በስራ ክፍል ስብስብ </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="bar"
                            :data="departmentChartData"
                            :options="departmentChartOptions"
                            class="h-[18rem] w-full"
                        />
                    </CardContent>
                </Card>
                <Card class="shadow-lg border rounded-xl">
                    <CardHeader>
                        <CardTitle>ከፍተኛ ክህሎቶች</CardTitle>
                        <CardDescription>
                            በሰራተኞች ውስጥ ታዋቂ ክህሎቶች
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="pie"
                            :data="skillChartData"
                            :options="skillChartOptions"
                            class="h-[18rem] w-full"
                        />
                    </CardContent>
                </Card>
                <Card class="shadow-lg border rounded-xl">
                    <CardHeader>
                        <CardTitle>የክህሎት ማረጋገጫዎች በክህሎት</CardTitle>
                        <CardDescription>
                            በክህሎት ላይ የሚኖሩ ማረጋገጫዎች ብዛት
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="bar"
                            :data="endorsementSkillChartData"
                            :options="endorsementSkillChartOptions"
                            class="h-[18rem] w-full"
                        />
                    </CardContent>
                </Card>
                <Card class="shadow-lg border rounded-xl">
                    <CardHeader>
                        <CardTitle>ፕሮጀክቶች በሚና</CardTitle>
                        <CardDescription> የፕሮጀክቶች ስብስብ በሚና </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="doughnut"
                            :data="projectRoleChartData"
                            :options="projectRoleChartOptions"
                            class="h-[18rem] w-full"
                        />
                    </CardContent>
                </Card>
                <Card class="shadow-lg border rounded-xl">
                    <CardHeader>
                        <CardTitle>በዓመት የተገኙ ስኬቶች</CardTitle>
                        <CardDescription> የስኬቶች ታሪክ በዓመት </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Chart
                            type="line"
                            :data="achievementYearChartData"
                            :options="achievementYearChartOptions"
                            class="h-[18rem] w-full"
                        />
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
