<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Shopee Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .shopee-orange { background: #ff5722; }
        .shopee-text { color: #ff5722; }
        .shopee-border { border-color: #ff5722; }
        .shopee-badge { background: #ff5722; color: #fff; font-size: 0.75rem; border-radius: 0.25rem; padding: 0.1rem 0.5rem;}
        .shopee-free { background: #fef6f2; color: #ff5722; font-size: 0.75rem; border-radius: 0.25rem; padding: 0.1rem 0.5rem;}
    </style>
</head>
<body class="bg-[#fafafa] text-gray-900 font-sans min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow sticky top-0 z-20">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">
            <div class="flex items-center gap-2">
                <svg class="w-9 h-9 shopee-text" viewBox="0 0 32 32" fill="currentColor"><circle cx="16" cy="16" r="16"/><text x="16" y="22" text-anchor="middle" font-size="16" fill="#fff" font-family="Arial" font-weight="bold">TS</text></svg>
                <span class="font-bold text-lg tracking-widest shopee-text">TOKOFLIX</span>
            </div>
            <div class="flex-1 mx-3 hidden sm:block">
                <input id="search" placeholder="Cari produk Shopee..." class="w-full px-3 py-2 rounded-full bg-[#f5f5f5] border border-gray-200 focus:ring-2 focus:ring-[#ff5722] text-gray-900 placeholder-gray-400" />
            </div>
            <div class="flex items-center gap-2">
                <button id="openCart" class="relative p-2 rounded-full hover:bg-[#fff3e0] transition" aria-label="Buka keranjang">
                    <svg class="w-7 h-7 shopee-text" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A1 1 0 007 17h10a1 1 0 00.95-.68L19 13M7 13V6a5 5 0 0110 0v7"/>
                    </svg>
                    <span id="cartCount" class="absolute -top-1 -right-1 bg-[#ff5722] text-white rounded-full px-2 text-xs hidden">0</span>
                </button>
            </div>
        </div>
        <div class="sm:hidden px-4 pb-2">
            <input id="search-mobile" placeholder="Cari produk Shopee..." class="w-full px-3 py-2 rounded-full bg-[#f5f5f5] border border-gray-200 focus:ring-2 focus:ring-[#ff5722] text-gray-900 placeholder-gray-400" />
        </div>
    </header>

    <!-- Produk -->
    <main class="max-w-6xl mx-auto px-2 sm:px-6 py-4">
        <section>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-xl font-bold">Produk Pilihan</h2>
                <span class="text-xs text-gray-400">Shopee Demo</span>
            </div>
            <div class="grid gap-3 grid-cols-2 sm:grid-cols-3 md:grid-cols-4">
                <!-- Produk 1 -->
                <div class="card bg-white rounded-lg shadow-sm p-2 flex flex-col group border border-gray-100" data-id="2" data-name="Teh Hijau" data-price="18000">
                    <div class="relative flex justify-center">
                        <div class="w-24 h-24 rounded-full bg-[#fff3e0] flex items-center justify-center text-[#ff5722] font-semibold text-lg group-hover:bg-[#ffe0b2] transition">Teh</div>
                        <span class="absolute top-1 left-1 shopee-badge">-10%</span>
                        <span class="absolute top-1 right-1 shopee-free">Gratis Ongkir</span>
                        <button class="absolute bottom-1 right-1 p-1 rounded-full bg-white shadow hover:bg-[#fff3e0]">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-[#ff5722]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 21C12 21 4 13.5 4 8.5C4 5.5 6.5 3 9.5 3C11.24 3 12 4.5 12 4.5C12 4.5 12.76 3 14.5 3C17.5 3 20 5.5 20 8.5C20 13.5 12 21 12 21Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1 flex flex-col justify-between mt-2">
                        <div>
                            <div class="font-bold text-base truncate">Teh Hijau</div>
                            <div class="text-xs text-gray-400 mt-1 truncate">Teh hijau organik, menyegarkan dan menenangkan.</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="font-bold shopee-text text-lg">Rp 18.000</div>
                            <button class="add-to-cart bg-[#ff5722] text-white px-3 py-1 rounded-full font-semibold text-sm hover:bg-[#e64a19] transition">+ Keranjang</button>
                        </div>
                    </div>
                </div>
                <!-- Produk 2 -->
                <div class="card bg-white rounded-lg shadow-sm p-2 flex flex-col group border border-gray-100" data-id="3" data-name="Sabun Mandi" data-price="15000">
                    <div class="relative flex justify-center">
                        <div class="w-24 h-24 rounded-full bg-[#fff3e0] flex items-center justify-center text-[#ff5722] font-semibold text-lg group-hover:bg-[#ffe0b2] transition">Sabun</div>
                        <span class="absolute top-1 left-1 shopee-badge">-5%</span>
                        <span class="absolute top-1 right-1 shopee-free">Gratis Ongkir</span>
                        <button class="absolute bottom-1 right-1 p-1 rounded-full bg-white shadow hover:bg-[#fff3e0]">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-[#ff5722]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 21C12 21 4 13.5 4 8.5C4 5.5 6.5 3 9.5 3C11.24 3 12 4.5 12 4.5C12 4.5 12.76 3 14.5 3C17.5 3 20 5.5 20 8.5C20 13.5 12 21 12 21Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1 flex flex-col justify-between mt-2">
                        <div>
                            <div class="font-bold text-base truncate">Sabun Mandi</div>
                            <div class="text-xs text-gray-400 mt-1 truncate">Sabun wangi, lembut untuk kulit.</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="font-bold shopee-text text-lg">Rp 15.000</div>
                            <button class="add-to-cart bg-[#ff5722] text-white px-3 py-1 rounded-full font-semibold text-sm hover:bg-[#e64a19] transition">+ Keranjang</button>
                        </div>
                    </div>
                </div>
                <!-- Produk 3 -->
                <div class="card bg-white rounded-lg shadow-sm p-2 flex flex-col group border border-gray-100" data-id="4" data-name="Minyak Goreng" data-price="20000">
                    <div class="relative flex justify-center">
                        <div class="w-24 h-24 rounded-full bg-[#fff3e0] flex items-center justify-center text-[#ff5722] font-semibold text-lg group-hover:bg-[#ffe0b2] transition">Minyak</div>
                        <span class="absolute top-1 left-1 shopee-badge">-8%</span>
                        <span class="absolute top-1 right-1 shopee-free">Gratis Ongkir</span>
                        <button class="absolute bottom-1 right-1 p-1 rounded-full bg-white shadow hover:bg-[#fff3e0]">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-[#ff5722]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 21C12 21 4 13.5 4 8.5C4 5.5 6.5 3 9.5 3C11.24 3 12 4.5 12 4.5C12 4.5 12.76 3 14.5 3C17.5 3 20 5.5 20 8.5C20 13.5 12 21 12 21Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1 flex flex-col justify-between mt-2">
                        <div>
                            <div class="font-bold text-base truncate">Minyak Goreng</div>
                            <div class="text-xs text-gray-400 mt-1 truncate">Minyak goreng kualitas baik, cocok untuk keluarga.</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="font-bold shopee-text text-lg">Rp 20.000</div>
                            <button class="add-to-cart bg-[#ff5722] text-white px-3 py-1 rounded-full font-semibold text-sm hover:bg-[#e64a19] transition">+ Keranjang</button>
                        </div>
                    </div>
                </div>
                <!-- Produk 4 -->
                <div class="card bg-white rounded-lg shadow-sm p-2 flex flex-col group border border-gray-100" data-id="5" data-name="Beras 5kg" data-price="75000">
                    <div class="relative flex justify-center">
                        <div class="w-24 h-24 rounded-full bg-[#fff3e0] flex items-center justify-center text-[#ff5722] font-semibold text-lg group-hover:bg-[#ffe0b2] transition">Beras</div>
                        <span class="absolute top-1 left-1 shopee-badge">-12%</span>
                        <span class="absolute top-1 right-1 shopee-free">Gratis Ongkir</span>
                        <button class="absolute bottom-1 right-1 p-1 rounded-full bg-white shadow hover:bg-[#fff3e0]">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-[#ff5722]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 21C12 21 4 13.5 4 8.5C4 5.5 6.5 3 9.5 3C11.24 3 12 4.5 12 4.5C12 4.5 12.76 3 14.5 3C17.5 3 20 5.5 20 8.5C20 13.5 12 21 12 21Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1 flex flex-col justify-between mt-2">
                        <div>
                            <div class="font-bold text-base truncate">Beras 5kg</div>
                            <div class="text-xs text-gray-400 mt-1 truncate">Beras pulen, pilihan keluarga.</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="font-bold shopee-text text-lg">Rp 75.000</div>
                            <button class="add-to-cart bg-[#ff5722] text-white px-3 py-1 rounded-full font-semibold text-sm hover:bg-[#e64a19] transition">+ Keranjang</button>
                        </div>
                    </div>
                </div>
                <!-- Produk 5 -->
                <div class="card bg-white rounded-lg shadow-sm p-2 flex flex-col group border border-gray-100" data-id="6" data-name="Gula Pasir" data-price="12000">
                    <div class="relative flex justify-center">
                        <div class="w-24 h-24 rounded-full bg-[#fff3e0] flex items-center justify-center text-[#ff5722] font-semibold text-lg group-hover:bg-[#ffe0b2] transition">Gula</div>
                        <span class="absolute top-1 left-1 shopee-badge">-7%</span>
                        <span class="absolute top-1 right-1 shopee-free">Gratis Ongkir</span>
                        <button class="absolute bottom-1 right-1 p-1 rounded-full bg-white shadow hover:bg-[#fff3e0]">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-[#ff5722]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 21C12 21 4 13.5 4 8.5C4 5.5 6.5 3 9.5 3C11.24 3 12 4.5 12 4.5C12 4.5 12.76 3 14.5 3C17.5 3 20 5.5 20 8.5C20 13.5 12 21 12 21Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1 flex flex-col justify-between mt-2">
                        <div>
                            <div class="font-bold text-base truncate">Gula Pasir</div>
                            <div class="text-xs text-gray-400 mt-1 truncate">Gula pasir bersih dan manis sempurna.</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="font-bold shopee-text text-lg">Rp 12.000</div>
                            <button class="add-to-cart bg-[#ff5722] text-white px-3 py-1 rounded-full font-semibold text-sm hover:bg-[#e64a19] transition">+ Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Cart Drawer (Shopee style, bottom on mobile, right on desktop) -->
    <div id="cartPanel" class="fixed left-0 right-0 bottom-0 sm:right-4 sm:left-auto sm:bottom-4 sm:top-auto sm:w-96 w-full max-h-[70vh] bg-white rounded-t-2xl sm:rounded-xl shadow-2xl overflow-auto p-4 flex-col gap-3 z-50 hidden border border-gray-200">
        <div class="flex justify-between items-center mb-3">
            <strong class="text-gray-900">Keranjang Anda</strong>
            <button id="closeCart" class="btn btn-outline border border-gray-200 px-3 py-1 rounded font-semibold hover:bg-[#fff3e0] transition text-gray-700">Tutup</button>
        </div>
        <div id="cartItems" class="flex flex-col gap-2"></div>
        <div class="flex justify-between items-center font-bold border-t border-gray-200 pt-3 mt-3">
            <div>Total</div>
            <div id="cartTotal" class="shopee-text">Rp 0</div>
        </div>
        <div class="flex gap-2 mt-3">
            <button id="checkout" class="flex-1 bg-[#ff5722] text-white px-4 py-2 rounded font-semibold hover:bg-[#e64a19] transition">Checkout</button>
            <button id="clearCart" class="flex-1 border border-gray-200 px-4 py-2 rounded font-semibold hover:bg-[#fff3e0] transition text-gray-700">Bersihkan</button>
        </div>
    </div>

    <!-- Bottom Navigation (Shopee style, mobile only) -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 flex justify-around items-center py-1 z-40 sm:hidden">
        <a href="#" class="flex flex-col items-center text-[#ff5722] font-bold">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
            </svg>
            <span class="text-xs">Home</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M8 12h4M8 16h8"/>
            </svg>
            <span class="text-xs">Kategori</span>
        </a>
        <button id="openCart2" class="flex flex-col items-center text-gray-400 relative">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.35 2.7A1 1 0 007 17h10a1 1 0 00.95-.68L19 13M7 13V6a5 5 0 0110 0v7"/>
            </svg>
            <span class="text-xs">Keranjang</span>
            <span id="cartCount2" class="absolute -top-1 -right-2 bg-[#ff5722] text-white rounded-full px-2 text-xs hidden">0</span>
        </button>
        <a href="#" class="flex flex-col items-center text-gray-400">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4l3 3"/>
            </svg>
            <span class="text-xs">Notifikasi</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400">
            <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4m0 0V8m0 4h4m-4 0H8"/>
            </svg>
            <span class="text-xs">Akun</span>
        </a>
    </nav>

    <script>
        (function(){
            const formatRp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
            const cartKey = 'simple_shop_cart_v1';
            let cart = JSON.parse(localStorage.getItem(cartKey) || '{}');

            const cartCountEl = document.getElementById('cartCount');
            const cartCountEl2 = document.getElementById('cartCount2');
            const cartPanel = document.getElementById('cartPanel');
            const cartItemsEl = document.getElementById('cartItems');
            const cartTotalEl = document.getElementById('cartTotal');

            function save() {
                localStorage.setItem(cartKey, JSON.stringify(cart));
                renderCart();
            }

            function addToCart(id, name, price) {
                if (!cart[id]) cart[id] = { id, name, price: Number(price), qty: 0 };
                cart[id].qty += 1;
                save();
            }

            function removeFromCart(id) {
                delete cart[id];
                save();
            }

            function changeQty(id, delta) {
                if (!cart[id]) return;
                cart[id].qty = Math.max(0, cart[id].qty + delta);
                if (cart[id].qty === 0) removeFromCart(id);
                save();
            }

            function renderCart() {
                const items = Object.values(cart);
                const total = items.reduce((s,i)=> s + i.price * i.qty, 0);
                cartItemsEl.innerHTML = items.length ? items.map(i => `
                    <div class="flex justify-between items-center gap-3 bg-[#fff3e0] rounded-lg px-3 py-2">
                        <div class="flex-1">
                            <div class="font-bold text-gray-900">${escapeHtml(i.name)}</div>
                            <div class="text-xs text-gray-500">${i.qty} × ${formatRp(i.price)}</div>
                        </div>
                        <div class="flex flex-col gap-1 items-end">
                            <div class="flex gap-1">
                                <button data-id="${i.id}" class="btn btn-outline btn-decrease border border-gray-200 px-2 py-1 rounded hover:bg-[#ffe0b2] text-sm text-gray-700" aria-label="Kurangi">-</button>
                                <button data-id="${i.id}" class="btn btn-outline btn-increase border border-gray-200 px-2 py-1 rounded hover:bg-[#ffe0b2] text-sm text-gray-700" aria-label="Tambah">+</button>
                            </div>
                            <div class="font-bold shopee-text">${formatRp(i.qty * i.price)}</div>
                        </div>
                    </div>
                `).join('') : '<div class="text-xs text-gray-400">Keranjang kosong</div>';

                cartTotalEl.textContent = formatRp(total);
                if (items.length) {
                    cartCountEl.classList.remove('hidden');
                    cartCountEl.textContent = items.reduce((s,i)=> s + i.qty, 0);
                    cartCountEl2.classList.remove('hidden');
                    cartCountEl2.textContent = items.reduce((s,i)=> s + i.qty, 0);
                } else {
                    cartCountEl.classList.add('hidden');
                    cartCountEl2.classList.add('hidden');
                }

                // bind buttons
                Array.from(document.getElementsByClassName('btn-increase')).forEach(b=>{
                    b.onclick = () => { changeQty(b.dataset.id, 1); };
                });
                Array.from(document.getElementsByClassName('btn-decrease')).forEach(b=>{
                    b.onclick = () => { changeQty(b.dataset.id, -1); };
                });
            }

            function escapeHtml(str) {
                return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
            }

            // wire add buttons
            document.querySelectorAll('.add-to-cart').forEach(btn=>{
                btn.addEventListener('click', e=>{
                    const card = btn.closest('.card');
                    addToCart(card.dataset.id, card.dataset.name, card.dataset.price);
                    cartPanel.classList.remove('hidden');
                });
            });

            document.getElementById('openCart').addEventListener('click', ()=>{
                cartPanel.classList.remove('hidden');
            });
            document.getElementById('openCart2').addEventListener('click', ()=>{
                cartPanel.classList.remove('hidden');
            });
            document.getElementById('closeCart').addEventListener('click', ()=>{
                cartPanel.classList.add('hidden');
            });
            document.getElementById('clearCart').addEventListener('click', ()=>{
                cart = {};
                save();
            });
            document.getElementById('checkout').addEventListener('click', ()=>{
                alert('Checkout demo — implement backend untuk proses nyata.');
            });

            // search filter
            function doSearch(q) {
                q = q.trim().toLowerCase();
                document.querySelectorAll('.card').forEach(card=>{
                    const name = card.dataset.name.toLowerCase();
                    const desc = (card.querySelector('.text-gray-400')?.textContent || '').toLowerCase();
                    card.style.display = (!q || name.includes(q) || desc.includes(q)) ? '' : 'none';
                });
            }
            document.getElementById('search').addEventListener('input', e=>{
                doSearch(e.target.value);
            });
            document.getElementById('search-mobile').addEventListener('input', e=>{
                doSearch(e.target.value);
            });

            // initialize
            renderCart();
        })();
    </script>
</body>
</html>
