document.addEventListener("DOMContentLoaded", function () {
    console.log("Fetching food items..."); // Debugging statement
    fetch('fetch_food_items.php')
        .then(response => {
            console.log("Response received:", response); // Log the response object
            // Check if the response is OK (status code 200)
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json(); // Parse the JSON from the response
        })
        .then(data => {
            console.log("Data received:", data); // Log the parsed data
            const container = document.getElementById('food-items-container');
            // Check if the response is an array
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(item => {
                    const foodItemDiv = document.createElement('div');
                    foodItemDiv.className = 'food-item';
                    foodItemDiv.innerHTML = `
                        <h3>${item.name}</h3>
                        <p>${item.description}</p>
                        <p>Price: $${item.price}</p>
                        <img src="${item.image}" alt="${item.name}" style="width: 100px; height: auto;">
                        <button onclick="addToCart(${item.id})">Add to Cart</button>
                    `;
                    container.appendChild(foodItemDiv);
                });
            } else {
                container.innerHTML = '<p>No food items available.</p>';
            }
        })
        .catch(error => {
            console.error('Error fetching food items:', error); // Log the error
            const container = document.getElementById('food-items-container');
            container.innerHTML = '<p>Error loading food items. Please try again later.</p>';
        });
});

// Function to add items to the cart
function addToCart(itemId) {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ itemId: itemId })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Item ${itemId} added to cart!`);
            } else {
                alert('Failed to add item to cart.');
            }
        })
        .catch(error => console.error('Error adding item to cart:', error));
}