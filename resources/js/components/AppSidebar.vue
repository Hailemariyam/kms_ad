<script setup lang="ts">
import NavMain from "../components/NavMain.vue";
import { usePage } from "@inertiajs/vue3";

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from "../components/ui/sidebar";
import { type NavItem } from "../types";
import { Link } from "@inertiajs/vue3";
import {
    BookOpen,
    Building2,
    CreditCard,
    FileText,
    Heart,
    HelpCircle,
    Image,
    Info,
    LayoutGrid,
    Mail,
    MapPin,
    Newspaper,
    Target,
    UserCircle,
    Users,
} from "lucide-vue-next";

import AppLogo from "./AppLogo.vue";
import NavUser from "./NavUser.vue";
import { route } from "ziggy-js";
import { computed } from "vue";

interface ContentManagementProps {
    contentManagementLogo?: string;
}

defineProps<ContentManagementProps>();

const page = usePage();
const userRole = (page.props.auth as { role: string }).role;

// Head-only routes
const headNavItems = [
    {
        title: "ተሞክሮ",
        href: route("experiences.index"),
        icon: Target,
    },
    {
        title: "ፕሮጀክቶች",
        href: route("projects.index"),
        icon: Image,
    },
    {
        title: "የሰራተኛ ክህሎቶች",
        href: route("employee-skills.index"),
        icon: FileText,
    },
    {
        title: "ስኬቶች",
        href: route("achievements.index"),
        icon: Info,
    },
    {
        title: "የምስክር ወረቀት",
        href: route("certifications.index"),
        icon: HelpCircle,
    },
    {
        title: "የትምህርት መረጃ",
        href: route("educations.index"),
        icon: Heart,
    },
    {
        title: "የእውቀት አስተዳደር",
        href: route("knowledge-management.index"),
        icon: Mail,
    },
    {
        title: "ክህሎት ማረጋገጫ",
        href: route("endorsements.index"),
        icon: Building2,
    },
    {
        title: "የስራ መደቦች",
        href: route("departments.head.index"),
        icon: CreditCard,
    }
];

const mainNavItems: NavItem[] = [
    {
        title: "ዳሽቦርድ",
        href: route("dashboard"),
        icon: LayoutGrid,
    },

    {
        title: "መደቦች",
        href: route("departments.index"),
        icon: Users,
    },
    {
        title: "ጋለሪ",
        href: route("gallery.index"),
        icon: Image,
    },
    {
        title: "አቤቱታ መረጃ",
        href: route("appeals.index"),
        icon: UserCircle,
    },
];

const filteredNavItems = computed(() => {
    // "ሰራተኞች አስተዳደር" should always be included for both admin and head
    const employeeRoute = route("employees.index");

    // Remove duplicate "ሰራተኞች አስተዳደር" from headNavItems if present
    const headItems = headNavItems.filter(
        (item) => item.href !== employeeRoute
    );

    if (userRole === "head") {
        return [
            {
                title: "የሰራተኞች አስተዳደር",
                href: employeeRoute,
                icon: Newspaper,
            },
            ...headItems,
        ];
    }
    // For admin, show all except head-only routes, but always include "ሰራተኞች አስተዳደር"
    const mainItems = mainNavItems.filter(
        (item) => item.href !== employeeRoute
    );
    return [
        ...mainItems,
        {
            title: "ሰራተኞች አስተዳደር",
            href: employeeRoute,
            icon: Newspaper,
        },
    ];
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo
                                :contentManagementLogo="
                                    contentManagementLogo ?? ''
                                "
                            />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="filteredNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
