{{-- resources/views/product_out/panel.blade.php --}}
@extends('layouts.master')

@section('top')
{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body { background: #f4f6fa; }

/* SEARCH BAR FIX */
.products-panel .input-group {
    margin-bottom: 20px;   /* space below search */
}

.products-panel .mb-3 {
    position: relative;
    z-index: 2;            /* keep search above cards */
}

#items-grid {
    margin-top: 10px;
}

/* =========================
   PRODUCTS PANEL LAYOUT
   ========================= */
.products-panel {
    display: flex;
    flex-direction: column;
    flex: 1;
}


/* grid grows, pagination sticks to bottom */
#items-grid {
    flex: 1 1 auto;
}
.order-card > .row {
    flex: 1;
    display: flex;
}

#items-grid {
    flex: 1 1 auto;
}

.grid-pagination {
    margin-top: auto;
    padding-top: 20px;
}

/* pagination always at bottom */
.grid-pagination {
    margin-top: auto;
    padding-top: 20px;
}
/* Make the main white panel tall */
.order-card {
    min-height: calc(100vh - 160px); /* adjust if needed */
    display: flex;
}

.order-card {
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.07);
    background: #fff;
    padding: 20px;
    margin-top: 20px;
}

.item-card {
    display: flex;
    flex-direction: column;
}

.item-card .card-body {
    flex-grow: 1;
}

/* FIX PRODUCT GRID MISALIGNMENT */
#items-grid {
    display: flex;
    flex-wrap: wrap;
}

.product-col {
    display: flex;
}

.product-col > .item-card {
    width: 100%;
}


/* =========================
   ITEM CARDS
   ========================= */
.item-card { 
    cursor: pointer; 
    border-radius: 10px; 
    overflow: hidden; 
    position: relative; 
}

.item-card img { 
    height:120px; 
    object-fit:cover; 
    width:100%; 
    display:block; 
}

.item-card.fifo-locked { opacity: 0.55; }

.item-card.fifo-locked::after {
    content: "UNAVAILABLE";
    position: absolute;
    top: 8px;
    right: 8px;
    background: #facc15;
    color: #000;
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 4px;
    font-weight: 600;
}

/* =========================
   CART SIDEBAR
   ========================= */
.cart-sidebar {
    position: sticky;
    top: 20px;
    font-size: 16px;
}

.cart-item {
    border-bottom: 1px dashed #eee;
    padding: 10px 0;
}

/* =========================
   CART TEXT SIZES (BIG)
   ========================= */
.cart-sidebar h4 {
    font-size: 20px;
    font-weight: 800;
}

.cart-sidebar .d-flex > div {
    font-size: 18px;
}

#cart-subtotal,
#cart-tax {
    font-size: 18px;
}

#cart-total {
    font-size: 26px;
    font-weight: 900;
}

#cart-change {
    margin-top: 10px;
    font-size: 20px;
    font-weight: 800;
}

/* =========================
   🔥 BIGGER FORM FIELDS FIX
   ========================= */
.cart-sidebar label {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
}

/* MAKE SELECT & INPUT TALLER */
.cart-sidebar select,
.cart-sidebar input {
    height: 52px !important;          /* 🔑 KEY FIX */
    font-size: 18px !important;       /* readable */
    padding: 10px 14px !important;
    line-height: 1.4 !important;
    color: #111 !important;
    background-color: #fff !important;
    border: 1.5px solid #cbd5e1;
}

/* FORCE SELECT TEXT TO SHOW */
.cart-sidebar select {
    -webkit-text-fill-color: #111 !important;
}

/* OPTIONS INSIDE DROPDOWN */
.cart-sidebar select option {
    color: #111 !important;
    font-size: 16px;
}

/* PLACEHOLDER */
.cart-sidebar select option[value=""] {
    color: #6b7280 !important;
}

/* =========================
   CHECKOUT BUTTON (UNCHANGED)
   ========================= */
.checkout-row {
    display:flex;
    justify-content:flex-end;
    margin-top:14px;
}

.btn-checkout {
    font-size: 18px;
    padding: 14px 36px;
    font-weight: 800;
    border-radius: 8px;
}

/* =========================
   VALIDATION
   ========================= */
.input-error {
    border: 2px solid #dc2626 !important;
    background: #fef2f2;
}

