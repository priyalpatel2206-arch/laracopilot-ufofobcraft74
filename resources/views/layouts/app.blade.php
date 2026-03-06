<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Campus Bites – Order Your Favorite Food Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'baby-blue': '#89CFF0',
                        'sky-soft': '#B0E0E6',
                        'blue-light': '#DBEAFE',
                        'blue-mid': '#60A5FA',
                        'blue-deep': '#3B82F6',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .nav-dropdown:hover .dropdown-menu { display: block; }
        .dropdown-menu { display: none; }
        .cart-badge { animation: bounce 0.3s ease; }
        @keyframes bounce { 0%,100%{transform:scale(1)} 50%{transform:scale(1.3)} }
        .food-card:hover { transform: translateY(-4px); transition: all 0.3s ease; }
        .food-card { transition: all 0.3s ease; }
        html { scroll-behavior: smooth; }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-blue-50 min-h-screen flex flex-col">

<!-- Top Bar -->
<div class="bg-blue-600 text-white text-sm py-2">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
        <span>🎓 Welcome to Campus Bites – Your Campus Food Partner!</span>
        <div class="flex items-center gap-4">
            <span>📞 +91 98765 43000</span>
            <a href="{{ route('offers.index') }}" class="bg-yellow-400 text-blue-900 px-3 py-0.5 rounded-full text-xs font-bold hover:bg-yellow-300 transition">🔥 Offers</a>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-lg">CB</div>
                <div>
                    <div class="font-bold text-blue-700 text-lg leading-tight">Campus Bites</div>
                    <div class="text-xs text-blue-400 leading-tight">Order. Eat. Enjoy.</div>
                </div>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }} transition">🏠 Home</a>
                <a href="{{ route('order.food') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('order.food') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }} transition">🍽️ Order Food</a>

                <!-- Canteens Dropdown -->
                <div class="relative nav-dropdown">
                    <button class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition flex items-center gap-1">🏫 Canteens <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg></button>
                    <div class="dropdown-menu absolute top-full left-0 mt-1 w-52 bg-white rounded-xl shadow-xl border border-blue-100 overflow-hidden z-50">
                        <a href="{{ route('canteens.show', 'law-canteen') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">⚖️ Law Canteen</a>
                        <a href="{{ route('canteens.show', 'pharma-canteen') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">💊 Pharma Canteen</a>
                        <a href="{{ route('canteens.show', 'k-canteen') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">🎒 K Canteen</a>
                    </div>
                </div>

                <!-- Menu Dropdown -->
                <div class="relative nav-dropdown">
                    <button class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition flex items-center gap-1">📋 Menu <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg></button>
                    <div class="dropdown-menu absolute top-full left-0 mt-1 w-52 bg-white rounded-xl shadow-xl border border-blue-100 overflow-hidden z-50">
                        <a href="{{ route('menu.cuisine', 'Indian') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">🍛 Indian</a>
                        <a href="{{ route('menu.cuisine', 'Chinese') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">🥢 Chinese</a>
                        <a href="{{ route('menu.cuisine', 'Mexican') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">🌮 Mexican</a>
                        <a href="{{ route('menu.cuisine', 'Fast Food') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">🍔 Fast Food</a>
                    </div>
                </div>

                <a href="{{ route('offers.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('offers.index') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }} transition">🔥 Offers</a>
                <a href="{{ route('contact.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('contact.index') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }} transition">📞 Contact</a>
            </div>

            <!-- Cart + Search -->
            <div class="flex items-center gap-3">
                <a href="{{ route('menu.search') }}" class="hidden md:flex items-center gap-2 bg-blue-50 text-blue-600 px-3 py-2 rounded-lg text-sm hover:bg-blue-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Search
                </a>
                <a href="{{ route('cart.index') }}" class="relative flex items-center gap-1 bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-semibold hover:bg-blue-700 transition">
                    🛒 Cart
                    @php $cartCount = array_sum(array_column(session()->get('cart', []), 'quantity')); @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Mobile Hamburger -->
                <button id="mobile-menu-btn" class="md:hidden p-2 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg">🏠 Home</a>
                <a href="{{ route('order.food') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg">🍽️ Order Food</a>
                <a href="{{ route('canteens.show', 'law-canteen') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">⚖️ Law Canteen</a>
                <a href="{{ route('canteens.show', 'pharma-canteen') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">💊 Pharma Canteen</a>
                <a href="{{ route('canteens.show', 'k-canteen') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">🎒 K Canteen</a>
                <a href="{{ route('menu.cuisine', 'Indian') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">🍛 Indian</a>
                <a href="{{ route('menu.cuisine', 'Chinese') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">🥢 Chinese</a>
                <a href="{{ route('menu.cuisine', 'Mexican') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">🌮 Mexican</a>
                <a href="{{ route('menu.cuisine', 'Fast Food') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg pl-6">🍔 Fast Food</a>
                <a href="{{ route('offers.index') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg">🔥 Offers</a>
                <a href="{{ route('contact.index') }}" class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded-lg">📞 Contact</a>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<div class="bg-green-50 border-l-4 border-green-500 p-4 mx-4 mt-4 rounded-lg" id="flash-msg">
    <div class="flex items-center gap-2">
        <span class="text-green-600 font-medium">✅ {{ session('success') }}</span>
        <button onclick="document.getElementById('flash-msg').remove()" class="ml-auto text-green-400 hover:text-green-600">✕</button>
    </div>
