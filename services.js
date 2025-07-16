var selectedMatchday = null;
var cart = [];
document.addEventListener('DOMContentLoaded', () => {
	const matchdayButtons = document.querySelectorAll('.matchday-button');
    const menuItems = document.querySelectorAll('.food-item');
    const cartItemsContainer = document.getElementById('cart-items');
    const totalPriceElement = document.getElementById('total-price');
    const checkoutButton = document.getElementById('checkout');
 // Handle matchday selection
    matchdayButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Set selectedMatchday to the clicked matchday
            selectedMatchday = button.getAttribute('data-matchday');

            // Highlight the selected button
            matchdayButtons.forEach(btn => btn.classList.remove('selected'));
            button.classList.add('selected');

            // Optionally, update the menu based on selectedMatchday if needed
            console.log(`Selected Matchday: ${selectedMatchday}`);
        });
    });
	
	
    // Handle adding items to cart with or without veg/non-veg options
    menuItems.forEach(item => {
        const button = item.querySelector('.add-to-cart');
        button.addEventListener('click', () => {
            const foodName = item.querySelector('h3').innerText;
            const selectedOption = item.querySelector('input[type="radio"]:checked');
            const foodPrice = parseFloat(selectedOption.getAttribute('data-price'));
            const itemName = `${foodName}(${selectedOption.value})`;
            addToCart(itemName, foodPrice);
        });
    });

    // Add item to cart
    function addToCart(name, price) {
        const existingItem = cart.find(item => item.name === name);
        if (existingItem) {
            existingItem.quantity += 1;
            existingItem.totalPrice += price;
        } else {
            cart.push({ name, price, quantity: 1, totalPrice: price });
        }
        updateCart();
    }

    // Update the cart UI
    function updateCart() {
        cartItemsContainer.innerHTML = '';
        let total = 0;
        cart.forEach((item, index) => {
            const li = document.createElement('li');
            li.innerHTML = `${item.name} x${item.quantity} - Rs. ${item.totalPrice.toFixed(2)} <button class="remove-item" data-index="${index}">Remove</button>`;
            cartItemsContainer.appendChild(li);
            total += item.totalPrice;
        });
        totalPriceElement.innerText = `Total: Rs. ${total.toFixed(2)}`;
        addRemoveEventListeners();
    }

    // Add event listeners to remove buttons
    function addRemoveEventListeners() {
        const removeButtons = document.querySelectorAll('.remove-item');
        removeButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const index = e.target.getAttribute('data-index');
                removeFromCart(index);
            });
        });
    }

    // Remove item from cart
    function removeFromCart(index) {
        cart.splice(index, 1);
        updateCart();
    }

    // Checkout button handler
    checkoutButton.addEventListener('click', () => {
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }
        alert('Checkout successful!');
        cart.length = 0;
        updateCart();
    });
});
const checkoutButton = document.getElementById('checkout');
// Save cart and matchday data to session storage on checkout
checkoutButton.addEventListener('click', () => {
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
	if(selectedMatchday==null){
		alert("Please select a matchday!");
		return;
	}
	sessionStorage.setItem('cart', JSON.stringify(cart));
	sessionStorage.setItem('selectedMatchday', selectedMatchday);
	window.location.href = 'foodpayment.html';
	
});