.payment-error {
    color: #dc2626;
    font-size: 0.9rem;
    margin-top: 6px;
    display: none;
}

/* =========================
   SWEETALERT
   ========================= */
.swal2-large-popup {
    font-size: 1.05rem;
    padding: 2.2rem;
}

.swal2-large-title {
    font-size: 1.6rem !important;
}

.swal2-qmark {
    font-size: 72px;
    color: #3b82f6;
    text-align: center;
}

/* MOBILE */
@media (max-width: 767px) {
    .cart-sidebar select,
    .cart-sidebar input {
        height: 48px !important;
        font-size: 16px !important;
    }
}
</style>
@endsection

            @section('content')
            <div class="order-card">
                <div class="row">
                    <div class="col-md-9 products-panel">
                        {{-- Search input with button in same control (Bootstrap 3 compatible .input-group-btn) --}}
                        <div class="mb-3">
                            <div class="input-group">
                                <input id="order-search" class="form-control" placeholder="Search item..." value="{{ request('q') }}">
                                <span class="input-group-btn">
                                    <button id="search-btn" class="btn btn-default" type="button">Search</button>
                                </span>
                            </div>
                        </div>

                        <div class="row" id="items-grid">

                @php $hasAny = false; @endphp

                @foreach($inventories as $inv)
                    @if($inv->quantity > 0)
                        @php $hasAny = true; @endphp

                        @php
                            // compute image URL safely (works for full URLs, absolute paths, or stored paths)
                            $img = $inv->image ?? null;
                            if ($img) {
                                if (preg_match('/^https?:\\/\\//i', $img)) {
                                    $imgUrl = $img;
                                } elseif (strpos($img, '/') === 0) {
                                    $imgUrl = $img;
                                } else {
                                    $imgUrl = \Illuminate\Support\Facades\Storage::url($img);
                                }
                            } else {
                                $imgUrl = asset('images/no-image.png');
                            }
                        @endphp

                        <div class="col-xs-6 col-sm-4 col-md-3 product-col">

                            <div class="card item-card {{ !$inv->is_available ? 'fifo-locked' : '' }}" 
                                data-id="{{ $inv->id }}" 
                                data-name="{{ $inv->name }}" 
                                data-price="{{ $inv->selling_price }}" 
                                data-stock="{{ $inv->quantity }}">
                                
                                <img src="{{ $imgUrl }}" alt="{{ $inv->name }}" class="card-img-top">
                                
                                <div class="card-body p-2">
                                    <h6 class="mb-1">{{ $inv->name }}</h6>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">₱{{ number_format($inv->selling_price,2) }}</small>
                                        @if($inv->is_available)
    <button class="btn btn-sm btn-primary btn-add-to-cart">Add</button>
@else
    <button class="btn btn-sm btn-secondary" disabled>
        Unavailable
    </button>
    <div class="small text-warning mt-1">
        Available after earlier stock is sold
    </div>
@endif

                                    </div>

                                    <div class="small text-muted mt-1">Stock: {{ $inv->quantity }}</div>
                                </div>

                            </div>
                        </div>
                    @endif
                @endforeach

                @if(!$hasAny)
                    <div class="col-12">
                        <div class="text-muted">No items found.</div>
                    </div>
                @endif
            </div>
            


            {{-- Pagination controls --}}
<div class="grid-pagination mt-4">
    @php
        $current = $inventories->currentPage();
        $last = $inventories->lastPage();
        $prevUrl = $inventories->previousPageUrl();
        $nextUrl = $inventories->nextPageUrl();
        $qs = request()->except('page');
        $query = count($qs) ? '&'.http_build_query($qs) : '';
    @endphp

    <div class="text-center" style="margin-top:30px;">
    <ul class="pagination pagination-sm" style="margin:0;">
        {{-- First --}}
        <li class="{{ $inventories->onFirstPage() ? 'disabled' : '' }}">
            <a href="{{ $inventories->url(1) }}">First</a>
        </li>

        {{-- Prev --}}
        <li class="{{ $inventories->onFirstPage() ? 'disabled' : '' }}">
            <a href="{{ $inventories->previousPageUrl() ?: '#' }}">Prev</a>
        </li>

        {{-- Page info --}}
        <li class="active">
            <span>
                Page {{ $inventories->currentPage() }} of {{ $inventories->lastPage() }}
            </span>
        </li>

        {{-- Next --}}
        <li class="{{ $inventories->hasMorePages() ? '' : 'disabled' }}">
            <a href="{{ $inventories->nextPageUrl() ?: '#' }}">Next</a>
        </li>

        {{-- Last --}}
        <li class="{{ $inventories->currentPage() == $inventories->lastPage() ? 'disabled' : '' }}">
            <a href="{{ $inventories->url($inventories->lastPage()) }}">Last</a>
        </li>
    </ul>
