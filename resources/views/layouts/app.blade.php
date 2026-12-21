
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 shrink-0 bg-white shadow-md p-5">

            <h1 class="text-2xl font-bold text-gray-800 mb-8">
                Dashboard
            </h1>

            <nav class="admin-sidebar-nav">

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg transition
                   {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>📂</span>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg transition
                   {{ request()->routeIs('admin.products.*') ? 'bg-blue-600 text-white font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>📦</span>
                    <span>Products</span>
                </a>

                <a href="{{ route('admin.products.index') }}#add-product"
                   class="flex items-center gap-3 p-3 rounded-lg transition text-gray-700 hover:bg-gray-100">
                    <span>➕</span>
                    <span>Add Product</span>
                </a>

                <a href="{{ route('option-types.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg transition
                   {{ request()->routeIs('option-types.*') ? 'bg-blue-600 text-white font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>⚙️</span>
                    <span>Option Types</span>
                </a>

                <a href="{{ route('product-options.create') }}"
                   class="flex items-center gap-3 p-3 rounded-lg transition
                   {{ request()->routeIs('product-options.*') ? 'bg-blue-600 text-white font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>➕</span>
                    <span>Add Product Option</span>
                </a>

            </nav>

        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 p-6">

            @yield('content')

        </main>

    </div>

</body>
</html>
