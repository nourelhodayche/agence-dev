<li class="nav-item">
    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-cogs"></i>
        <p>Services</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.packs.index') }}" class="nav-link {{ request()->routeIs('admin.packs.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-box"></i>
        <p>Packs</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.service-requests.index') }}" class="nav-link {{ request()->routeIs('admin.service-requests.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-inbox"></i>
        <p>
            Demandes de service
            <span id="unread-requests-count" class="badge badge-warning right"></span>
        </p>
    </a>
</li> 