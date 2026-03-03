@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-cart-check"></i> Point of Sale</h2>
    </div>
</div>

<div class="row">
    <!-- Left: Product Search & List -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Products</h5>
            </div>
            <div class="card-body">
                <!-- Search Box -->
                <div class="mb-3">
                    <input type="text" 
                           id="productSearch" 
                           class="form-control form-control-lg" 
                           placeholder="Search product by name...">
                </div>

                <!-- Product Results -->
                <div id="productResults" style="max-height: 500px; overflow-y: auto;">
                    <p class="text-muted text-center">Type to search products...</p>
                </div>
            </div>
        </div>

         <input type="text" 
       id="barcodeInput" 
       class="form-control" 
       placeholder="Scan barcode or search product..."
       autofocus>
    </div>

    <!-- Right: Cart & Checkout -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-basket"></i> Cart</h5>
            </div>
            <div class="card-body">
                <!-- Cart Items -->
                <div id="cartItems" style="max-height: 300px; overflow-y: auto; min-height: 200px;">
                    <p class="text-muted text-center">Cart is empty</p>
                </div>

                <hr>

<!-- Totals -->
<div class="mb-3">
    <div class="d-flex justify-content-between mb-2">
        <strong>Subtotal:</strong>
        <span id="subtotal">0 FCFA</span>
    </div>
    <div class="d-flex justify-content-between">
        <h5><strong>Total:</strong></h5>
        <h5 id="total">0 FCFA</h5>
    </div>
</div>

<!-- Payment Input -->
<div class="mb-3">
    <label class="form-label">Amount Paid (FCFA)</label>
    <input type="number" 
           id="amountPaid" 
           class="form-control form-control-lg" 
           placeholder="0" 
           step="1"
           min="0">
</div>

<!-- Balance/Change -->
<div class="mb-3">
    <div class="alert alert-info d-flex justify-content-between align-items-center">
        <strong>Change:</strong>
        <span id="balance" class="h5 mb-0">0 FCFA</span>
    </div>
</div>
                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <button id="checkoutBtn" 
                            class="btn btn-success btn-lg" 
                            disabled>
                        <i class="bi bi-check-circle"></i> Complete Sale
                    </button>
                    <button id="clearCartBtn" 
                            class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Clear Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


<script>
document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        this.form.submit();
    }
});
</script>



@push('scripts')
<script>
// POS System JavaScript with FCFA currency
let cart = [];

// Format number to FCFA
function formatCurrency(amount) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount) + ' FCFA';
}

// Search products
document.getElementById('productSearch').addEventListener('input', function(e) {
    const search = e.target.value;
    
    if (search.length < 2) {
        document.getElementById('productResults').innerHTML = 
            '<p class="text-muted text-center">Type to search products...</p>';
        return;
    }

    fetch("{{ route('pos.search') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ search: search })
    })
    .then(response => response.json())
    .then(products => {
        displayProducts(products);
    });
});

// Display product search results
function displayProducts(products) {
    const resultsDiv = document.getElementById('productResults');
    
    if (products.length === 0) {
        resultsDiv.innerHTML = '<p class="text-muted text-center">No products found</p>';
        return;
    }

    let html = '<div class="list-group">';
    products.forEach(product => {
        html += `
            <a href="#" class="list-group-item list-group-item-action" 
               onclick="addToCart(${product.id}, '${product.product_name}', ${product.price}, ${product.quantity_in_stock}); return false;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">${product.product_name}</h6>
                        <small class="text-muted">${product.category.name}</small>
                    </div>
                    <div class="text-end">
                        <div><strong>${formatCurrency(product.price)}</strong></div>
                        <small class="text-muted">Stock: ${product.quantity_in_stock}</small>
                    </div>
                </div>
            </a>
        `;
    });
    html += '</div>';
    
    resultsDiv.innerHTML = html;
}

// Add product to cart
function addToCart(id, name, price, stock) {
    const existingItem = cart.find(item => item.product_id === id);
    
    if (existingItem) {
        if (existingItem.quantity >= stock) {
            alert('Cannot add more. Stock limit reached!');
            return;
        }
        existingItem.quantity++;
    } else {
        cart.push({
            product_id: id,
            name: name,
            price: price,
            quantity: 1,
            stock: stock
        });
    }
    
    updateCart();
}

// Update cart display
function updateCart() {
    const cartDiv = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartDiv.innerHTML = '<p class="text-muted text-center">Cart is empty</p>';
        document.getElementById('checkoutBtn').disabled = true;
        updateTotals();
        return;
    }

    let html = '<div class="list-group">';
    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        html += `
            <div class="list-group-item">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="mb-1">${item.name}</h6>
                        <small class="text-muted">${formatCurrency(item.price)} each</small>
                    </div>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" onclick="decreaseQuantity(${index})">
                            <i class="bi bi-dash"></i>
                        </button>
                        <button class="btn btn-outline-secondary" disabled>${item.quantity}</button>
                        <button class="btn btn-outline-secondary" onclick="increaseQuantity(${index})">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <strong>${formatCurrency(subtotal)}</strong>
                </div>
            </div>
        `;
    });
    html += '</div>';
    
    cartDiv.innerHTML = html;
    document.getElementById('checkoutBtn').disabled = false;
    updateTotals();
}

// Increase quantity
function increaseQuantity(index) {
    if (cart[index].quantity >= cart[index].stock) {
        alert('Cannot add more. Stock limit reached!');
        return;
    }
    cart[index].quantity++;
    updateCart();
}

// Decrease quantity
function decreaseQuantity(index) {
    if (cart[index].quantity > 1) {
        cart[index].quantity--;
        updateCart();
    } else {
        removeFromCart(index);
    }
}

// Remove item from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    updateCart();
}

// Clear cart
document.getElementById('clearCartBtn').addEventListener('click', function() {
    if (confirm('Are you sure you want to clear the cart?')) {
        cart = [];
        updateCart();
        document.getElementById('amountPaid').value = '';
        document.getElementById('balance').textContent = '0 FCFA';
    }
});

// Update totals
function updateTotals() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('subtotal').textContent = formatCurrency(total);
    document.getElementById('total').textContent = formatCurrency(total);
    calculateBalance();
}

// Calculate balance/change
document.getElementById('amountPaid').addEventListener('input', calculateBalance);

function calculateBalance() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const balance = paid - total;
    
    const balanceElement = document.getElementById('balance');
    balanceElement.textContent = formatCurrency(balance);
    
    if (balance < 0) {
        balanceElement.classList.add('text-danger');
        balanceElement.classList.remove('text-success');
    } else {
        balanceElement.classList.add('text-success');
        balanceElement.classList.remove('text-danger');
    }
}

// Checkout
document.getElementById('checkoutBtn').addEventListener('click', function() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;

    if (amountPaid < total) {
        alert('Amount paid is less than total amount!');
        return;
    }

    if (!confirm('Complete this sale?')) {
        return;
    }

    this.disabled = true;

    fetch("{{ route('pos.checkout') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            cart: cart,
            total_amount: total,
            amount_paid: amountPaid
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = "{{ url('/pos/receipt') }}/" + data.sale_id;
        } else {
            alert(data.message);
            this.disabled = false;
        }
    })
    .catch(error => {
        alert('Error processing sale');
        this.disabled = false;
    });
});
</script>
@endpush