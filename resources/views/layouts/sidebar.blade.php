<aside id="sidebar" class="sidebar bg-white shadow-md">
    <div class="p-4 border-b flex justify-between items-center">
        <div class="flex items-center">
            <i class="fas fa-boxes text-indigo-600 text-2xl mr-2"></i>
            <h2 class="text-xl font-semibold text-indigo-800 logo-text">Inventory System</h2>
        </div>
        <button id="sidebar-toggle" class="toggle-btn text-gray-500 hover:text-indigo-600 hidden md:block">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>
    <nav class="mt-4">
        <a href="/products" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 tooltip {{ Request::is('products*') ? 'active' : '' }}">
            <i class="fas fa-box text-lg"></i>
            <span class="nav-text ml-3">Products</span>
            <span class="tooltip-text">Products</span>
        </a>
        <a href="/sales" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 tooltip {{ Request::is('sales*') ? 'active' : '' }}">
            <i class="fas fa-shopping-cart text-lg"></i>
            <span class="nav-text ml-3">Sales</span>
            <span class="tooltip-text">Sales</span>
        </a>
        <a href="/reports" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 tooltip {{ Request::is('reports*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar text-lg"></i>
            <span class="nav-text ml-3">Reports</span>
            <span class="tooltip-text">Reports</span>
        </a>
        <a href="/purchases" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 tooltip {{ Request::is('purchases*') ? 'active' : '' }}">
            <i class="fas fa-shopping-basket text-lg"></i>
            <span class="nav-text ml-3">Purchases</span>
            <span class="tooltip-text">Purchases</span>
        </a>
        
        <a href="/settings" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 tooltip {{ Request::is('settings*') ? 'active' : '' }}">
            <i class="fas fa-cog text-lg"></i>
            <span class="nav-text ml-3">Settings</span>
            <span class="tooltip-text">Settings</span>
        </a>
    </nav>
    <div class="absolute bottom-0 w-full p-4 border-t">
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="flex items-center w-full px-4 py-2 text-gray-700 hover:text-indigo-600 tooltip">
                <i class="fas fa-sign-out-alt text-lg"></i>
                <span class="nav-text ml-3">Logout</span>
                <span class="tooltip-text">Logout</span>
            </button>
        </form>
    </div>
</aside>