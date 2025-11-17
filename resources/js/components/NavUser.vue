<script setup lang="ts">
import UserInfo from "../components/UserInfo.vue";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from "../components/ui/dropdown-menu";
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from "../components/ui/sidebar";
import { type User } from "../types";
import { usePage } from "@inertiajs/vue3";
import { ChevronsUpDown } from "lucide-vue-next";
import UserMenuContent from "./UserMenuContent.vue";
import { computed } from "vue";

const page = usePage();
const user = page.props.auth.user as User;

const { isMobile, state } = useSidebar();

// Get the profile picture from the shared auth data (the middleware is already providing it correctly)
const profilePicture = computed(() => {
    // The middleware is sharing profile_picture at the auth level
    const authProfilePicture = page.props.auth.profile_picture as string | null;

    console.log(
        "NavUser - Auth profile picture from middleware:",
        authProfilePicture
    );
    console.log(
        "NavUser - User employee profile picture:",
        user?.employee?.profile_picture
    );

    // Use the auth.profile_picture first (this is what the middleware is setting)
    if (authProfilePicture) {
        return authProfilePicture;
    }

    // Fallback to user.employee.profile_picture if available
    if (user?.employee?.profile_picture) {
        return user.employee.profile_picture;
    }

    return null;
});

console.log("NavUser - Final profile picture value:", profilePicture.value);
</script>

<template>
    <SidebarMenu>
        <SidebarMenuItem>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton
                        size="lg"
                        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
                    >
                        <UserInfo
                            :user="user"
                            :profile-picture="profilePicture"
                        />
                        <ChevronsUpDown class="ml-auto size-4" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>
                <DropdownMenuContent
                    class="w-(--reka-dropdown-menu-trigger-width) min-w-56 rounded-lg"
                    :side="
                        isMobile
                            ? 'bottom'
                            : state === 'collapsed'
                            ? 'left'
                            : 'bottom'
                    "
                    align="end"
                    :side-offset="4"
                >
                    <UserMenuContent
                        :user="user"
                        :profile-picture="profilePicture"
                    />
                </DropdownMenuContent>
            </DropdownMenu>
        </SidebarMenuItem>
    </SidebarMenu>
</template>