</div>

</div>
        </div>

        <div class="col-md-3">
            <div class="card cart-sidebar">
                <div class="card-body">
                    <h4 class="card-title">Cart</h4>

                    <div id="cart-items" style="max-height:300px; overflow:auto;"></div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <div>Subtotal</div><div id="cart-subtotal">₱0.00</div>
                    </div>
                    {{-- Note: tax displayed only as informational. If you are non-VAT, remove this section in future --}}
                    <div class="d-flex justify-content-between">
                        <div>Tax (12%)</div><div id="cart-tax">₱0.00</div>
                    </div>
                    <div class="d-flex justify-content-between fw-bold">
                        <div>Total</div><div id="cart-total">₱0.00</div>
                    </div>

                    <hr>

                    <div class="mb-2">
                        <label>Customer</label>
                        {{-- Only customers from DB will be listed --}}
                        <select id="cart-customer" class="form-control" required>
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Payment Type</label>
                        <select id="cart-payment-type" class="form-control" required>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="Transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Amount Paid</label>
                        <input id="cart-amount-paid" type="number" step="0.01" min="0" class="form-control" placeholder="0.00" required>
                        <!-- live change display -->
                        <div id="cart-change" class="fw-bold">Change: ₱0.00</div>
<div id="payment-error" class="payment-error">
    Amount paid is not enough.
</div>


                    <div class="checkout-row">
                        <button id="checkout-btn" class="btn btn-success btn-checkout">Checkout</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bot')
