// Function to add product to the cart
document.querySelector('.normal').addEventListener('click', () => {
    // Check if the user is logged in by looking for a flag in localStorage
    const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';

    if (!isLoggedIn) {
        // If not logged in, show the alert and redirect to login page
        alert('You need to log in to add items to the cart. Redirecting to login page...');
        window.location.href = 'account.html'; // Adjust the path if needed
        return; // Prevent further code execution
    }

    // Get product details
    const productName = document.querySelector('.single-pro-details h4').textContent;
    const productPrice = document.querySelector('.single-pro-details h2').textContent;
    const quantity = document.querySelector('.single-pro-details input[type="number"]').value;
    const size = document.querySelector('.single-pro-details select').value;
    const imageSrc = document.querySelector('.single-pro-image img').src;

    // Check if the user has selected a size
    if (size === 'Select size (US mens)') {
        alert('Please select a size before adding to the cart.');
        return;
    }

    // Create a product object
    const product = {
        name: productName,
        price: productPrice,
        quantity: parseInt(quantity, 10),
        size: size,
        image: imageSrc, // Save the product image URL
    };

    // Get the existing cart from localStorage
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Check if the product already exists in the cart
    const existingProductIndex = cart.findIndex(
        (item) => item.name === product.name && item.size === product.size
    );

    if (existingProductIndex > -1) {
        // If the product already exists, update the quantity
        cart[existingProductIndex].quantity += product.quantity;
    } else {
        // Otherwise, add the new product to the cart
        cart.push(product);
    }

    // Save the updated cart back to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // Notify the user that the product was added to the cart
    alert(`${product.quantity} x ${product.name} (Size: ${product.size}) added to cart!`);
});
