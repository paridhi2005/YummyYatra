// JavaScript source code
const messages = [
    "Welcome to our store!",
    "Get 20% off on your first order!",
    "Free shipping on orders above ?999!",
    "New arrivals just dropped! Check them out!"
];

let index = 0;
//const announcementText = document.getElementById("announcement-text");
const announcementText = document.querySelector(".announcement-text");

// Show the first message
announcementText.innerText = messages[index];

function showNextMessage() {
    // Start slide-out
    announcementText.style.animation = "slide-out 0.5s ease-in-out forwards";

    setTimeout(() => {
        // Switch message
        index = (index + 1) % messages.length;
        announcementText.innerText = messages[index];

        // Restart slide-in
        announcementText.style.animation = "slide-in 0.5s ease-in-out forwards";
    }, 500);
}

setInterval(showNextMessage, 5000);

function openMenu(restaurant) {
    window.location.href = restaurant + "_menu.php";
