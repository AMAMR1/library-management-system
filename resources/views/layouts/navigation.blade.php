
<aside
    id="app-sidebar"
    class="app-sidebar"
    :class="{ 'sidebar-open': sidebarOpen }"
>
    <!-- Brand -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <span style="width:38px;height:38px;background:#2563eb;border-radius:10px;display:grid;place-items:center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
            </svg>
        </span>

        <span>Library<span style="color:#60a5fa;">Pro</span></span>
    </a>

    <!-- Navigation -->
    <nav style="padding-top:20px;">

        <div style="padding:0 24px 10px;font-size:10px;font-weight:700;letter-spacing:1.2px;color:#64748b;">
            MAIN MENU
        </div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>▦</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('books.index') }}"
           class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
            <span>▤</span>
            <span>Books</span>
        </a>

        <a href="{{ route('members.index') }}"
           class="sidebar-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
            <span>♙</span>
            <span>Members</span>
        </a>

        <a href="{{ route('borrowings.history') }}"
           class="sidebar-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
            <span>◷</span>
            <span>Borrowing History</span>
        </a>

    </nav>

    <!-- Bottom section -->
    <div style="margin-top:auto;padding:20px 12px 16px;">

        <div style="height:1px;background:rgb(255 255 255 / 10%);margin-bottom:18px;"></div>

        <div style="padding:0 12px 10px;font-size:10px;font-weight:700;letter-spacing:1.2px;color:#64748b;">
            ACCOUNT
        </div>

        <a href="{{ route('profile.edit') }}" class="sidebar-link">
            <span>⚙</span>
            <span>Settings / Profile</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="sidebar-link"
                    style="width:calc(100% - 24px);border:0;background:transparent;text-align:left;">
                <span>↪</span>
                <span>Sign out</span>
            </button>
        </form>

    </div>
</aside>

<!-- Mobile sidebar overlay -->
<div
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="sidebar-overlay"
    x-cloak
></div>

<style>
    .app-shell {
        display: flex;
    }

    .app-sidebar {
        width: 260px;
        min-width: 260px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        z-index: 40;
    }

    .app-main {
        flex: 1;
        min-width: 0;
    }

    .sidebar-overlay {
        display: none;
    }

    @media (max-width: 768px) {
        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100dvh;
            transform: translateX(-100%);
            transition: transform 220ms ease;
        }

        .app-sidebar.sidebar-open {
            transform: translateX(0);
        }

        .sidebar-overlay {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 30;
            background: rgb(15 23 42 / 55%);
        }
    }
</style>
