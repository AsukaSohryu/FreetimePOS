<div data-kt-menu-trigger="click" class="menu-item">
    <div class="menu-item">
        <a class="menu-link {{ Route::is('pos.index') ? 'active' : '' }}" href="{{ route('pos.index')  }}">
            <span class="menu-bullet">
                <span class="bullet bullet-dot"></span>
            </span>
            <span class="menu-title">Point Of Sales</span>
        </a>
    </div>
</div>
<div data-kt-menu-trigger="click" class="menu-item">
    <div class="menu-item">
        <a class="menu-link {{ Route::is('pos.trans.*') ? 'active' : '' }}" href="{{ route('pos.trans.list')  }}">
            <span class="menu-bullet">
                <span class="bullet bullet-dot"></span>
            </span>
            <span class="menu-title">Transaction List</span>
        </a>
    </div>
</div>
