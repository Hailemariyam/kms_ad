<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from "../components/ui/avatar";
import { useInitials } from "../composables/useInitials";
import type { User, Employee } from "../types";
import { computed } from "vue";

interface Props {
    user: User;
    showEmail?: boolean;
    profilePicture?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    showEmail: false,
});

const { getInitials } = useInitials();

const employee = computed(() => props.user.employee);

const displayName = computed(() =>
    employee.value
        ? `${employee.value.first_name} ${employee.value.last_name}`
        : props.user.email
);

const displayPosition = computed(() => employee.value?.position ?? "");

const displayEmail = computed(() => employee.value?.email ?? props.user.email);

const displayProfilePicture = computed(() => {
    // Priority: profilePicture prop (from NavUser) -> employee.profile_picture -> empty
    const picture = props.profilePicture ?? employee.value?.profile_picture;

    console.log(
        "UserInfo - Received profilePicture prop:",
        props.profilePicture
    );
    console.log(
        "UserInfo - Employee profile picture:",
        employee.value?.profile_picture
    );
    console.log("UserInfo - Final picture URL:", picture);

    return picture || "";
});

const showAvatar = computed(() => {
    const profileUrl = displayProfilePicture.value;
    const shouldShow =
        profileUrl &&
        profileUrl !== "" &&
        profileUrl !== "null" &&
        profileUrl !== "/storage/null" &&
        profileUrl !== "undefined";

    console.log(
        "UserInfo - Should show avatar:",
        shouldShow,
        "Profile URL:",
        profileUrl
    );
    return shouldShow;
});
</script>

<template>
    <Avatar class="h-8 w-8 overflow-hidden rounded-lg">
        <AvatarImage
            v-if="showAvatar"
            :src="displayProfilePicture"
            :alt="displayName"
            @load="
                () =>
                    console.log(
                        'UserInfo - Image loaded successfully:',
                        displayProfilePicture
                    )
            "
            @error="(e) => { 
                console.warn('UserInfo - Profile image failed to load:', displayProfilePicture);
                (e.target as HTMLImageElement).style.display = 'none'; 
            }"
        />
        <AvatarFallback class="rounded-lg text-black dark:text-white">
            {{ getInitials(displayName) }}
        </AvatarFallback>
    </Avatar>

    <div class="grid flex-1 text-left text-sm leading-tight">
        <span class="truncate font-medium">{{ displayName }}</span>
        <span
            v-if="displayPosition"
            class="truncate text-xs text-muted-foreground"
            >{{ displayPosition }}</span
        >
        <span
            v-if="props.showEmail"
            class="truncate text-xs text-muted-foreground"
            >{{ displayEmail }}</span
        >
    </div>
</template>