<script>
(function(){
    const format = v => Number(v).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
    let cart = JSON.parse(localStorage.getItem('pos_cart') || '[]');

    // ---------------------------
    //  RENDER CART (TAX-INCLUSIVE)
    // ---------------------------
    function renderCart(){
        let gross = 0; // gross total (prices shown already include VAT)
        const list = document.getElementById('cart-items');
        list.innerHTML = '';

        if (cart.length === 0) {
            list.innerHTML = '<div class="text-muted">Cart is empty</div>';
        } else {
            cart.forEach((it, idx) => {
                gross += it.price * it.qty;

                const div = document.createElement('div');
                div.className = 'cart-item d-flex align-items-center';
                div.innerHTML = `
                    <div class="flex-grow-1">
                        <div class="fw-semibold">${escapeHtml(it.name)}</div>
                        <div class="small text-muted">
                            ₱${format(it.price)} x ${it.qty} = ₱${format(it.price * it.qty)}
                        </div>
                    </div>
                    <div class="ms-2">
                        <button data-idx="${idx}" class="btn btn-sm btn-outline-secondary btn-decr">-</button>
                        <button data-idx="${idx}" class="btn btn-sm btn-outline-secondary btn-incr">+</button>
                        <button data-idx="${idx}" class="btn btn-sm btn-danger btn-remove">×</button>
                    </div>
                `;
                list.appendChild(div);
            });
        }

        // --- TAX-INCLUSIVE MATH ---
        // net = gross / 1.12
        // tax = gross - net
        // total = gross
        const net = +(gross / 1.12).toFixed(2);
        const tax = +(gross - net).toFixed(2);
        const total = +gross.toFixed(2);

        document.getElementById('cart-subtotal').innerText = '₱' + format(net);
        document.getElementById('cart-tax').innerText = '₱' + format(tax);
        document.getElementById('cart-total').innerText = '₱' + format(total);

        updateLiveChange(total);

        localStorage.setItem('pos_cart', JSON.stringify(cart));


        document.querySelectorAll('.btn-decr').forEach(b => b.onclick = () => {
            const i = +b.dataset.idx;
            if (cart[i].qty > 1) cart[i].qty--;
            else cart.splice(i, 1);
            renderCart();
        });

        document.querySelectorAll('.btn-incr').forEach(b => b.onclick = () => {
            const i = +b.dataset.idx;
            cart[i].qty++;
            renderCart();
        });

        document.querySelectorAll('.btn-remove').forEach(b => b.onclick = () => {
            const i = +b.dataset.idx;
            cart.splice(i, 1);
            renderCart();
        });
    }

    // -----------------------------
    //  LIVE CHANGE CALCULATION
    // -----------------------------
    function updateLiveChange(currentTotal) {
        const amountPaidRaw = document.getElementById('cart-amount-paid').value;
        const amountPaid = amountPaidRaw === '' ? null : Number(amountPaidRaw);
        let changeText = 'Change: ₱0.00';

        if (amountPaid !== null) {
            const change = +(amountPaid - currentTotal).toFixed(2);
            changeText = 'Change: ₱' + format(change);
        }

        document.getElementById('cart-change').innerText = changeText;
    }

    const amountInput = document.getElementById('cart-amount-paid');
    if (amountInput) {
        amountInput.addEventListener('input', function(){
            const totalText = document.getElementById('cart-total')
                                .innerText.replace(/[^0-9.\-]/g,'') || '0';
            const totalVal = Number(totalText) || 0;
            updateLiveChange(totalVal);
        });
    amountInput.addEventListener('blur', function () {
        if (this.value !== '') {
            this.value = Number(this.value).toFixed(2);
        }
    });
}

    // -----------------------------
    //  ADD TO CART
    // -----------------------------
    document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(e){
            const card = e.target.closest('.item-card');
            const id = card.dataset.id,
                  name = card.dataset.name,
                  price = parseFloat(card.dataset.price || 0),
                  stock = parseInt(card.dataset.stock || 0);

            const existing = cart.find(c => c.id == id);

            if (existing) {
                if (existing.qty < stock) existing.qty++;
                else {
                    highlightCardOutOfStock(id, 'No more stock');
                    Swal.fire({ icon: 'warning', title: 'No more stock', text: `${name} has no more available stock.` });
                }
            } else {
                cart.push({ id, name, price, qty: 1, stock });
            }
            renderCart();
        });
    });

    // -----------------------------
    //  SEARCH
    // -----------------------------
    const searchBtn = document.getElementById('search-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function(){
            const q = document.getElementById('order-search').value.trim();
            const url = q ? ('?q=' + encodeURIComponent(q)) : '';
            window.location = '{{ url()->current() }}' + url;
        });

        document.getElementById('order-search').addEventListener('keydown', function(e){
            if (e.key === 'Enter') { e.preventDefault(); searchBtn.click(); }
        });
    }

    // -------------------------------------
    //  Highlight out of stock in grid
    // -------------------------------------
    function highlightCardOutOfStock(id, reason){
        const card = document.querySelector(`.item-card[data-id='${id}']`);
        if (!card) return;

        card.classList.add('out-of-stock');
        card.setAttribute('data-fail-reason', reason);

        if (!card.querySelector('.fail-reason')) {
            const badge = document.createElement('div');
            badge.className = 'fail-reason';
            badge.style.position = 'absolute';
            badge.style.left = '8px';
            badge.style.top = '8px';
            badge.style.background = 'rgba(255,255,255,0.92)';
            badge.style.padding = '6px';
            badge.style.borderRadius = '6px';
            badge.style.color = '#b91c1c';
            badge.style.fontSize = '0.8rem';
            badge.innerText = reason;
            card.appendChild(badge);
        }
    }

    // -------------------------------------
    //  CHECKOUT HANDLER (UPDATED TAX LOGIC + CONFIRM)
    // -------------------------------------
    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', async function () {

            if (cart.length === 0) {
                Swal.fire({
                    title: '<div class="swal2-qmark">?</div><div style="font-size:1.2rem">Cart is empty</div>',
                    html: '<div style="margin-top:8px">Add items before checkout.</div>',
                    width: 480,
                    confirmButtonText: 'OK',
                    customClass: { popup: 'swal2-large-popup' }
                });
                return;
            }

            const customerId = document.getElementById('cart-customer').value || null;
            const paymentType = document.getElementById('cart-payment-type').value || null;
            const amountPaidRaw = document.getElementById('cart-amount-paid').value;
            const amountPaid = amountPaidRaw === '' ? null : Number(amountPaidRaw);

            if (!customerId) {
                Swal.fire({ icon: 'warning', title: 'Select customer', text: 'Please select a customer before checkout.' });
                return;
            }
            if (!paymentType) {
                Swal.fire({ icon: 'warning', title: 'Select payment type', text: 'Please select a payment type before checkout.' });
                return;
            }
            if (amountPaid === null || isNaN(amountPaid)) {
                Swal.fire({ icon: 'warning', title: 'Enter amount paid', text: 'Please enter the amount paid before checkout.' });
                return;
            }

            // TAX-INCLUSIVE COMPUTATION
            let gross = 0;
            cart.forEach(i => gross += i.price * i.qty);

            const net = +(gross / 1.12).toFixed(2);
            const tax = +(gross - net).toFixed(2);
            const grandTotal = +gross.toFixed(2);

            // If amountPaid < total show a warning confirm
            if (amountPaid < grandTotal) {
    document.getElementById('cart-amount-paid').classList.add('input-error');
    document.getElementById('payment-error').style.display = 'block';

    Swal.fire({
        icon: 'error',
        title: 'Insufficient Payment',
        text: 'Amount paid is less than the total amount.',
        confirmButtonText: 'OK'
    });

    return; // STOP checkout completely
}

            const change = +(amountPaid - grandTotal).toFixed(2);

            // ----- BIG CONFIRMATION POPUP -----
            const confirmHtml = `
                <div style="text-align:center">
                    <div class="swal2-qmark">?</div>
                    <div style="font-size:1.05rem; margin-top:6px;"><strong>${cart.length} item(s)</strong></div>
                    <div style="margin-top:6px;">Subtotal: <strong>₱${format(net)}</strong></div>
                    <div style="margin-top:6px;">Tax (12%): <strong>₱${format(tax)}</strong></div>
                    <div style="margin-top:6px;">Total: <strong>₱${format(grandTotal)}</strong></div>
                    <div style="margin-top:6px;">Paid: <strong>₱${format(amountPaid)}</strong></div>
                    <div style="margin-top:6px;">Change: <strong>₱${format(change)}</strong></div>
                </div>
            `;

            const confirm = await Swal.fire({
                title: 'Confirm Checkout',
                html: confirmHtml,
                width: 680,
                customClass: { popup: 'swal2-large-popup', title: 'swal2-large-title' },
                showCancelButton: true,
                confirmButtonText: 'Place Order',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false
            });

            if (!confirm.isConfirmed) return;

            // proceed to place orders
            checkoutBtn.disabled = true;
            checkoutBtn.innerText = 'Processing...';

            // clear previous highlights
            document.querySelectorAll('.item-card.out-of-stock, .cart-item.out-of-stock').forEach(el => {
                el.classList.remove('out-of-stock');
                const fr = el.querySelector('.fail-reason'); if (fr) fr.remove();
                el.removeAttribute('data-fail-reason');
            });

            const form = new FormData();
