@php
    $user = auth()->user();
    $claimsBucket = request('status_bucket');
    $claimsStatus = request('status');
    $adminUserManagementOpen = request()->routeIs('admin.users.*', 'admin.roles.*');
    $adminStakeHoldersOpen = request()->routeIs('admin.service-providers.*', 'admin.clients.*', 'admin.brokers.*', 'admin.zones.*', 'admin.areas.*');
    $adminGoodsManagementOpen = request()->routeIs('admin.goods.*', 'admin.orders.*');
    $adminClaimsManagementOpen = request()->routeIs('admin.claims.*') || filled($claimsBucket) || filled($claimsStatus);
    $adminPaymentsManagementOpen = request()->routeIs('admin.payments.*', 'admin.wallets.*');
    $adminReportsManagementOpen = request()->routeIs('admin.reports.*');
    $adminSettingsOpen = request()->routeIs('admin.insurance-categories.*', 'admin.insurance-services.*', 'admin.members.*', 'admin.permissions.*', 'admin.audit-logs.*');
    $allClaimsActive = request()->routeIs('admin.claims.index', 'admin.claims.show', 'admin.claims.edit') && ! filled($claimsBucket) && ! filled($claimsStatus);
    $newClaimsActive = request()->routeIs('admin.claims.create') || (request()->routeIs('admin.claims.index') && (
        $claimsBucket === 'new' || in_array($claimsStatus, ['draft', 'submitted'], true)
    ));
    $assessedClaimsActive = request()->routeIs('admin.claims.index') && (
        $claimsBucket === 'assessed' || in_array($claimsStatus, ['under_review', 'approved', 'partially_approved'], true)
    );
    $pendingPaymentClaimsActive = request()->routeIs('admin.claims.index') && (
        $claimsBucket === 'pending_payment' || in_array($claimsStatus, ['approved', 'partially_approved'], true)
    );
    $paidClaimsActive = request()->routeIs('admin.claims.index') && (
        $claimsBucket === 'paid' || $claimsStatus === 'paid'
    );
    $userName = trim($user->name ?? 'Guest');
    $nameParts = array_values(array_filter(preg_split('/\s+/', $userName) ?: []));
    $userInitials = strtoupper(substr($nameParts[0] ?? 'G', 0, 1) . substr($nameParts[1] ?? ($user->second_name ?? ''), 0, 1));
    $userRoleLabel = $user
        ? (App\Models\User::USER_TYPE_SELECT[$user->user_type] ?? \Illuminate\Support\Str::headline(str_replace('_', ' ', $user->user_type)))
        : 'Guest';
    $profileRoute = route('profile.password.edit');