</div>
@endif
@if(session('error'))
<div class="bg-red-50 border-l-4 border-red-500 p-4 mx-4 mt-4 rounded-lg" id="flash-err">
    <div class="flex items-center gap-2">
        <span class="text-red-600 font-medium">❌ {{ session('error') }}</span>
        <button onclick="document.getElementById('flash-err').remove()" class="ml-auto text-red-400 hover:text-red-600">✕</button>
    </div>
</div>
@endif

<!-- Main Content -->
<main class="flex-1">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-blue-800 text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center font-bold text-lg">CB</div>
                    <div>
                        <div class="font-bold text-lg">Campus Bites</div>
                        <div class="text-blue-300 text-xs">Your Campus Food Partner</div>
                    </div>
                </div>
                <p class="text-blue-200 text-sm leading-relaxed">Fresh, delicious, and affordable food delivered right across campus. Serving students since 2020.</p>
            </div>
            <div>
                <h4 class="font-semibold text-base mb-4 text-blue-100">Quick Links</h4>
                <ul class="space-y-2 text-sm text-blue-200">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">🏠 Home</a></li>
                    <li><a href="{{ route('order.food') }}" class="hover:text-white transition">🍽️ Order Food</a></li>
                    <li><a href="{{ route('offers.index') }}" class="hover:text-white transition">🔥 Offers & Deals</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-white transition">📞 Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-base mb-4 text-blue-100">Our Canteens</h4>
                <ul class="space-y-2 text-sm text-blue-200">
                    <li><a href="{{ route('canteens.show', 'law-canteen') }}" class="hover:text-white transition">⚖️ Law Canteen</a></li>
                    <li><a href="{{ route('canteens.show', 'pharma-canteen') }}" class="hover:text-white transition">💊 Pharma Canteen</a></li>
                    <li><a href="{{ route('canteens.show', 'k-canteen') }}" class="hover:text-white transition">🎒 K Canteen</a></li>
                </ul>
                <h4 class="font-semibold text-base mt-4 mb-2 text-blue-100">Cuisine</h4>
                <ul class="space-y-1 text-sm text-blue-200">
                    <li><a href="{{ route('menu.cuisine', 'Indian') }}" class="hover:text-white transition">🍛 Indian</a></li>
                    <li><a href="{{ route('menu.cuisine', 'Chinese') }}" class="hover:text-white transition">🥢 Chinese</a></li>
                    <li><a href="{{ route('menu.cuisine', 'Mexican') }}" class="hover:text-white transition">🌮 Mexican</a></li>
                    <li><a href="{{ route('menu.cuisine', 'Fast Food') }}" class="hover:text-white transition">🍔 Fast Food</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-base mb-4 text-blue-100">Contact & Social</h4>
                <ul class="space-y-2 text-sm text-blue-200">
                    <li>📍 Main Campus, University Road</li>
                    <li>📞 +91 98765 43000</li>
                    <li>✉️ hello@campusbites.in</li>
                    <li>⏰ Mon–Sat: 7 AM – 9 PM</li>
                </ul>
                <div class="flex gap-3 mt-4">
                    <a href="#" class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-500 transition text-sm">📘</a>
                    <a href="#" class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-500 transition text-sm">📸</a>
                    <a href="#" class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-500 transition text-sm">🐦</a>
                    <a href="#" class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-500 transition text-sm">▶️</a>
                </div>
            </div>
        </div>
    </div>
    <div class="border-t border-blue-700 py-5 text-center text-sm text-blue-300">
        <p>© {{ date('Y') }} Campus Bites. All rights reserved. | Made with ❤️ for students.</p>
        <p class="mt-1">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="text-blue-200 hover:text-white underline">LaraCopilot</a></p>
    </div>
</footer>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });

    // Auto-dismiss flash messages
    setTimeout(() => {
        ['flash-msg', 'flash-err'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.remove();
        });
    }, 5000);

    // AJAX Add to Cart
    function addToCart(itemId, qty = 1) {
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ item_id: itemId, quantity: qty })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                updateCartBadge(data.cart_count);
            }
        })
        .catch(() => showToast('Error adding to cart', 'error'));
    }

    function updateCartBadge(count) {
        let badge = document.querySelector('.cart-badge');
        const cartLink = document.querySelector('a[href*="cart"]');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center cart-badge';
                cartLink.style.position = 'relative';
                cartLink.appendChild(badge);
            }
            badge.textContent = count;
        }
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-6 right-6 z-50 px-6 py-3 rounded-xl shadow-xl text-white font-medium text-sm transition-all ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        }`;
        toast.textContent = (type === 'success' ? '✅ ' : '❌ ') + message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3500);
    }
</script>

@yield('scripts')
</body>
</html>
