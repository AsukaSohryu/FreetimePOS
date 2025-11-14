<div data-kt-menu-trigger="click" class="menu-item">
    <div class="menu-item">
        <a class="menu-link {{ Route::is('stocks.*') ? 'active' : '' }}" href="{{ route('stocks.index')  }}">
            <span class="menu-bullet">
                <span class="bullet bullet-dot"></span>
            </span>
            <span class="menu-title">Item Stocks</span>
        </a>
    </div>
</div>
<div data-kt-menu-trigger="click" class="menu-item">
    <div class="menu-item">
        <a class="menu-link {{ Route::is('category.*') ? 'active' : '' }}" href="{{ route('category.index')  }}">
            <span class="menu-bullet">
                <span class="bullet bullet-dot"></span>
            </span>
            <span class="menu-title">Item Category</span>
        </a>
    </div>
</div>
