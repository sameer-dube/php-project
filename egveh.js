// Simulate dynamic car data
const cars = [
    {
        name: 'BMW 3 Series',
        image: 'Honda-Amaze-S-CVT-Automatic.png',
        description: 'Luxury sedan with great performance',
        price: '$100/day',
    },
    {
        name: 'Audi A4',
        image: 'https://via.placeholder.com/300x200',
        description: 'Elegant and reliable, perfect for city drives',
        price: '$90/day',
    },
    {
        name: 'Toyota Corolla',
        image: 'https://via.placeholder.com/300x200',
        description: 'Compact and fuel-efficient, ideal for short trips',
        price: '$40/day',
    },
    {
        name: 'Ford Mustang',
        image: 'https://via.placeholder.com/300x200',
        description: 'Sporty and fun, perfect for thrill seekers',
        price: '$120/day',
    },
    {
        name: 'Honda CR-V',
        image: 'https://via.placeholder.com/300x200',
        description: 'SUV for all your adventure needs',
        price: '$80/day',
    },
];

// Function to render car listings dynamically
function renderCars() {
    const carContainer = document.getElementById('cars');
    carContainer.innerHTML = '';  // Clear previous listings

    cars.forEach(car => {
        const carCard = document.createElement('div');
        carCard.classList.add('car-card');

        carCard.innerHTML = `
            <img src="${car.image}" alt="${car.name}">
            <h3>${car.name}</h3>
            <p>${car.description}</p>
            <p class="price">${car.price}</p>
            <button>Rent Now</button>
        `;

        carContainer.appendChild(carCard);
    });
}

// Handle search form submission (dummy functionality)
const form = document.getElementById('search-form');
form.addEventListener('submit', function (e) {
    e.preventDefault();
    const location = document.getElementById('location').value;
    const pickupDate = document.getElementById('pickup-date').value;
    const returnDate = document.getElementById('return-date').value;

    if (!location || !pickupDate || !returnDate) {
        alert('Please fill in all fields');
        return;
    }

    alert(`Searching cars in ${location} from ${pickupDate} to ${returnDate}`);
});

// Call renderCars when the page loads
document.addEventListener('DOMContentLoaded', renderCars);
