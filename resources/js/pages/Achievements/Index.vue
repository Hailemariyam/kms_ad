<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { Edit, Plus, Trash2, Eye } from "lucide-vue-next";
import { computed, ref } from "vue";
import { route } from "ziggy-js";
import { createColumn } from "../../components/DataTable/renderers";
import ServerDataTable from "../../components/DataTable/ServerDataTable.vue";
import { Button } from "../../components/ui/button";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "../../components/ui/dialog";
import { useServerDataTable } from "../../composables/useServerDataTable";
import AppLayout from "../../layouts/AppLayout.vue";
import { BreadcrumbItem } from "../../types";

interface Employee {
    id: number;
    first_name: string;
    last_name: string;
    position?: string;
    department?: string;
}

interface Achievement {
    id: number;
    employee_id: number;
    employee?: Employee;
    title: string;
    description: string;
    date_awarded: string;
    formatted_date: string;
    time_since_awarded: string;
    achievement_year: number;
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    achievements: {
        data: Achievement[];
        meta: {
            total: number;
            count: number;
            per_page: number;
            current_page: number;
            total_pages: number;
            from: number;
            last_page: number;
            links: Array<{
                url: string | null;
                label: string;
                active: boolean;
            }>;
            path: string;
            to: number;
        };
        links: {
            first: string;
            last: string;
            prev: string | null;
            next: string | null;
        };
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "ስኬቶች", href: route("achievements.index") },
];

const {
    handleSearch,
    handleSort,
    handlePageChange,
    handleFilter,
    clearFilters,
    refresh,
    loading,
} = useServerDataTable({
    baseRoute: route("achievements.index"),
    defaultSort: { field: "date_awarded", order: "desc" },
    defaultPerPage: 15,
});

const selectedItems = ref<Achievement[]>([]);
const itemToDelete = ref<Achievement | null>(null);
const deleteDialogOpen = ref(false);
const bulkDeleteDialogOpen = ref(false);
const selectedItemsForBulkDelete = ref<Achievement[]>([]);
const deleteForm = useForm({});

const columns = computed(() => [
    createColumn("title", "ርዕስ", { sortable: true, searchable: true }),
    createColumn("description", "ዝርዝር", {
        sortable: false,
        searchable: true,
    }),
    createColumn("employee", "ሰራተኛ", {
        sortable: false,
        searchable: false,
        render: (employee: Employee | undefined) =>
            employee ? `${employee.first_name} ${employee.last_name}` : "",
    }),
    createColumn("achievement_year", "ዓ.ም", {
        sortable: true,
        searchable: false,
    }),
    createColumn("formatted_date", "የተሰጠ ቀን", {
        sortable: true,
        searchable: false,
    }),
    createColumn("time_since_awarded", "ወቅታዊ ማስታወሻ", {
        sortable: false,
        searchable: false,
    }),
]);

const actions = computed(() => [
    {
        label: "Edit",
        icon: Edit,
        variant: "outline" as const,
        tooltip: "ያስተካክሉ",
        onClick: (item: Achievement) =>
            router.visit(route("achievements.edit", item.id)),
        class: "text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300",
    },
    {
        label: "Delete",
        icon: Trash2,
        variant: "destructive" as const,
        tooltip: "ይሰርዙ",
        onClick: (item: Achievement) => deleteItem(item.id),
        class: "text-red-600 hover:text-red-700",
    },
]);

const bulkActions = computed(() => [
    {
        label: "የተመረጡን ይሰርዙ",
        action: "delete",
        icon: Trash2,
        variant: "destructive" as const,
    },
]);

function deleteItem(id: number) {
    const item = props.achievements.data.find((i) => i.id === id);
    if (item) {
        itemToDelete.value = item;
        deleteDialogOpen.value = true;
    }
}

const handleRefresh = () => {
    selectedItems.value = [];
    refresh();
};

const handleClearFilters = () => {
    clearFilters();
    selectedItems.value = [];
};

function confirmDelete() {
    if (!itemToDelete.value) return;
    deleteForm.delete(route("achievements.destroy", itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
            refresh();
        },
    });
}

function confirmBulkDelete() {
    if (selectedItemsForBulkDelete.value.length === 0) return;
    router.post(
        route("achievements.bulk-destroy"),
        { ids: selectedItemsForBulkDelete.value.map((i) => i.id) },
        {
            preserveScroll: true,
            onSuccess: () => {
                bulkDeleteDialogOpen.value = false;
                selectedItemsForBulkDelete.value = [];
                refresh();
            },
        }
    );
}

const handleBulkAction = (data: {
    action: string;
    selectedRows: Achievement[];
}) => {
    selectedItemsForBulkDelete.value = data.selectedRows;
    if (data.action === "delete") {
        bulkDeleteDialogOpen.value = true;
    }
};
</script>

