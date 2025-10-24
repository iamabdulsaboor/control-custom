<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smooth Responsive Before After Comparison</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
	 * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: 'Poppins', sans-serif;
    color: #fff;
    overflow-x: hidden;
  }

  /* Video background */
  .hero {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
  }

  .hero video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
  }

  /* Dark overlay */
  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 0;
  }

  /* Navbar */
  header {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 25px 8%;
    z-index: 10;
	border-bottom: 0.5px solid #5c5a5a;
  }

  .logo {
    display: flex;
    align-items: center;
  }

  .logo img {
    height: 60px;
  }

  nav ul {
    display: flex;
    list-style: none;
    gap: 30px;
  }

  nav a {
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    transition: color 0.3s ease;
  }

  nav a:hover,
  nav a.active {
    color: #d4af37;
  }

  .cta {
    background: #fff;
    color: #000;
    padding: 10px 20px;
    font-weight: 600;
    border-radius: 4px;
    text-decoration: none;
    transition: 0.3s;
  }

  .cta:hover {
    background: #d4af37;
    color: #fff;
  }
  /* 🔹 Hamburger icon */
.hamburger {
  display: none;
  flex-direction: column;
  cursor: pointer;
  gap: 5px;
}

.hamburger span {
  height: 3px;
  width: 25px;
  background: white;
  border-radius: 5px;
}

/* 🔹 Responsive styles */
@media (max-width: 900px) {
  nav ul {
    position: absolute;
    top: 80px;
    right: 0;
    background: rgba(0, 0, 0, 0.85);
    flex-direction: column;
    align-items: center;
    width: 100%;
    padding: 20px 0;
    display: none;
  }

  nav ul.show {
    display: flex;
  }

  .hamburger {
    display: flex;
  }

  .cta {
    display: none;
  }
}

  /* Hero text content */
  .hero-content {
    position: relative;
    z-index: 5;
    top: 50%;
    transform: translateY(-50%);
    text-align: center;
    width: 100%;
    padding: 0 20px;
  }

  .hero-content h1 {
    font-size: 3.2rem;
    font-weight: 700;
    margin-bottom: 10px;
  }

  .hero-content h2 {
    font-size: 2rem;
    font-weight: 500;
    margin-bottom: 15px;
  }

  .hero-content p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 40px;
  }

  /* Stats section */
  .stats {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
    font-size: 1.1rem;
    margin-bottom: 40px;
  }

  .stats strong {
    font-size: 1.4rem;
    color: #fff;
  }

  /* Button */
  .btn {
    display: inline-block;
    padding: 12px 25px;
    border: 1px solid #d4af37;
    border-radius: 4px;
    color: #fff;
    font-weight: 500;
    text-decoration: none;
    transition: 0.3s;
  }

  .btn:hover {
    background: #d4af37;
    color: #000;
  }

  @media (max-width: 768px) {
    .hero-content h1 {
      font-size: 2rem;
    }
    .hero-content h2 {
      font-size: 1.5rem;
    }
    .stats {
      flex-direction: column;
      gap: 20px;
    }
    nav ul {
      display: none;
    }
  }

  body {
    background: #000;
    color: #fff;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
    gap: 40px;
    /* padding: 20px; */
  }

  h2 {
    font-weight: normal;
    letter-spacing: 1px;
  }

  .comparison-wrapper {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    width: 100%;
    max-width: 1200px;
  }

  .comparison-container {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    border-radius: 10px;
    cursor: ew-resize;
    background: #111;
  }

  .comparison-container img {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .comparison-before {
    z-index: 1;
  }

  .comparison-after {
    z-index: 2;
    clip-path: inset(0 50% 0 0);
    transition: clip-path 0.05s linear;
  }

  .slider-line {
    position: absolute;
    top: 0;
    left: 50%;
    width: 2px;
    height: 100%;
    background: #fff;
    z-index: 3;
    transform: translateX(-1px);
    transition: left 0.05s linear;
  }

  .slider-icon {
    position: absolute;
    top: 50%;
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.25);
    border: 2px solid #fff;
    border-radius: 50%;
    z-index: 4;
    display: flex;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(4px);
    transform: translate(-50%, -50%);
    pointer-events: none; /* Makes smoother drag */
    transition: left 0.05s linear;
  }

  .slider-icon::before {
    content: '⇔';
    color: #fff;
    font-size: 20px;
    font-weight: bold;
  }

  .label {
    position: absolute;
    top: 10px;
    padding: 6px 10px;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    font-size: 14px;
    border-radius: 5px;
    z-index: 5;
  }

  .label.before { left: 10px; }
  .label.after { right: 10px; }

  @media (max-width: 768px) {
    .slider-icon {
      width: 35px;
      height: 35px;
    }
    .slider-icon::before {
      font-size: 16px;
    }
  }