form.append('customer_id', customerId);
form.append('payment_type', paymentType);
form.append('amount_paid', amountPaid);
form.append('date', new Date().toISOString().slice(0,10));
form.append('items', JSON.stringify(cart)); // ✅ THIS IS THE KEY

try {
    const res = await fetch("{{ route('product-out.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        },
        body: form
    });

    const body = await res.json();

    if (!res.ok) {
        throw new Error(body.message || 'Checkout failed');
    }

    Swal.fire({
        icon: 'success',
        title: 'Checkout Successful 🎉',
        html: `
            <div style="font-size:1.1rem; margin-top:10px; text-align:center;">
                <div><strong>Total:</strong> ₱${format(grandTotal)}</div>
                <div><strong>Paid:</strong> ₱${format(amountPaid)}</div>
                <div style="margin-top:6px; font-size:1.25rem; color:#198754;">
                    <strong>Change: ₱${format(change)}</strong>
                </div>
            </div>
        `,
        width: 520,
        confirmButtonText: 'OK',
        allowOutsideClick: false
    });

    cart = [];
    renderCart();
    localStorage.removeItem('pos_cart');


    setTimeout(() => location.reload(), 1200);

} catch (err) {
    Swal.fire({
        icon: 'error',
        title: 'Checkout Failed',
        text: err.message
    });
}

