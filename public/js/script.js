
document.addEventListener('DOMContentLoaded', () => {

    /* ==============================
       Animations on Scroll
    ============================== */

    const animatedElements = document.querySelectorAll('.animate-on-scroll');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        animatedElements.forEach((el, i) => {
            el.style.setProperty('--animation-order', i % 4);
            observer.observe(el);
        });
    } else {
        animatedElements.forEach(el => {
            el.classList.add('is-visible');
        });
    }


    /* ==============================
       Smooth Scroll for Anchors
    ============================== */

    document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {

        anchor.addEventListener('click', e => {
            e.preventDefault();

            const target = document.querySelector(
                anchor.getAttribute('href')
            );

            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });

    });


    /* ==============================
       Sticky Navigation
    ============================== */

    const nav = document.querySelector('nav');

    if (nav) {
        const setNavStyle = () => {
            nav.classList.toggle('scrolled', window.scrollY > 8);
        };

        setNavStyle();

        window.addEventListener('scroll', setNavStyle, {
            passive: true
        });
    }


    /* ==============================
       Menu Filters
    ============================== */

    const filterButtons = document.querySelectorAll('.filter-btn');
    const menuItems = document.querySelectorAll('.menu-item');

    filterButtons.forEach(btn => {

        btn.addEventListener('click', () => {

            filterButtons.forEach(button => {
                button.classList.remove('active');
                button.setAttribute('aria-selected', 'false');
            });

            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            const filter = btn.dataset.filter;

            menuItems.forEach(item => {

                const matches =
                    filter === 'all' ||
                    item.dataset.category === filter;

                item.style.display = matches ? 'flex' : 'none';

            });

        });

    });


    /* ==============================
       Cart Elements
    ============================== */

    const cart = [];

    const cartToggle = document.getElementById('cart-toggle');
    const cartDropdown = document.querySelector('.cart-dropdown');

    const cartList = cartDropdown?.querySelector('.cart-list');
    const cartTotal = cartDropdown?.querySelector('.cart-total');
    const cartEmpty = cartDropdown?.querySelector('.cart-empty');
    const cartCount = document.querySelector('.cart-count');


    /* ==============================
       Cart Helpers
    ============================== */

    const formatMoney = num => {
        return '$' + (Number(num) || 0).toFixed(2);
    };

    const recalcBadge = () => {

        if (!cartCount) return;

        cartCount.textContent = cart.reduce(
            (sum, item) => sum + item.qty,
            0
        );

    };


    /* ==============================
       Update Cart
    ============================== */

    const updateCart = () => {

        if (!cartList || !cartTotal || !cartEmpty) return;

        cartList.innerHTML = '';

        if (!cart.length) {

            cartEmpty.style.display = 'block';

        } else {

            cartEmpty.style.display = 'none';

            cart.forEach((item, index) => {

                const li = document.createElement('li');

                li.className = 'cart-item';

                li.innerHTML = `
                    <img
                        src="${item.img || ''}"
                        alt="${item.name}"
                        class="cart-thumb"
                    />

                    <span class="cart-item-name" title="View details">
                        ${item.name}
                    </span>

                    <div class="cart-item-controls">

                        <button
                            class="decrease"
                            aria-label="Decrease quantity"
                        >-</button>

                        <span class="cart-item-qty">
                            ${item.qty}
                        </span>

                        <button
                            class="increase"
                            aria-label="Increase quantity"
                        >+</button>

                    </div>

                    <span class="cart-item-price">
                        ${formatMoney(item.price * item.qty)}
                    </span>
                `;


                li.addEventListener('click', e => {
                    e.stopPropagation();
                });


                li.querySelector('.cart-item-name')
                    ?.addEventListener('click', e => {

                        e.stopPropagation();

                        alert(
                            `Order Details:\n\n${item.name}\n` +
                            `Unit: ${formatMoney(item.price)}\n` +
                            `Qty: ${item.qty}\n` +
                            `Total: ${formatMoney(item.price * item.qty)}`
                        );

                    });


                li.querySelector('.increase')
                    ?.addEventListener('click', e => {

                        e.stopPropagation();

                        item.qty++;

                        updateCart();

                    });


                li.querySelector('.decrease')
                    ?.addEventListener('click', e => {

                        e.stopPropagation();

                        if (item.qty > 1) {
                            item.qty--;
                        } else {
                            cart.splice(index, 1);
                        }

                        updateCart();

                    });


                cartList.appendChild(li);

            });

        }


        const total = cart.reduce(
            (sum, item) => sum + item.price * item.qty,
            0
        );

        cartTotal.textContent = `Total: ${formatMoney(total)}`;

        recalcBadge();

    };


    /* ==============================
       Cart Toggle & Close
    ============================== */

    const closeCart = () => {

        if (!cartDropdown || !cartToggle) return;

        cartDropdown.classList.remove('open');

        cartToggle.setAttribute('aria-expanded', 'false');

    };


    const openCart = () => {

        if (!cartDropdown || !cartToggle) return;

        cartDropdown.classList.add('open');

        cartToggle.setAttribute('aria-expanded', 'true');

    };


    if (cartToggle && cartDropdown) {

        cartToggle.addEventListener('click', e => {

            e.stopPropagation();

            cartDropdown.classList.toggle('open');

            cartToggle.setAttribute(
                'aria-expanded',
                cartDropdown.classList.contains('open')
            );

        });


        document.addEventListener('click', e => {

            const inside =
                cartDropdown.contains(e.target) ||
                cartToggle.contains(e.target);

            if (!inside) {
                closeCart();
            }

        });


        document.addEventListener('keydown', e => {

            if (e.key === 'Escape') {
                closeCart();
            }

        });

    }


    /* ==============================
       Clear Cart
    ============================== */

    cartDropdown?.querySelector('.cart-clear')
        ?.addEventListener('click', e => {

            e.stopPropagation();

            cart.length = 0;

            updateCart();

        });


    /* ==============================
       Checkout
    ============================== */

    cartDropdown?.querySelector('.cart-checkout')
        ?.addEventListener('click', e => {

            e.stopPropagation();

            if (!cart.length) {
                alert('Your cart is empty.');
                return;
            }

            alert('Proceeding to checkout... (demo)');

        });


    /* ==============================
       Toast Notifications
    ============================== */

    const showToast = msg => {

        const toast = document.createElement('div');

        toast.className = 'toast';

        toast.textContent = msg;

        document.body.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        setTimeout(() => {

            toast.classList.remove('show');

            toast.addEventListener(
                'transitionend',
                () => toast.remove(),
                { once: true }
            );

        }, 2000);

    };


    /* ==============================
       Add To Cart
    ============================== */

    document.querySelectorAll('.add-to-cart-btn')
        .forEach(btn => {

            btn.addEventListener('click', e => {

                const itemEl = e.currentTarget.closest('.menu-item');

                if (!itemEl) return;

                const name = itemEl.querySelector('h3')
                    ?.textContent.trim();

                const priceEl = itemEl.querySelector('.price');

                const price = priceEl?.dataset?.price
                    ? parseFloat(priceEl.dataset.price)
                    : parseFloat(
                        (priceEl?.textContent || '')
                            .replace(/[^\d.]/g, '')
                    ) || 0;

                const img = itemEl.querySelector('img')
                    ?.getAttribute('src');

                if (!name) return;

                const existing = cart.find(item => item.name === name);

                if (existing) {
                    existing.qty++;
                } else {
                    cart.push({
                        name,
                        price,
                        img,
                        qty: 1
                    });
                }

                updateCart();

                showToast(`${name} added to cart ✔`);

                openCart();

            });

        });


    /* ==============================
       Initial Cart State
    ============================== */

    recalcBadge();

});


/* ==============================
   Lenis Smooth Scroll
============================== */

document.addEventListener('DOMContentLoaded', () => {

    if (typeof Lenis === 'undefined') return;

    const lenis = new Lenis({
        lerp: 0.070,
        smoothWheel: true
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);

});


/* ==============================
   Loading Overlay
============================== */

window.addEventListener('load', () => {

    const overlay = document.getElementById('loading-overlay');

    if (!overlay) return;

    overlay.classList.add('fade-out');

    setTimeout(() => {
        overlay.remove();
    }, 1000);

});
