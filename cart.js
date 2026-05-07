// Function to load cart items
function loadCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartTable = document.querySelector('table tbody');
    let total = 0;

    cartTable.innerHTML = ''; // Clear the table

    cart.forEach((product, index) => {
        const subtotal = parseFloat(product.price.replace('$', '')) * product.quantity;
        total += subtotal;

        const row = `
            <tr>
                <td>
                    <div class="cart-info">
                        <img src="${product.image}" alt="${product.name}"> <!-- Use product-specific image -->
                        <div>
                            <p>${product.name} (Size: ${product.size})</p>
                            <small>Price: ${product.price}</small><br>
                            <a href="#" onclick="removeItem(${index})">Remove</a>
                        </div>
                    </div>
                </td>
                <td><input type="number" value="${product.quantity}" min="1" onchange="updateQuantity(${index}, this.value)"></td>
                <td>$${subtotal.toFixed(2)}</td>
            </tr>
        `;
        cartTable.innerHTML += row;
    });

    document.querySelector('.subtotal table').innerHTML = `
        <tr>
            <td>Cart subtotal</td>
            <td>$${total.toFixed(2)}</td>
        </tr>
        <tr>
            <td>Shipping</td>
            <td>Free</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td><strong>$${total.toFixed(2)}</strong></td>
        </tr>
    `;
}

// Function to remove an item
function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1); // Remove item at the given index
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart(); // Reload the cart
}

// Function to update item quantity
function updateQuantity(index, quantity) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (quantity < 1) {
        removeItem(index);
    } else {
        cart[index].quantity = parseInt(quantity, 10);
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCart(); // Reload the cart
    }
}

// Load cart on page load
document.addEventListener('DOMContentLoaded', loadCart);
