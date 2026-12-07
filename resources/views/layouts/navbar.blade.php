<aside class="w-full bg-sidebar shadow-xl hidden sm:block">
    <nav class="flex items-center text-white text-base font-semibold">
            <a href="#" class="text-white text-3xl font-semibold uppercase hover:text-gray-300 px-4 py-6 pl-6">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Superadmin
            </a>
            <div class="flex text-white text-base font-semibold">
                <a href="dashboard" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-6 pl-6 rounded nav-item {{ Request::is('dashboard') ? 'active-nav-link opacity-100' : '' }}">
                    <!-- <i class="fas fa-tachometer-alt mr-3"></i> -->
                    Dashboard
                </a>
                <a href="welcome" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-6 pl-6 rounded nav-item {{ Request::is('welcome') ? 'active-nav-link opacity-100' : '' }}">
                    <!-- <i class="fas fa-sticky-note mr-3"></i> -->
                    Welcome
                </a>
                <a href="map" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-6 pl-6 rounded nav-item {{ Request::is('map') ? 'active' : '' }}">
                    <!-- <i class="fas fa-table mr-3"></i> -->
                    Map
                </a>
                <a href="component" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-6 pl-6 rounded nav-item {{ Request::is('component') ? 'active-nav-link opacity-100' : '' }}">
                    <!-- <i class="fas fa-align-left mr-3"></i> -->
                    Component Check
                </a>
                <a href="tabbed" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-6 pl-6 rounded nav-item {{ Request::is('tabbed') ? 'active-nav-link opacity-100' : '' }}">
                    <!-- <i class="fas fa-tablet-alt mr-3"></i> -->
                    Tabbed Content
                </a>
                <a href="calendar" class="flex items-center text-white opacity-75 hover:opacity-100 px-4 py-6 pl-6 rounded nav-item {{ Request::is('calendar') ? 'active-nav-link opacity-100' : '' }}">
                    <!-- <i class="fas fa-calendar mr-3"></i> -->
                    Calendar
                </a>
            </div>
        </nav>
    </aside>