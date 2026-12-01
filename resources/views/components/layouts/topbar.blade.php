@props(['title'])

<header class="topbar">
    <button class="mobile-menu button button-secondary icon-circle" type="button" aria-label="Buka navigasi" aria-controls="main-sidebar" :aria-expanded="sidebarOpen" @click="sidebarOpen = !sidebarOpen">
        <i data-lucide="menu" aria-hidden="true"></i>
    </button>
    <p class="topbar-context">{{ $title }}</p>
    <span class="topbar-user">{{ auth()->user()->name }}</span>
</header>