@endphp
<aside class="aidplus-sidebar collapse d-lg-flex" id="aidplusSidebar" data-aidplus-sidebar>
    <div class="aidplus-sidebar-inner">
        <header class="aidplus-sidebar-header">
            <a href="{{ route('home') }}" class="aidplus-brand text-decoration-none">
                <span class="aidplus-brand-mark">A+</span>
                <span class="aidplus-brand-copy">
                    <span class="aidplus-brand-title">Aidplus</span>
                    <span class="aidplus-brand-subtitle">Healthcare Claims OS</span>
                </span>
            </a>

            <div class="aidplus-sidebar-header-actions">
                <button type="button" class="aidplus-sidebar-collapse-toggle d-none d-xl-inline-flex" data-sidebar-collapse-toggle data-sidebar-label="Toggle compact sidebar" aria-label="Toggle compact sidebar">
                    <i class="fas fa-angles-left"></i>
                </button>
            </div>
        </header>

        @if($user && $user->canAccessAdminPortal())
            <div class="aidplus-search-shell aidplus-search-shell--sidebar" data-global-search-url="{{ route('admin.globalSearch') }}">
                <div class="aidplus-search-shell-inner">
                    <i class="fas fa-magnifying-glass aidplus-search-icon"></i>
                    <select class="searchable-field form-control" aria-label="Global search"></select>
                </div>
            </div>
        @endif

        <nav class="aidplus-nav" aria-label="Primary navigation">
            @if($user && $user->canAccessAdminPortal())
                <div class="aidplus-nav-section">Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="aidplus-nav-link aidplus-nav-link--primary {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.home') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>

                <section class="aidplus-nav-group {{ $adminUserManagementOpen ? 'is-open' : '' }}" data-sidebar-group="admin-user-management">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminUserManagementOpen ? 'active' : '' }}" data-sidebar-label="User Management" data-bs-toggle="collapse" data-bs-target="#adminUserManagement" aria-expanded="{{ $adminUserManagementOpen ? 'true' : 'false' }}" aria-controls="adminUserManagement">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-users"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">User Management</span>
                            <span class="aidplus-nav-group-meta">2 links</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminUserManagementOpen ? 'show' : '' }} aidplus-subnav" id="adminUserManagement" data-sidebar-group-panel="admin-user-management">
                        <a href="{{ route('admin.users.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fas fa-user"></i>
                            <span>Users</span>
                        </a>
                        <a href="{{ route('admin.roles.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                            <i class="fas fa-user-shield"></i>
                            <span>Roles</span>
                        </a>
                    </div>
                </section>

                <section class="aidplus-nav-group {{ $adminStakeHoldersOpen ? 'is-open' : '' }}" data-sidebar-group="admin-stakeholders">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminStakeHoldersOpen ? 'active' : '' }}" data-sidebar-label="Stake Holders" data-bs-toggle="collapse" data-bs-target="#adminStakeHolders" aria-expanded="{{ $adminStakeHoldersOpen ? 'true' : 'false' }}" aria-controls="adminStakeHolders">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-people-group"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">Stake Holders</span>
                            <span class="aidplus-nav-group-meta">5 links</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminStakeHoldersOpen ? 'show' : '' }} aidplus-subnav" id="adminStakeHolders" data-sidebar-group-panel="admin-stakeholders">
                        <a href="{{ route('admin.service-providers.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.service-providers.*') ? 'active' : '' }}">
                            <i class="fas fa-hospital"></i>
                            <span>Service Providers</span>
                        </a>
                        <a href="{{ route('admin.clients.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                            <i class="fas fa-id-card"></i>
                            <span>Clients</span>
                        </a>
                        <a href="{{ route('admin.brokers.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.brokers.*') ? 'active' : '' }}">
                            <i class="fas fa-briefcase-medical"></i>
                            <span>Brokers</span>
                        </a>
                        <a href="{{ route('admin.zones.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.zones.*') ? 'active' : '' }}">
                            <i class="fas fa-map-marked-alt"></i>
                            <span>Zones</span>
                        </a>
                        <a href="{{ route('admin.areas.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.areas.*') ? 'active' : '' }}">
                            <i class="fas fa-map-pin"></i>
                            <span>Areas</span>
                        </a>
                    </div>
                </section>

                <section class="aidplus-nav-group {{ $adminClaimsManagementOpen ? 'is-open' : '' }}" data-sidebar-group="admin-claims">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminClaimsManagementOpen ? 'active' : '' }}" data-sidebar-label="Claims Management" data-bs-toggle="collapse" data-bs-target="#adminClaimsManagement" aria-expanded="{{ $adminClaimsManagementOpen ? 'true' : 'false' }}" aria-controls="adminClaimsManagement">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-file-waveform"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">Claims Management</span>
                            <span class="aidplus-nav-group-meta">5 links</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminClaimsManagementOpen ? 'show' : '' }} aidplus-subnav" id="adminClaimsManagement" data-sidebar-group-panel="admin-claims">
                        <a href="{{ route('admin.claims.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ $allClaimsActive ? 'active' : '' }}">
                            <i class="fas fa-layer-group"></i>
                            <span>All Claims</span>
                        </a>
                        <a href="{{ route('admin.claims.create') }}" class="aidplus-nav-link aidplus-subnav-link {{ $newClaimsActive ? 'active' : '' }}">
                            <i class="fas fa-plus-circle"></i>
                            <span>New Claims</span>
                        </a>
                        <a href="{{ route('admin.claims.index', ['status_bucket' => 'assessed']) }}" class="aidplus-nav-link aidplus-subnav-link {{ $assessedClaimsActive ? 'active' : '' }}">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Assessed</span>
                        </a>
                        <a href="{{ route('admin.claims.index', ['status_bucket' => 'pending_payment']) }}" class="aidplus-nav-link aidplus-subnav-link {{ $pendingPaymentClaimsActive ? 'active' : '' }}">
                            <i class="fas fa-clock"></i>
                            <span>Pending Payment</span>
                        </a>
                        <a href="{{ route('admin.claims.index', ['status_bucket' => 'paid']) }}" class="aidplus-nav-link aidplus-subnav-link {{ $paidClaimsActive ? 'active' : '' }}">
                            <i class="fas fa-circle-check"></i>
                            <span>Paid</span>
                        </a>
                    </div>
                </section>

                <section class="aidplus-nav-group {{ $adminGoodsManagementOpen ? 'is-open' : '' }}" data-sidebar-group="admin-goods">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminGoodsManagementOpen ? 'active' : '' }}" data-sidebar-label="Goods Management" data-bs-toggle="collapse" data-bs-target="#adminGoodsManagement" aria-expanded="{{ $adminGoodsManagementOpen ? 'true' : 'false' }}" aria-controls="adminGoodsManagement">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-boxes-stacked"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">Goods Management</span>
                            <span class="aidplus-nav-group-meta">2 links</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminGoodsManagementOpen ? 'show' : '' }} aidplus-subnav" id="adminGoodsManagement" data-sidebar-group-panel="admin-goods">
                        <a href="{{ route('admin.goods.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.goods.*') ? 'active' : '' }}">
                            <i class="fas fa-box"></i>
                            <span>Goods</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                            <i class="fas fa-cart-flatbed"></i>
                            <span>Orders</span>
                        </a>
                    </div>
                </section>

                <section class="aidplus-nav-group {{ $adminPaymentsManagementOpen ? 'is-open' : '' }}" data-sidebar-group="admin-payments">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminPaymentsManagementOpen ? 'active' : '' }}" data-sidebar-label="Payments Management" data-bs-toggle="collapse" data-bs-target="#adminPaymentsManagement" aria-expanded="{{ $adminPaymentsManagementOpen ? 'true' : 'false' }}" aria-controls="adminPaymentsManagement">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-wallet"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">Payments Management</span>
                            <span class="aidplus-nav-group-meta">2 links</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminPaymentsManagementOpen ? 'show' : '' }} aidplus-subnav" id="adminPaymentsManagement" data-sidebar-group-panel="admin-payments">
                        <a href="{{ route('admin.payments.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Payments</span>
                        </a>
                        <a href="{{ route('admin.wallets.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}">
                            <i class="fas fa-wallet"></i>
                            <span>Provider Wallets</span>
                        </a>
                    </div>
                </section>

                <section class="aidplus-nav-group {{ $adminReportsManagementOpen ? 'is-open' : '' }}" data-sidebar-group="admin-reports">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminReportsManagementOpen ? 'active' : '' }}" data-sidebar-label="Reports Management" data-bs-toggle="collapse" data-bs-target="#adminReportsManagement" aria-expanded="{{ $adminReportsManagementOpen ? 'true' : 'false' }}" aria-controls="adminReportsManagement">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-chart-pie"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">Reports Management</span>
                            <span class="aidplus-nav-group-meta">1 link</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminReportsManagementOpen ? 'show' : '' }} aidplus-subnav" id="adminReportsManagement" data-sidebar-group-panel="admin-reports">
                        <a href="{{ route('admin.reports.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-column"></i>
                            <span>Reports</span>
                        </a>
                    </div>
                </section>

                <section class="aidplus-nav-group {{ $adminSettingsOpen ? 'is-open' : '' }}" data-sidebar-group="admin-settings">
                    <button type="button" class="aidplus-nav-group-toggle {{ $adminSettingsOpen ? 'active' : '' }}" data-sidebar-label="System and Settings" data-bs-toggle="collapse" data-bs-target="#adminSettings" aria-expanded="{{ $adminSettingsOpen ? 'true' : 'false' }}" aria-controls="adminSettings">
                        <span class="aidplus-nav-group-icon"><i class="fas fa-gear"></i></span>
                        <span class="aidplus-nav-group-copy">
                            <span class="aidplus-nav-group-title">System &amp; Settings</span>
                            <span class="aidplus-nav-group-meta">5 links</span>
                        </span>
                        <i class="fas fa-chevron-down aidplus-nav-group-caret"></i>
                    </button>
                    <div class="collapse {{ $adminSettingsOpen ? 'show' : '' }} aidplus-subnav" id="adminSettings" data-sidebar-group-panel="admin-settings">
                        <a href="{{ route('admin.insurance-categories.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.insurance-categories.*') ? 'active' : '' }}">
                            <i class="fas fa-layer-group"></i>
                            <span>Insurance Categories</span>
                        </a>
                        <a href="{{ route('admin.insurance-services.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.insurance-services.*') ? 'active' : '' }}">
                            <i class="fas fa-notes-medical"></i>
                            <span>Insurance Services</span>
                        </a>
                        <a href="{{ route('admin.members.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                            <i class="fas fa-address-book"></i>
                            <span>Members</span>
                        </a>
                        <a href="{{ route('admin.permissions.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                            <i class="fas fa-shield-halved"></i>
                            <span>Permissions</span>
                        </a>
                        <a href="{{ route('admin.audit-logs.index') }}" class="aidplus-nav-link aidplus-subnav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-list"></i>
                            <span>Audit Logs</span>
                        </a>
                    </div>
                </section>
            @endif

            @if($user && $user->isServiceProviderUser())
                <div class="aidplus-nav-section">Service Provider</div>
                <a href="{{ route('service-provider.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('service-provider.profile.show') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-building-user"></i>
                    <span>Profile</span>
                </a>
                <a href="{{ route('service-provider.users.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.users.*') ? 'active' : '' }}">
                    <i class="fas fa-user-nurse"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('service-provider.goods.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.goods.*') ? 'active' : '' }}">
                    <i class="fas fa-box-open"></i>
                    <span>Goods</span>
                </a>
                <a href="{{ route('service-provider.orders.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-cart-shopping"></i>
                    <span>Orders</span>
                </a>
                <a href="{{ route('service-provider.wallet.show') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.wallet.*') ? 'active' : '' }}">
                    <i class="fas fa-wallet"></i>
                    <span>Wallet</span>
                </a>
                <a href="{{ route('service-provider.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.claims.*') ? 'active' : '' }}">
                    <i class="fas fa-file-medical"></i>
                    <span>Claims</span>
                </a>
                <a href="{{ route('service-provider.reports.index') }}" class="aidplus-nav-link {{ request()->routeIs('service-provider.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-column"></i>
                    <span>Reports</span>
                </a>
            @endif

            @if($user && $user->isBrokerUser())
                <div class="aidplus-nav-section">Broker</div>
                <a href="{{ route('broker.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('broker.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('broker.profile.show') }}" class="aidplus-nav-link {{ request()->routeIs('broker.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-address-card"></i>
                    <span>Profile</span>
                </a>
                <a href="{{ route('broker.users.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('broker.clients.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.clients.*') ? 'active' : '' }}">
                    <i class="fas fa-people-group"></i>
                    <span>Clients</span>
                </a>
                <a href="{{ route('broker.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.claims.*') ? 'active' : '' }}">
                    <i class="fas fa-file-shield"></i>
                    <span>Claims</span>
                </a>
                <a href="{{ route('broker.reports.index') }}" class="aidplus-nav-link {{ request()->routeIs('broker.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-column"></i>
                    <span>Reports</span>
                </a>
            @endif

            @if($user && $user->isClientUser())
                <div class="aidplus-nav-section">Client</div>
                <a href="{{ route('client.dashboard') }}" class="aidplus-nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('client.profile.show') }}" class="aidplus-nav-link {{ request()->routeIs('client.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i>
                    <span>Profile</span>
                </a>
                <a href="{{ route('client.broker.show') }}" class="aidplus-nav-link {{ request()->routeIs('client.broker.*') ? 'active' : '' }}">
                    <i class="fas fa-address-card"></i>
                    <span>Broker</span>
                </a>
                <a href="{{ route('client.claims.index') }}" class="aidplus-nav-link {{ request()->routeIs('client.claims.*') ? 'active' : '' }}">
                    <i class="fas fa-file-medical"></i>
                    <span>Claims</span>
                </a>
                <a href="{{ route('client.service-history.index') }}" class="aidplus-nav-link {{ request()->routeIs('client.service-history.*') ? 'active' : '' }}">
                    <i class="fas fa-notes-medical"></i>
                    <span>Service History</span>
                </a>
                <a href="{{ route('client.payments.index') }}" class="aidplus-nav-link {{ request()->routeIs('client.payments.*') ? 'active' : '' }}">
                    <i class="fas fa-mobile-screen-button"></i>
                    <span>Payments</span>
                </a>
            @endif
        </nav>

        <footer class="aidplus-account-card">
            @if($user)
                <a href="{{ $profileRoute }}" class="aidplus-account-summary text-decoration-none" data-sidebar-label="{{ $userName }} - {{ $userRoleLabel }}">
                    <span class="aidplus-account-avatar">{{ $userInitials }}</span>
                    <span class="aidplus-account-copy">
                        <span class="aidplus-account-name">{{ $userName }}</span>
                        <span class="aidplus-account-role">{{ $userRoleLabel }}</span>
                    </span>
                    <span class="aidplus-account-chevron">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </a>
            @endif

            <div class="aidplus-account-actions">
                <a href="{{ $profileRoute }}" class="aidplus-account-action">
                    <i class="fas fa-id-badge"></i>
                    <span>Profile</span>
                </a>
                <a href="{{ $profileRoute }}" class="aidplus-account-action">
                    <i class="fas fa-key"></i>
                    <span>Change Password</span>
                </a>
                <a href="#" class="aidplus-account-action aidplus-account-action--danger" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </footer>
    </div>
</aside>