</style>
</head>
<body>
	<div class="hero">
  <video autoplay muted loop playsinline>
    <!-- 🔹 Replace this with your own video -->
    <source src="videoplayback.mp4" type="video/mp4">
  </video>
  <div class="overlay"></div>

  <header>
    <div class="logo">
      <img src="logo.png" alt="Control Customs Logo">
    </div>

    <nav>
      <ul>
        <li><a href="#" class="active">Home</a></li>
        <li><a href="#">About us</a></li>
        <li><a href="#">Design</a></li>
        <li><a href="#">Realisations</a></li>
        <li><a href="#">Partners</a></li>
        <li><a href="#">Shop</a></li>
      </ul>
    </nav>

    <a href="#" class="cta">Get A Quote</a>

	<div class="hamburger">
  <span></span>
  <span></span>
  <span></span>
</div>
  </header>

  <div class="hero-content">
    <h1>Control Customs</h1>
    <h2>Custom Steering Wheels</h2>
    <p>Professional steering wheel modifications</p>

    <div class="stats">
      <div><strong>32K+</strong> Satisfied customers</div>
      <div><strong>33+</strong> Brands supported</div>
    </div>

    <a href="#" class="btn">See More ↓</a>
  </div>
</div>

           <!--================ Before / After ==============-->
	 
<h2>Before & After Comparison</h2>
<div class="comparison-wrapper">

  <!-- Card 1 -->
  <div class="comparison-container" data-id="1">
    <img src="DSC04395-scaled.jpg" alt="Before" class="comparison-before">
    <img src="IMG_4667-1-768x768.jpg" alt="After" class="comparison-after">
    <div class="slider-line"></div>
    <div class="slider-icon"></div>
    <div class="label before">Before</div>
    <div class="label after">After</div>
  </div>

  <!-- Card 2 -->
  <div class="comparison-container" data-id="2">
    <img src="{{ asset('img/aaa.jpg') }}" alt="Product Image">

    {{-- <img src="./resources/img/DSC04395-scaled.jpg" alt="Before" class="comparison-before"> --}}
    <img src="IMG_4667-1-768x768.jpg" alt="After" class="comparison-after">
    <div class="slider-line"></div>
    <div class="slider-icon"></div>
    <div class="label before">Before</div>
    <div class="label after">After</div>
  </div>

  <!-- Card 3 -->
  <div class="comparison-container" data-id="3">
    <img src="DSC04395-scaled.jpg" alt="Before" class="comparison-before">
    <img src="IMG_4667-1-768x768.jpg" alt="After" class="comparison-after">
    <div class="slider-line"></div>
    <div class="slider-icon"></div>
    <div class="label before">Before</div>
    <div class="label after">After</div>
  </div>

</div>

<script>
 const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('nav ul');

hamburger.addEventListener('click', () => {
  navMenu.classList.toggle('show');
});

document.querySelectorAll('.comparison-container').forEach(container => {
  const afterImage = container.querySelector('.comparison-after');
  const line = container.querySelector('.slider-line');
  const icon = container.querySelector('.slider-icon');

  let isDragging = false;

  const updatePosition = (clientX) => {
    const rect = container.getBoundingClientRect();
    let offsetX = clientX - rect.left;
    offsetX = Math.max(0, Math.min(offsetX, rect.width));
    const percent = (offsetX / rect.width) * 100;
    afterImage.style.clipPath = `inset(0 ${100 - percent}% 0 0)`;
    line.style.left = `${percent}%`;
    icon.style.left = `${percent}%`;
  };

  container.addEventListener('mousedown', (e) => {
    isDragging = true;
    updatePosition(e.clientX);
  });
  window.addEventListener('mouseup', () => isDragging = false);
  window.addEventListener('mousemove', (e) => {
    if (isDragging) updatePosition(e.clientX);
  });

  // Touch Support
  container.addEventListener('touchstart', (e) => {
    isDragging = true;
    updatePosition(e.touches[0].clientX);
  });
  window.addEventListener('touchend', () => isDragging = false);
  window.addEventListener('touchmove', (e) => {
    if (isDragging) updatePosition(e.touches[0].clientX);
  });
});
</script>

</body>
</html>

