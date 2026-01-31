<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Vehicle Gallery - Rental System</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background-color: #f2f2f2;
    }

    header {
      background-color: #343a40;
      color: white;
      text-align: center;
      padding: 1rem;
      font-size: 1.6rem;
    }

    .slider-container {
      max-width: 1000px;
      margin: 30px auto;
      position: relative;
      overflow: hidden;
      border-radius: 10px;
      background: #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .slides {
      display: flex;
      transition: transform 0.5s ease-in-out;
    }

    .slide {
      min-width: 100%;
      box-sizing: border-box;
    }

    .slide img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-bottom: 1px solid #ddd;
    }

    .vehicle-details {
      padding: 20px;
    }

    .vehicle-details h2 {
      margin: 0;
      font-size: 1.5rem;
      color: #333;
    }

    .vehicle-details p {
      margin: 8px 0;
      color: #555;
    }

    .book-btn {
      margin-top: 10px;
      padding: 10px 18px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }

    .book-btn:hover {
      background-color: #0056b3;
    }

    .arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      font-size: 2rem;
      background-color: rgba(0,0,0,0.5);
      color: white;
      border: none;
      cursor: pointer;
      padding: 10px;
      z-index: 10;
    }

    .arrow.left {
      left: 10px;
    }

    .arrow.right {
      right: 10px;
    }

    @media (max-width: 600px) {
      .vehicle-details h2 {
        font-size: 1.2rem;
      }
      .vehicle-details p,
      .book-btn {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

<header>Vehicle Rental Management - Vehicle Gallery</header>

<div class="slider-container">
  <div class="slides" id="slides">
    <!-- Slide 1 -->
    <div class="slide">
      <img src="Mahindra-Bolero.png" alt="Maruti Swift">
      <div class="vehicle-details">
        <h2>Maruti Swift</h2>
        <p>Type: Hatchback</p>
        <p>Rent per Day: ₹1200</p>
        <a href="booking.php?vehicle=Swift" class="book-btn">Book Now</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide">
      <img src="Mahindra-Scorpio.png" alt="Hyundai Creta">
      <div class="vehicle-details">
        <h2>Hyundai Creta</h2>
        <p>Type: SUV</p>
        <p>Rent per Day: ₹2000</p>
        <a href="booking.html?vehicle=Creta" class="book-btn">Book Now</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="slide">
      <img src="Maserati-Ghibili.png" alt="Honda City">
      <div class="vehicle-details">
        <h2>Honda City</h2>
        <p>Type: Sedan</p>
        <p>Rent per Day: ₹1800</p>
        <a href="booking.html?vehicle=City" class="book-btn">Book Now</a>
      </div>
    </div>
  </div>

  <!-- Navigation Arrows -->
  <button class="arrow left" onclick="prevSlide()">❮</button>
  <button class="arrow right" onclick="nextSlide()">❯</button>
</div>

<script>
  let currentSlide = 0;
  const slides = document.getElementById('slides');
  const totalSlides = document.querySelectorAll('.slide').length;

  function updateSlide() {
    slides.style.transform = 'translateX(-' + currentSlide * 100 + '%)';
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateSlide();
  }

  function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateSlide();
  }

  const slider = document.querySelector('.slides');
  slider.addEventListener('mouseover', () => {
    slider.style.animationPlayState = 'paused';
  });
  slider.addEventListener('mouseout', () => {
    slider.style.animationPlayState = 'running';
  });

  // Auto slide (optional)
  /*setInterval(nextSlide, 6000);*/
</script>

</body>
</html>
