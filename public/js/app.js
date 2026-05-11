// public/js/app.js
import './bootstrap';


// Update the element with id "date" to today's date
document.addEventListener('DOMContentLoaded', () => {
    const dateElement = document.getElementById('date');
    if (dateElement) {
        dateElement.textContent = new Date().toDateString();
    }
});
