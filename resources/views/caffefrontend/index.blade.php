<!DOCTYPE html>
<html lang="en">

<head>
    <title>Coffee Shop</title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="keywords" content="Coffee Shop">
    <meta name="description" content="Discover our cafe & restaurant menu with fresh coffee, delicious meals, online ordering, and table reservations in a cozy atmosphere.">

    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="{{ asset('assets/logo.WebP') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lora:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Header & Navigation -->
    <header class="hero-section">
        <nav aria-label="Primary">
            <div class="logo">Coffee Shop</div>
            <ul>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#contact">Contact</a></li>
                <li class="cart-nav">
                    <button id="cart-toggle" aria-expanded="false" aria-controls="cart-panel" title="Open cart">
                        <i class="fal fa-shopping-cart cart" aria-hidden="true"></i>
                        <span class="cart-count" aria-live="polite">0</span>
                    </button>
                    <div class="cart-dropdown" id="cart-panel" role="dialog" aria-label="Shopping Cart">
                        <h4>Your Cart</h4>
                        <ul class="cart-list"></ul>
                        <p class="cart-empty">Cart is empty</p>
                        <div class="cart-total">Total: $0.00</div>
                        <div class="cart-actions">
                            <button class="cart-clear" aria-label="Clear cart">Clear</button>
                            <button class="cart-checkout" aria-label="Checkout">Checkout</button>
                        </div>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="hero-text">
            <h1>Artisanal Coffee & Fresh Bites</h1>
            <p>Your daily dose of perfection, brewed with passion.</p>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Menu Section -->
        <section id="menu" class="menu-section">
            <h2 class="animate-on-scroll">Our Menu</h2>

            <!-- Filters -->
            <div class="menu-filters animate-on-scroll">

                <button class="filter-btn active" data-filter="all">
                    All
                </button>

                @foreach($categories as $category)
                <button class="filter-btn" data-filter="{{ strtolower($category->name) }}">
                    {{ $category->name }}
                </button>
                @endforeach

            </div>

            <!-- Menu Grid -->
            <div class="menu-grid">

                @foreach($products as $product)

                <div class="menu-item animate-on-scroll" data-category="{{ $product->category_id }}">

                    <img src="{{ asset('storage/uploadImages/' . $product->image) }}" alt="{{ $product->name }}" class="menu-item-img">

                    <div class="menu-item-content">

                        <h3>{{ $product->name }}</h3>

                        <p>{{ $product->description }}</p>

                        <div class="menu-item-footer">

                            <span class="price">
                                ${{ number_format($product->price, 2) }}
                            </span>

                            <button class="add-to-cart-btn">+</button>

                        </div>

                    </div>
                </div>

                @endforeach

            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer id="contact" class="site-footer animate-on-scroll">
        <div class="footer-content">
            <h2 class="logo">Coffee Shop</h2>
            <p>The address of the cafe in question is placed here</p>

            <!-- Social Links -->
            <div class="social-links">
                <a href="https://www.instagram.com/abolfazl_shadrouh?igsh=NW1pZXFjbWpjazl0" target="_blank" class="social-btn"><i class="fab fa-instagram"></i></a>
                <a href="https://t.me/shadrouh" target="_blank" class="social-btn"><i class="fab fa-telegram-plane"></i></a>
                <a href="https://www.facebook.com/abolfazl.shadrooh/" target="_blank" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                <a href="https://x.com/AbolfazlShadroh" target="_blank" class="social-btn"><i class="fab fa-twitter"></i></a>
                <a href="https://shadrouh.ir/" target="_blank" class="social-btn"><i class="fas fa-globe"></i></a>
            </div>

            <p class="copyright">
                Designed & Developed by
                <a href="https://shadrouh.ir/" target="_blank" class="animated-name">Abolfazl Shadrouh</a>
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://unpkg.com/lenis@1.3.11/dist/lenis.min.js"></script>
</body>
</html>