<template>
    <Head title="Achievements Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header (Responsive) -->
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold text-gray-900 dark:text-gray-100"
                    >
                        ስኬቶች
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        የድርጅቱ ሰራተኞችን ስኬቶችን እና ዝርዝሮቻቸውን ይቀይሩ።
                    </p>
                </div>
                <div class="flex items-center space-x-0 sm:space-x-3">
                    <Button
                        @click="router.visit(route('achievements.create'))"
                        class="flex w-full cursor-pointer items-center justify-center space-x-2 sm:w-auto"
                    >
                        <Plus class="h-4 w-4" />
                        <span>ስኬት ይምዝግቡ</span>
                    </Button>
                </div>
            </div>

            <!-- Table -->
            <div>
                <ServerDataTable
                    :data="props.achievements.data"
                    :columns="columns"
                    :actions="actions"
                    :bulk-actions="bulkActions"
                    :total-records="props.achievements.meta.count"
                    :current-page="props.achievements.meta.current_page"
                    :loading="loading"
                    :default-rows-per-page="props.achievements.meta.per_page"
                    searchable
                    sortable
                    paginator
                    filterable
                    exportable
                    selection-mode="multiple"
                    @search="handleSearch"
                    @sort="handleSort"
                    @page-change="handlePageChange"
                    @filter="handleFilter"
                    @clear-filters="handleClearFilters"
                    @refresh="handleRefresh"
                    @bulk-action="handleBulkAction"
                />
            </div>

            <!-- Dialogs -->
            <div>
                <!-- Single Delete Dialog -->
                <Dialog v-model:open="deleteDialogOpen">
                    <DialogContent class="sm:max-w-md">
                        <DialogHeader>
                            <DialogTitle class="flex items-center space-x-2">
                                <Trash2 class="h-5 w-5 text-red-500" />
                                <span>ስኬት ይሰርዙ</span>
                            </DialogTitle>
                            <DialogDescription>
                                ይህንን ስኬት መሰረዝ እንደሚፈልጉ እርግጠኛ ነዎት?
                            </DialogDescription>
                        </DialogHeader>
                        <div v-if="itemToDelete" class="space-y-4">
                            <div
                                class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20"
                            >
                                <div class="flex items-start space-x-2">
                                    <Trash2
                                        class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400"
                                    />
                                    <div
                                        class="text-sm text-red-700 dark:text-red-300"
                                    >
                                        <strong>{{ itemToDelete.title }}</strong
                                        ><br />
                                        <span class="text-xs"
                                            >ሰራተኛ:
                                            {{
                                                itemToDelete.employee
                                                    ? itemToDelete.employee
                                                          .first_name +
                                                      " " +
                                                      itemToDelete.employee
                                                          .last_name
                                                    : ""
                                            }}</span
                                        ><br />
                                        <span class="text-xs"
                                            >ዓ.ም:
                                            {{
                                                itemToDelete.formatted_date
                                            }}</span
                                        ><br />
                                        <span class="text-xs"
                                            >መግለጫ:
                                            {{ itemToDelete.description }}</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <DialogFooter class="space-x-2">
                            <Button
                                variant="outline"
                                @click="deleteDialogOpen = false"
                                class="cursor-pointer"
                                >አይ</Button
                            >
                            <Button
                                variant="destructive"
                                @click="confirmDelete"
                                :loading="deleteForm.processing"
                                class="cursor-pointer"
                            >
                                <Trash2 class="mr-2 h-4 w-4" />
                                ስኬቱን ይሰርዙ
                            </Button>
                        </DialogFooter>
                    </DialogContent>
                </Dialog>

                <!-- Bulk Delete Dialog -->
                <Dialog v-model:open="bulkDeleteDialogOpen">
                    <DialogContent class="sm:max-w-lg">
                        <DialogHeader>
                            <DialogTitle class="flex items-center space-x-2">
                                <Trash2 class="h-5 w-5 text-red-500" />
                                <span>የተመረጡትን ስኬቶች ይሰርዙ</span>
                            </DialogTitle>
                            <DialogDescription>
                                የተመረጡትን
                                {{ selectedItemsForBulkDelete.length }} ሲኬቶች
                                መሰረዝ ይፈልጋሉ?
                            </DialogDescription>
                        </DialogHeader>
                        <div class="space-y-4">
                            <div
                                class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20"
                            >
                                <div class="flex items-start space-x-2">
                                    <Trash2
                                        class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400"
                                    />
                                    <div
                                        class="text-sm text-red-700 dark:text-red-300"
                                    >
                                        <strong
                                            >{{
                                                selectedItemsForBulkDelete.length
                                            }}
                                            ስኬቶች</strong
                                        >
                                        በቋሚነት ይሰረዛሉ.
                                    </div>
                                </div>
                            </div>
                            <div
                                class="max-h-32 overflow-y-auto text-sm text-gray-600 dark:text-gray-400"
                            >
                                <strong>የሚሰረዙ ስኬቶች:</strong>
                                <ul class="mt-1 space-y-1">
                                    <li
                                        v-for="item in selectedItemsForBulkDelete"
                                        :key="item.id"
                                    >
                                        • {{ item.title }} (ሰራተኛ:
                                        {{
                                            item.employee
                                                ? item.employee.first_name +
                                                  " " +
                                                  item.employee.last_name
                                                : ""
                                        }}, Date: {{ item.formatted_date }})
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <DialogFooter class="space-x-2">
                            <Button
                                variant="outline"
                                @click="bulkDeleteDialogOpen = false"
                                class="cursor-pointer"
                                >አይ</Button
                            >
                            <Button
                                variant="destructive"
                                @click="confirmBulkDelete"
                                :loading="deleteForm.processing"
                                class="cursor-pointer"
                            >
                                <Trash2 class="mr-2 h-4 w-4" />
                                ሁሉም ይሰረዙ ({{
                                    selectedItemsForBulkDelete.length
                                }})
                            </Button>
                        </DialogFooter>
                    </DialogContent>
                </Dialog>
            </div>
        </div>
    </AppLayout>
</template>
