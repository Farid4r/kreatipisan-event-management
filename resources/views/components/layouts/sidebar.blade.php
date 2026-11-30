<button x-cloak x-show="sidebarOpen" class="sidebar-backdrop" type="button" aria-label="Tutup navigasi" @click="sidebarOpen = false"></button>
<aside id="main-sidebar" class="sidebar" :data-open="sidebarOpen" aria-label="Navigasi utama">
    <a class="sidebar-brand" href="{{ route('profile.edit') }}">Kreatipisan</a>
    <p class="sidebar-label">Akun</p>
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
    <div class="sidebar-bottom">
        <p class="sidebar-label">{{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-link sidebar-action" type="submit"><i data-lucide="log-out" aria-hidden="true"></i><span>Keluar</span></button>
        </form>
    </div>
</aside>
