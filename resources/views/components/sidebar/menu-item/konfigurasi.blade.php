<div data-kt-menu-trigger="click" class="menu-item">
    <div class="menu-item">
        <a class="menu-link {{ Route::is('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
            <span class="menu-bullet">
                <span class="bullet bullet-dot"></span>
            </span>
            <span class="menu-title">Users</span>
        </a>
    </div>
</div>
