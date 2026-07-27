<h1>MiniShop Admin – Dashboard</h1>

<ul>
    <li>Categories: <span data-testid="categories">{{ $stats['categories'] }}</span></li>
    <li>Products: <span data-testid="products">{{ $stats['products'] }}</span></li>
    <li>Inventory Value: <span data-testid="inventory_value">{{ $stats['inventory_value'] }}</span></li>
</ul>

<hr>
<nav>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
    <a href="{{ route('admin.categories.index') }}">Categories</a> |
    <a href="{{ route('admin.products.index') }}">Products</a> |
    <a href="{{ route('admin.about') }}">About</a>
</nav>