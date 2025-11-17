<script setup lang="ts">
import { Link } from "@inertiajs/vue3";

const handleAnchorClick = (href: string, event: Event) => {
    if (href.startsWith("#")) {
        event.preventDefault();
        if (window.location.pathname === "/") {
            const id = href.substring(1);
            const el = document.getElementById(id);
            if (el) el.scrollIntoView({ behavior: "smooth" });
        } else {
            window.location.href = `/${href}`;
        }
    }
};
</script>
<template>
    <footer class="relative bg-slate-900 text-white overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <svg
                class="w-full h-full"
                viewBox="0 0 400 400"
                xmlns="http://www.w3.org/2000/svg"
            >
                <defs>
                    <pattern
                        id="footer-pattern"
                        x="0"
                        y="0"
                        width="32"
                        height="32"
                        patternUnits="userSpaceOnUse"
                    >
                        <circle cx="16" cy="16" r="1" fill="#3b82f6" />
                        <path
                            d="M0 16h32M16 0v32"
                            stroke="#3b82f6"
                            stroke-width="0.3"
                            opacity="0.3"
                        />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#footer-pattern)" />
            </svg>
        </div>

        <!-- Gradient Overlay -->
        <div
            class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 opacity-90"
        ></div>

        <div
            class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-6 sm:pb-8"
        >
            <!-- Main Footer Content -->
            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 lg:gap-12 mb-8 sm:mb-12"
            >
                <!-- Brand Section -->
                <div class="sm:col-span-2 lg:col-span-2">
                    <div class="flex flex-row items-center gap-4 mb-4 sm:mb-6">
                        <div
                            class="bg-gradient-to-r from-blue-500 to-cyan-500 p-1 shadow-lg flex-shrink-0"
                        >
                            <img
                                src="/images/img.jpg"
                                alt="KMS Logo"
                                class="h-8 w-8 sm:h-10 sm:w-10 object-cover"
                            />
                        </div>
                        <div class="text-left">
                            <h3
                                class="text-lg sm:text-xl lg:text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent leading-tight"
                            >
                                አራዳ ክ/ከተማ አስተዳደር
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-400">
                                እውቀት አስተዳደር ስርዓት
                            </p>
                        </div>
                    </div>

                    <p
                        class="text-gray-300 leading-relaxed mb-6 sm:mb-8 max-w-md text-sm sm:text-base text-left"
                    >
                        ድርጅቶችን በአዳዲስ የእውቀት አስተዳደር መፍትሄዎች አማካኝነት ማጐልበት። እውቀትን
                        ማዕከላዊ ማድረግ፣ ትብብርን ማጐልበት እና በቡድኖችዎ ውስጥ ፈጠራን ማፋጠን።
                    </p>

                    <!-- Social Media Links -->
                    <div class="flex flex-row items-center gap-3 sm:gap-4">
                        <span
                            class="flex items-center text-xs sm:text-sm text-gray-400 font-medium"
                        >
                            ይከተሉን:
                        </span>
                        <div class="flex gap-2 sm:gap-3">
                            <a
                                href="#"
                                class="group relative bg-white/5 hover:bg-blue-500 p-2 sm:p-3 rounded-lg sm:rounded-xl transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                title="ሊንኪድን"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 group-hover:text-white transition-colors"
                                    fill="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-10h3v10zm-1.5-11.25c-.966 0-1.75-.784-1.75-1.75s.784-1.75 1.75-1.75 1.75.784 1.75 1.75-.784 1.75-1.75 1.75zm13.5 11.25h-3v-5.5c0-1.104-.896-2-2-2s-2 .896-2 2v5.5h-3v-10h3v1.354c.684-.632 1.582-1.354 2.646-1.354 2.206 0 4 1.794 4 4v6z"
                                    />
                                </svg>
                            </a>
                            <a
                                href="#"
                                class="group relative bg-white/5 hover:bg-blue-700 p-2 sm:p-3 rounded-lg sm:rounded-xl transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                title="ፌስቡክ"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 group-hover:text-white transition-colors"
                                    fill="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M22.675 0h-21.35C.595 0 0 .592 0 1.326v21.348C0 23.408.595 24 1.326 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.797.143v3.24l-1.918.001c-1.504 0-1.797.715-1.797 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.324-.592 1.324-1.326V1.326C24 .592 23.405 0 22.675 0"
                                    />
                                </svg>
                            </a>
                            <a
                                href="#"
                                class="group relative bg-white/5 hover:bg-blue-400 p-2 sm:p-3 rounded-lg sm:rounded-xl transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                title="ትዊተር"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 group-hover:text-white transition-colors"
                                    fill="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M24 4.557a9.93 9.93 0 01-2.828.775 4.932 4.932 0 002.165-2.724c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482c-4.086-.205-7.713-2.164-10.141-5.144-.423.724-.666 1.562-.666 2.475 0 1.708.87 3.216 2.188 4.099a4.904 4.904 0 01-2.229-.616c-.054 2.281 1.581 4.415 3.949 4.89a4.936 4.936 0 01-2.224.084c.627 1.956 2.444 3.377 4.6 3.417A9.867 9.867 0 010 21.543a13.94 13.94 0 007.548 2.212c9.058 0 14.009-7.513 14.009-14.009 0-.213-.005-.425-.014-.636A10.025 10.025 0 0024 4.557z"
                                    />
                                </svg>
                            </a>
                            <a
                                href="#"
                                class="group relative bg-white/5 hover:bg-pink-500 p-2 sm:p-3 rounded-lg sm:rounded-xl transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                title="ኢንስታግራም"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 group-hover:text-white transition-colors"
                                    fill="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                    />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Navigation -->
                <div class="text-left">
                    <h4
                        class="text-base sm:text-lg font-bold text-white mb-4 sm:mb-6 flex items-center gap-2"
                    >
                        <svg
                            class="w-4 h-4 sm:w-5 sm:h-5 text-blue-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
                            ></path>
                        </svg>
                        ፈጣን አገናኞች
                    </h4>
                    <ul class="space-y-2 sm:space-y-3">
                        <li>
                            <Link
                                href="/"
                                class="group flex items-center justify-start gap-2 text-gray-300 hover:text-blue-400 transition-all duration-200 hover:translate-x-1 text-sm sm:text-base"
                            >
                                <svg
                                    class="w-3 h-3 sm:w-4 sm:h-4 text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    ></path>
                                </svg>
                                መነሻ
                            </Link>
                        </li>
                        <li>
                            <a
                                href="#about"
                                class="group flex items-center justify-start gap-2 text-gray-300 hover:text-blue-400 transition-all duration-200 hover:translate-x-1 cursor-pointer text-sm sm:text-base"
                                @click="handleAnchorClick('#about', $event)"
                            >
                                <svg
                                    class="w-3 h-3 sm:w-4 sm:h-4 text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    ></path>
                                </svg>
                                ስለ እኛ
                            </a>
                        </li>
                        <li>
                            <a
                                href="#gallery"
                                class="group flex items-center justify-start gap-2 text-gray-300 hover:text-blue-400 transition-all duration-200 hover:translate-x-1 cursor-pointer text-sm sm:text-base"
                                @click="handleAnchorClick('#gallery', $event)"
                            >
                                <svg
                                    class="w-3 h-3 sm:w-4 sm:h-4 text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    ></path>
                                </svg>
                                ማዕከለ ስዕላት
                            </a>
                        </li>
                        <li>
                            <Link
                                href="/frontpage"
                                class="group flex items-center justify-start gap-2 text-gray-300 hover:text-blue-400 transition-all duration-200 hover:translate-x-1 text-sm sm:text-base"
                            >
                                <svg
                                    class="w-3 h-3 sm:w-4 sm:h-4 text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    ></path>
                                </svg>
                                እውቀት አስተዳደር
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Contact Information -->
                <div class="text-left">
                    <h4
                        class="text-base sm:text-lg font-bold text-white mb-4 sm:mb-6 flex items-center gap-2"
                    >
                        <svg
                            class="w-4 h-4 sm:w-5 sm:h-5 text-blue-400"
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
                        የመገናኛ መረጃዎች
                    </h4>
                    <div class="space-y-3 sm:space-y-4">
                        <div
                            class="flex items-center justify-start gap-3 group"
                        >
                            <div
                                class="bg-blue-500/20 p-2 rounded-lg group-hover:bg-blue-500/30 transition-colors flex-shrink-0"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-blue-400"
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
                            <div class="min-w-0 text-center sm:text-left">
                                <p class="text-gray-400 text-xs sm:text-sm">
                                    ኢሜይል
                                </p>
                                <a
                                    href="mailto:info@lemikura.com"
                                    class="text-gray-300 hover:text-blue-400 transition-colors font-medium text-sm sm:text-base break-all"
                                >
                                    info@lemikura.com
                                </a>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-start gap-3 group"
                        >
                            <div
                                class="bg-green-500/20 p-2 rounded-lg group-hover:bg-green-500/30 transition-colors flex-shrink-0"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-green-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                    ></path>
                                </svg>
                            </div>
                            <div class="min-w-0 text-center sm:text-left">
                                <p class="text-gray-400 text-xs sm:text-sm">
                                    ስልክ
                                </p>
                                <a
                                    href="tel:+251900000000"
                                    class="text-gray-300 hover:text-green-400 transition-colors font-medium text-sm sm:text-base"
                                >
                                    +251-900-000-000
                                </a>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-start gap-3 group"
                        >
                            <div
                                class="bg-red-500/20 p-2 rounded-lg group-hover:bg-red-500/30 transition-colors flex-shrink-0"
                            >
                                <svg
                                    class="w-4 h-4 sm:w-5 sm:h-5 text-red-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                    ></path>
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                    ></path>
                                </svg>
                            </div>
                            <div class="min-w-0 text-center sm:text-left">
                                <p class="text-gray-400 text-xs sm:text-sm">
                                    መገኛ
                                </p>
                                <a
                                    href="https://www.google.com/maps/place/Addis+Ababa,+Ethiopia"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-gray-300 font-medium text-sm sm:text-base hover:text-blue-500 transition-colors"
                                >
                                    አዲስ አበባ, ኢትዮጵያ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-700 pt-6 sm:pt-8">
                <div
                    class="flex flex-col lg:flex-row items-start justify-between gap-4 sm:gap-6"
                >
                    <!-- Copyright -->
                    <div class="text-left">
                        <p class="text-gray-400 text-xs sm:text-sm font-bold">
                            &copy; {{ new Date().getFullYear() }} አራዳ እውቀት
                            አስተዳደር ስርዓት. All rights reserved.
                        </p>
                    </div>

                    <!-- Powered By -->
                    <div class="text-left lg:text-right">
                        <p class="text-white text-xs mb-1 sm:mb-2">
                            Design and Developed by
                            <a
                                href="https://degantechnologies.com"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-semibold text-blue-300 hover:text-cyan-200 transition-colors"
                            >
                                Degan Technologies
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>
