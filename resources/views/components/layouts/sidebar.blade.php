<button x-cloak x-show="sidebarOpen" class="sidebar-backdrop" type="button" aria-label="Tutup navigasi" @click="sidebarOpen = false"></button>
<aside id="main-sidebar" class="sidebar" :data-open="sidebarOpen" aria-label="Navigasi utama">
    <a class="sidebar-brand brand-lockup" href="{{ route('profile.edit') }}"><span class="brand-mark-pill"><img class="brand-mark" src="{{ asset('logo.svg') }}" alt=""></span><span>Kreatipisan</span></a>
    <p class="sidebar-label">Menu</p>
    @can('view dashboard')
        <a class="sidebar-link" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <i data-lucide="layout-dashboard" aria-hidden="true"></i><span>Dashboard</span>
        </a>
    @endcan
    <a class="sidebar-link" href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>
        <i data-lucide="users" aria-hidden="true"></i><span>Profil</span>
    </a>
    @can('view managed services')
        <a class="sidebar-link" href="{{ route('manage.services.index') }}" @if(request()->routeIs('manage.services.*')) aria-current="page" @endif>
            <i data-lucide="briefcase-business" aria-hidden="true"></i><span>Layanan</span>
        </a>
    @endcan
    @can('view clients')
        <a class="sidebar-link" href="{{ route('manage.clients.index') }}" @if(request()->routeIs('manage.clients.*')) aria-current="page" @endif>
            <i data-lucide="contact-round" aria-hidden="true"></i><span>Klien</span>
        </a>
    @endcan
    @can('view crew')
        <a class="sidebar-link" href="{{ route('manage.crew.index') }}" @if(request()->routeIs('manage.crew.*')) aria-current="page" @endif>
            <i data-lucide="users-round" aria-hidden="true"></i><span>Kru</span>
        </a>
    @endcan
    @can('view bookings')
        <a class="sidebar-link" href="{{ route('manage.bookings.index') }}" @if(request()->routeIs('manage.bookings.*')) aria-current="page" @endif>
            <i data-lucide="inbox" aria-hidden="true"></i><span>Pemesanan masuk</span>
        </a>
    @endcan
    @can('view events')
        <a class="sidebar-link" href="{{ route('manage.events.index') }}" @if(request()->routeIs('manage.events.*')) aria-current="page" @endif>
            <i data-lucide="calendar-days" aria-hidden="true"></i><span>Acara</span>
        </a>
    @endcan
    @can('view tasks')
        <a class="sidebar-link" href="{{ route('manage.tasks.index') }}" @if(request()->routeIs('manage.tasks.*')) aria-current="page" @endif>
            <i data-lucide="list-checks" aria-hidden="true"></i><span>Tugas kru</span>
        </a>
    @endcan
    @can('view payments')
        <a class="sidebar-link" href="{{ route('manage.payments.index') }}" @if(request()->routeIs('manage.payments.*')) aria-current="page" @endif>
            <i data-lucide="wallet" aria-hidden="true"></i><span>Pembayaran</span>
        </a>
    @endcan
    @can('view reports')
        <a class="sidebar-link" href="{{ route('manage.reports.index') }}" @if(request()->routeIs('manage.reports.*')) aria-current="page" @endif>
            <i data-lucide="chart-no-axes-combined" aria-hidden="true"></i><span>Laporan</span>
        </a>
    @endcan
    @canany(['view schedules', 'view own schedules', 'view assigned schedules'])
        <a class="sidebar-link" href="{{ route('calendar.index') }}" @if(request()->routeIs('calendar.*')) aria-current="page" @endif>
            <i data-lucide="calendar-range" aria-hidden="true"></i><span>Kalender</span>
        </a>
    @endcanany
    @role('crew')
        @can('view own tasks')
            <a class="sidebar-link" href="{{ route('crew.tasks.index') }}" @if(request()->routeIs('crew.tasks.*')) aria-current="page" @endif>
                <i data-lucide="list-checks" aria-hidden="true"></i><span>Tugas saya</span>
            </a>
        @endcan
        <a class="sidebar-link" href="{{ route('crew.schedule.index') }}" @if(request()->routeIs('crew.schedule.*')) aria-current="page" @endif>
            <i data-lucide="clipboard-list" aria-hidden="true"></i><span>Penugasan saya</span>
        </a>
    @endrole
    @role('client')
        <a class="sidebar-link" href="{{ route('bookings.index') }}" @if(request()->routeIs('bookings.*')) aria-current="page" @endif>
            <i data-lucide="calendar-check" aria-hidden="true"></i><span>Pesanan saya</span>
        </a>
        <a class="sidebar-link" href="{{ route('bookings.create') }}"><i data-lucide="calendar-plus" aria-hidden="true"></i><span>Buat pemesanan</span></a>
    @endcan
    <div class="sidebar-bottom">
        <p class="sidebar-label">{{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-link sidebar-action" type="submit"><i data-lucide="log-out" aria-hidden="true"></i><span>Keluar</span></button>
        </form>
    </div>
</aside>
