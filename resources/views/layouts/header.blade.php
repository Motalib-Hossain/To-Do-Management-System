<!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
<!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
<div class="relative w-1/5 min-h-screen flex flex-col gap-y-5 overflow-y-auto border-r border-gray-200 bg-white px-6">
    <a href="{{ route('dashboard') }}" class="relative flex pt-6 h-16 shrink-0 items-center">
        <!-- Project Name as Title -->
        <span class="text-2xl font-bold text-blue-700">To Do Management System</span>
    </a>
    <nav class="relative flex flex-1 flex-col">
        <ul class="space-y-4 mt-8">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-x-2 text-gray-700 hover:text-blue-600 font-semibold">
                    <!-- Home Icon -->
                    <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('taskList') }}" class="flex items-center gap-x-2 text-gray-700 hover:text-blue-600 font-semibold">
                    <!-- List Icon -->
                    <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                    Tasks
                </a>
            </li>
            <li>
                <button id="profileDropdownBtn" type="button"
                    class="cursor-pointer flex items-center gap-x-2 text-gray-700 hover:text-blue-600 font-semibold w-full focus:outline-none">
                    <!-- User Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A9.001 9.001 0 0112 15c2.21 0 4.21.805 5.879 2.146M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    To Do
                    <svg id="profileDropdownArrow" xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 ml-auto transition-transform" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="profileDropdownMenu" class="pl-8 mt-2 space-y-2 hidden">
                    <li>
                        <a href="#" class="block text-gray-600 hover:text-blue-600 font-normal">View</a>
                    </li>
                    <li>
                        <a href="#" class="block text-gray-600 hover:text-blue-600 font-normal">Edit</a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#" class="flex items-center gap-x-2 text-gray-700 hover:text-blue-600 font-semibold">
                    <!-- Cog Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Settings
                </a>
            </li>
        </ul>
        <!-- Keep profile section as it is -->
        <div class="mt-auto pt-8">
            <a href="#"
                class="flex items-center gap-x-4 py-3 text-sm font-semibold text-gray-900 hover:bg-gray-50">
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                    alt=""
                    class="size-8 rounded-full bg-gray-50 outline outline-1 -outline-offset-1 outline-black/5" />
                {{ Auth::user()->name }}
            </a>
        </div>
    </nav>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('profileDropdownBtn');
        const menu = document.getElementById('profileDropdownMenu');
        const arrow = document.getElementById('profileDropdownArrow');
        btn.addEventListener('click', function() {
            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        });
    });
</script>
