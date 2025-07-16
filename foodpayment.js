document.addEventListener('DOMContentLoaded', () => {
    const payNowButton = document.getElementById('pay-now');
    const eTicketSection = document.getElementById('e-ticket');
    const bookingIdElement = document.getElementById('booking-id');
    const usernameElement = document.getElementById('ticket-username');
    const phoneElement = document.getElementById('ticket-phone');
    const matchdayElement = document.getElementById('ticket-matchday');
    const matchdateElement = document.getElementById('ticket-matchdate');
    const ticketItemsElement = document.getElementById('ticket-items');
    const ticketTotalElement = document.getElementById('ticket-total');

    let cart = JSON.parse(sessionStorage.getItem('cart') || '[]');
    let selectedMatchday = sessionStorage.getItem('selectedMatchday');
    let matchDates = { "1": "24th November", "2": "3rd December", "3": "20th December" };

	let amt = 0;
	cart.forEach(item => {
        amt += item.totalPrice;
     });
	const totalBox = document.getElementById('total-box');
	totalBox.value=amt;
    payNowButton.addEventListener('click', () => {
		const username = document.getElementById('username').value;
        const phone = document.getElementById('phone').value;
        const pin = document.getElementById('pin').value;
        const paymentMethod = document.getElementById('payment-method').value;

        if (!username || !phone || !pin || !paymentMethod) {
            alert('Please fill all details.');
            return;
        }

        const bookingId = document.getElementById('bid').value;
        
        // Display e-ticket
        eTicketSection.style.display = 'block';
        bookingIdElement.innerText = bookingId;
        usernameElement.innerText = username;
        phoneElement.innerText = phone;
        matchdayElement.innerText = `Matchday ${selectedMatchday}`;
        matchdateElement.innerText = matchDates[selectedMatchday];

        let total = 0;
		let food = '';
        ticketItemsElement.innerHTML = '';
        cart.forEach(item => {
            const li = document.createElement('li');
			food += (`${item.name}x${item.quantity}_`);
            li.innerText = `${item.name} x${item.quantity} - Rs. ${item.totalPrice.toFixed(2)}`;
            ticketItemsElement.appendChild(li);
            total += item.totalPrice;
        });
        ticketTotalElement.innerText = total.toFixed(2);
        alert(`insertServices.php?bid=${bookingId}&price=${Math.floor(total)}&food=${food}`);
		fetch(`insertServices.php?bid=${bookingId}&price=${Math.floor(total)}&food=${food}`)
		.then(response => {
			if (!response.ok) {
				alert("error");
				throw new Error(`NOT OK: ${response.statusText}`);
			}
			return response.json();
		})
		.then(data => {
			if (data.status === 'error') {
				console.error("Error from server:", data.message);
				if (data.error) console.error("SQL error:", data.error);
			} else {
				console.log("Success from server:", data.message);
				console.log("Inserted data details:", data);
			}
		})
		.catch(error => {
			console.error("Fetch error:", error.message);
		});
        alert(`Payment successful via ${paymentMethod}!`);
		
        // Clear cart and session storage
        sessionStorage.removeItem('cart');
        sessionStorage.removeItem('selectedMatchday');
    });
});
