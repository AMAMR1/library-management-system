<aside id="app-sidebar" class="app-sidebar" :class="{ 'is-open': sidebarOpen }">
    <div class="sidebar-brand-row">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>
            </span>
            <span>Library<span class="brand-accent">Pro</span></span>
        </a>

        <button type="button" class="icon-button sidebar-close" @click="closeSidebar()" aria-label="Close navigation">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M6 6l12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <nav class="sidebar-nav" aria-label="Primary">
        <p class="sidebar-label">Library</p>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           @click="closeSidebar()"
           @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('books.index') }}"
           class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
           @click="closeSidebar()"
           @if (request()->routeIs('books.*')) aria-current="page" @endif>
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
            </svg>
            <span>Books</span>
        </a>

        @can('viewAny', App\Models\Member::class)
        <a href="{{ route('members.index') }}"
           class="sidebar-link {{ request()->routeIs('members.*') ? 'active' : '' }}"
           @click="closeSidebar()"
           @if (request()->routeIs('members.*')) aria-current="page" @endif>
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="3"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a3 3 0 0 1 0 5.75"/>
            </svg>
            <span>Members</span>
        </a>
        @endcan

        <a href="{{ route('borrowings.history') }}"
           class="sidebar-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}"
           @click="closeSidebar()"
           @if (request()->routeIs('borrowings.*')) aria-current="page" @endif>
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v6l4 2"/>
            </svg>
            <span>Borrowing History</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <p class="sidebar-label">Account</p>

        <a href="{{ route('profile.edit') }}"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
           @click="closeSidebar()"
           @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="8" r="3.2"/>
                <path d="M5 19.2a7 7 0 0 1 14 0"/>
            </svg>
            <span>Profile</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M9 6H6.5A1.5 1.5 0 0 0 5 7.5v9A1.5 1.5 0 0 0 6.5 18H9"/>
                    <path d="M10 12h9"/>
                    <path d="m15 8 4 4-4 4"/>
                </svg>
                <span>Log out</span>
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-overlay" x-show="sidebarOpen" x-cloak x-transition.opacity @click="closeSidebar()"></div>