checkoutBtn.disabled = false;
checkoutBtn.innerText = 'Checkout';


            const failed = responses.filter(r => !r.ok);
            const succeeded = responses.filter(r => r.ok);

            // prepare result HTML
            let htmlList = '<div style="text-align:left;">';
            if (succeeded.length) {
                htmlList += '<div style="margin-bottom:8px;"><strong style="color:#198754">Succeeded:</strong><ul>';
                succeeded.forEach(s => {
                    htmlList += `<li>${escapeHtml(s.item.name)} — qty ${s.item.qty}</li>`;
                });
                htmlList += '</ul></div>';
            }

            if (failed.length) {
                htmlList += '<div><strong style="color:#c92a2a">Failed:</strong><ul>';
                failed.forEach(f => {
                    const reasonText = f.reason ? escapeHtml(f.reason) : 'Unknown';
                    htmlList += `<li>${escapeHtml(f.item.name)} — qty ${f.item.qty} — <em>${reasonText}</em></li>`;

                    // mark cart item
                    const cartRows = document.querySelectorAll('#cart-items .cart-item');
                    for (let r=0;r<cartRows.length;r++){
                      const el = cartRows[r];
                      if (el.textContent.includes(f.item.name)) {
                        el.classList.add('out-of-stock');
                        el.setAttribute('data-fail-reason', reasonText);
                        if (!el.querySelector('.fail-reason')) {
                          const sp = document.createElement('div');
                          sp.className = 'fail-reason';
                          sp.innerText = reasonText;
                          el.appendChild(sp);
                        }
                        break;
                      }
                    }

                    // mark inventory card in grid
                    const gridCard = document.querySelector(`.item-card[data-id='${f.item.id}']`);
                    if (gridCard) {
                        gridCard.classList.add('out-of-stock');
                        gridCard.setAttribute('data-fail-reason', reasonText);
                        if (!gridCard.querySelector('.fail-reason')) {
                            const badge = document.createElement('div');
                            badge.className = 'fail-reason';
                            badge.style.position = 'absolute';
                            badge.style.left = '8px';
                            badge.style.top = '8px';
                            badge.style.background = 'rgba(255,255,255,0.92)';
                            badge.style.padding = '6px';
                            badge.style.borderRadius = '6px';
                            badge.style.color = '#b91c1c';
                            badge.style.fontSize = '0.8rem';
                            badge.innerText = reasonText;
                            gridCard.appendChild(badge);
                        }
                    }
                });
                htmlList += '</ul></div>';
            }
            htmlList += '</div>';

            // show results
            if (failed.length) {
                Swal.fire({
                    title: `${failed.length} item(s) failed, ${succeeded.length} succeeded`,
                    html: htmlList,
                    icon: 'error',
                    width: 700,
                    confirmButtonText: 'OK',
                });
                // do not reload in case of failures
            } else {
                // If we have computed change, show it in a short success toast
                let afterMsg = '';
                if (change !== null) {
                    afterMsg = `Change: ₱${format(change)} — `;
                }
                Swal.fire({
    icon: 'success',
    title: 'Checkout Successful 🎉',
    html: `
        <div style="font-size:1.1rem; margin-top:10px; text-align:center;">
            <div><strong>Total:</strong> ₱${format(grandTotal)}</div>
            <div><strong>Paid:</strong> ₱${format(amountPaid)}</div>
            <div style="margin-top:6px; font-size:1.25rem; color:#198754;">
                <strong>Change: ₱${format(change)}</strong>
            </div>
        </div>
    `,
    width: 520,
    confirmButtonText: 'OK',
    allowOutsideClick: false,
    customClass: {
        popup: 'swal2-large-popup',
        title: 'swal2-large-title'
    }
});


                // Clear cart and re-render briefly, then refresh (so the UI stays consistent with server)
                cart = [];
                renderCart();
                localStorage.removeItem('pos_cart');


                // reload page after a short delay (wait for toast)
                setTimeout(() => { location.reload(); }, 1500 + 300);
            }

            checkoutBtn.disabled = false;
            checkoutBtn.innerText = 'Checkout';
        });
    }

    // initial render
    renderCart();

    function escapeHtml(str) {
        if (!str && str !== 0) return '';
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

})();
</script>
@endsection

