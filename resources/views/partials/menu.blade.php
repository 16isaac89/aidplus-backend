@php($user = auth()->user())
<aside class="aidplus-sidebar collapse d-lg-flex" id="aidplusSidebar">
    <div class="aidplus-sidebar-inner">
        <a href="{{ route('home') }}" class="aidplus-brand text-decoration-none">
            <span class="aidplus-brand-mark">A+</span>
            <div>
                <div class="aidplus-brand-title">Aidplus</div>
                <div class="aidplus-brand-subtitle">Healthcare Claims OS</div>
            </div>
        </a>

        @if($user && $user->canAccessAdminPortal())
            <div class="aidplus-search-shell" data-global-search-url="{{ route('admin.globalSearch') }}">
                <select class="searchable-field form-control" aria-label="Global search"></select>
            </div>
        @endif

        <nav class="aidplus-nav">
            @if($user && $user->canAccessAdminPortal())
                <div class="aidplus-nav-section">Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.home') ? 'active' : '' }}"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
                <a href="{{ route('admin.users.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i><span>Users</span></a>
                <a href="{{ route('admin.roles.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"><i class="fas fa-user-shield"></i><span>Roles</span></a>
                <a href="{{ route('admin.service-providers.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.service-providers.*') ? 'active' : '' }}"><i class="fas fa-hospital"></i><span>Service Providers</span></a>
                <a href="{{ route('admin.brokers.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.brokers.*') ? 'active' : '' }}"><i class="fas fa-briefcase-medical"></i><span>Brokers</span></a>
                <a href="{{ route('admin.clients.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}"><i class="fas fa-id-card"></i><span>Clients</span></a>
                <a href="{{ route('admin.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.claims.*') ? 'active' : '' }}"><i class="fas fa-file-waveform"></i><span>Claims</span></a>
                <a href="{{ route('admin.goods.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.goods.*') ? 'active' : '' }}"><i class="fas fa-boxes-stacked"></i><span>Goods</span></a>
                <a href="{{ route('admin.orders.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fas fa-cart-flatbed"></i><span>Provider Orders</span></a>
                <a href="{{ route('admin.wallets.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i><span>Provider Wallets</span></a>
                <a href="{{ route('admin.reports.index') }}" class="aidplus-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i><span>Reports</span></a>
            @endif

            @if($user && $user->isServiceProviderUser())
                <div class="aidplus-nav-section">Service Provider</div>
                <a href="{{ route('service-provider.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
                <a href="{{ route('service-provider.profile.show') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.profile.*') ? 'active' : '' }}"><i class="fas fa-building-user"></i><span>Profile</span></a>
                <a href="{{ route('service-provider.users.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.users.*') ? 'active' : '' }}"><i class="fas fa-user-nurse"></i><span>Users</span></a>
                <a href="{{ route('service-provider.goods.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.goods.*') ? 'active' : '' }}"><i class="fas fa-box-open"></i><span>Goods</span></a>
                <a href="{{ route('service-provider.orders.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.orders.*') ? 'active' : '' }}"><i class="fas fa-cart-shopping"></i><span>Orders</span></a>
                <a href="{{ route('service-provider.wallet.show') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.wallet.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i><span>Wallet</span></a>
                <a href="{{ route('service-provider.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.claims.*') ? 'active' : '' }}"><i class="fas fa-file-medical"></i><span>Claims</span></a>
                <a href="{{ route('service-provider.reports.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-column"></i><span>Reports</span></a>
            @endif

            @if($user && $user->isBrokerUser())
                <div class="aidplus-nav-section">Broker</div>
                <a href="{{ route('broker.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('broker.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
                <a href="{{ route('broker.profile.show') }}" class="aidplus-nav-link {{ request()->routeIs('broker.profile.*') ? 'active' : '' }}"><i class="fas fa-address-card"></i><span>Profile</span></a>
                <a href="{{ route('broker.users.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.users.*') ? 'active' : '' }}"><i class="fas fa-users-cog"></i><span>Users</span></a>
                <a href="{{ route('broker.clients.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.clients.*') ? 'active' : '' }}"><i class="fas fa-people-group"></i><span>Clients</span></a>
                <a href="{{ route('broker.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.claims.*') ? 'active' : '' }}"><i class="fas fa-file-shield"></i><span>Claims</span></a>
                <a href="{{ route('broker.reports.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-column"></i><span>Reports</span></a>
            @endif

            @if($user && $user->isClientUser())
                <div class="aidplus-nav-section">Client</div>
                <a href="{{ route('client.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
                <a href="{{ route('client.profile.show') }}" class="aidplus-nav-link {{ request()->routeIs('client.profile.*') ? 'active' : '' }}"><i class="fas fa-user-circle"></i><span>Profile</span></a>
                <a href="{{ route('client.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('client.claims.*') ? 'active' : '' }}"><i class="fas fa-file-medical"></i><span>Claims</span></a>
                <a href="{{ route('client.service-history.index') }}" class="aidplus-nav-link {{ request()->routeIs('client.service-history.*') ? 'active' : '' }}"><i class="fas fa-notes-medical"></i><span>Service History</span></a>
            @endif
        </nav>

        <div class="mt-auto pt-3">
            <a href="{{ route('profile.password.edit') }}" class="aidplus-nav-link {{ request()->routeIs('profile.password.*') ? 'active' : '' }}"><i class="fas fa-key"></i><span>Password</span></a>
            <a href="#" class="aidplus-nav-link" onclick="event.preventDefault(); document.getElementById('logoutform').submit();"><i class="fas fa-right-from-bracket"></i><span>Logout</span></a>
        </div>
    </div>
</aside>
