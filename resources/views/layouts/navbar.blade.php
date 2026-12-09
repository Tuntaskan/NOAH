<aside class="w-full bg-sidebar shadow-xl sticky top-0 z-50 hidden sm:block">
    <nav class="flex items-center gap-1 text-white text-base font-semibold">
        <div class="flex flex-1 items-center">
            <a href="#" class="text-white text-2xl font-semibold uppercase hover:text-gray-300 px-4 py-6 pl-6">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Superadmin
            </a>
        </div>
        <div class="flex item-center justify-center gap-1 text-white text-base font-semibold">
            <a href="dashboard" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-2 rounded-lg nav-item {{ Request::is('dashboard') ? 'active-nav-link opacity-100' : '' }}">
                <!-- <i class="fas fa-tachometer-alt mr-3"></i> -->
                Dashboard
            </a>
            <a href="welcome" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-2 rounded-lg nav-item {{ Request::is('welcome') ? 'active-nav-link opacity-100' : '' }}">
                <!-- <i class="fas fa-sticky-note mr-3"></i> -->
                Welcome
            </a>
            <a href="map" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-2 rounded-lg nav-item {{ Request::is('map') ? 'active-nav-link opacity-100' : '' }}">
                <!-- <i class="fas fa-table mr-3"></i> -->
                Map
            </a>
            <a href="component" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-2 rounded-lg nav-item {{ Request::is('component') ? 'active-nav-link opacity-100' : '' }}">
                <!-- <i class="fas fa-align-left mr-3"></i> -->
                Component Check
            </a>
            <a href="data" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-2 rounded-lg nav-item {{ Request::is('data') ? 'active-nav-link opacity-100' : '' }}">
                <!-- <i class="fas fa-tablet-alt mr-3"></i> -->
                Data
            </a>
            <a href="calendar" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-2 rounded-lg nav-item {{ Request::is('calendar') ? 'active-nav-link opacity-100' : '' }}">
                <!-- <i class="fas fa-calendar mr-3"></i> -->
                Calendar
            </a>
        </div>
        <div class="flex flex-1 item-center justify-end ">
            <a class="flex items-center">
                <button type="button" aria-label="Ganti tema gelap / terang" onclick="var d=document.documentElement; d.classList.toggle('dark'); localStorage.setItem('noah-theme', d.classList.contains('dark') ? 'dark' : 'light');" class="flex items-center justify-center w-10 h-10 rounded-lg text-white hover:bg-white/10 focus:outline-none">
                    <span class="dark:hidden text-lg"><i class="fas fa-moon"></i></span>
                    <span class="hidden dark:block text-lg"><i class="fas fa-sun"></i></span>
                </button>
            </a>    
            <a href="#" class="text-white flex items-center text-2xl font-semibold uppercase hover:text-gray-300 px-4 py-6 pl-6">
                Superadmin
            </a>
        </div>
    </nav>
</aside>