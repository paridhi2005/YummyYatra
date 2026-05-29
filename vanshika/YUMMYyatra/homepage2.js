// Image Slider (Hero Section)
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

function showSlide(index) {
    slides.forEach(slide => slide.style.display = "none");
    slides[index].style.display = "block";
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
}

// Change slide every 10 seconds
setInterval(nextSlide, 10000);

// Announcement Bar Auto-Change
const messages = [
    "Welcome to Yummy Yatra!",
    "Try our new dishes today!",
    "Order now and get free delivery!"
];

let msgIndex = 0;
const announcementText = document.getElementById("announcement-text");

function changeMessage() {
    msgIndex = (msgIndex + 1) % messages.length;
    announcementText.textContent = messages[msgIndex];
}
setInterval(changeMessage, 5000);

// Open Menu Function
function openMenu(restaurant) {
    window.location.href = `${restaurant}_menu.html`;
}
