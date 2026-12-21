<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css'])
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>

<body style="margin: 0; background: #f3f4f6; min-height: 100vh;">

    <div style="display: flex; flex-direction: row; min-height: 100vh; width: 100%;">

        <!-- Sidebar -->
        <aside style="width: 256px; min-width: 256px; background: #ffffff; color: #333; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); box-sizing: border-box;">

            <h2 style="font-size: 24px; font-weight: bold; margin-bottom: 30px;">
                Dashboard
            </h2>


            <nav style="position: static; width: 100%; display: flex; flex-direction: column; align-items: stretch; gap: 15px; padding: 0; background: transparent; border: none;">

                <a href="{{ route('categories.index') }}" style="color: #333 !important; font-size: 16px; font-weight: 600; text-decoration: none; padding: 10px;">
                    📂 Categories
                </a>

                <a href="{{ route('admin.products.index') }}" style="color: #333 !important; font-size: 16px; font-weight: 600; text-decoration: none; padding: 10px;">
                    📦 Products
                </a>

            </nav>

        </aside>

        <!-- Main Content -->
        <main style="flex: 1; min-width: 0; padding: 24px;">

            @yield('content')

        </main>

    </div>

</body>
</html>
