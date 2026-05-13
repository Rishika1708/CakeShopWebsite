<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#7b2d43">
  <meta name="description" content="Online cake shop with fresh cakes, pastries, and custom desserts.">
  <title>Online Cake Shop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    :root {
      --berry: #7b2d43;
      --rose: #d55778;
      --cream: #fff7ef;
      --mint: #d7efe4;
      --ink: #2d1f25;
      --muted: #735b63;
      --line: rgba(123, 45, 67, 0.16);
      --shadow: 0 18px 45px rgba(80, 34, 48, 0.14);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background: #fffaf6;
      color: var(--ink);
      font-family: "Poppins", Arial, sans-serif;
      line-height: 1.6;
    }

    img {
      display: block;
      max-width: 100%;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .header {
      position: sticky;
      top: 0;
      z-index: 20;
      border-bottom: 1px solid var(--line);
      background: rgba(255, 250, 246, 0.94);
      backdrop-filter: blur(14px);
    }

    .nav {
      align-items: center;
      display: flex;
      gap: 24px;
      justify-content: space-between;
      margin: 0 auto;
      max-width: 1180px;
      padding: 16px 22px;
    }

    .brand {
      align-items: center;
      display: flex;
      gap: 10px;
      font-family: "Playfair Display", serif;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--berry);
      white-space: nowrap;
    }

    .brand i {
      color: var(--rose);
    }

    .nav-links {
      align-items: center;
      display: flex;
      gap: 22px;
      list-style: none;
    }

    .nav-links a {
      color: var(--muted);
      font-size: 0.95rem;
      font-weight: 600;
    }

    .nav-links a:hover {
      color: var(--berry);
    }

    .cart-button {
      align-items: center;
      background: var(--berry);
      border-radius: 999px;
      color: #fff;
      display: inline-flex;
      font-weight: 700;
      gap: 8px;
      padding: 10px 17px;
    }

    .home {
      min-height: 620px;
      overflow: hidden;
      position: relative;
    }

    .slides-container {
      min-height: 620px;
      position: relative;
    }

    .slide {
      align-items: center;
      display: grid;
      gap: 42px;
      grid-template-columns: minmax(0, 1fr) minmax(320px, 520px);
      inset: 0;
      margin: 0 auto;
      max-width: 1180px;
      opacity: 0;
      padding: 56px 22px 70px;
      pointer-events: none;
      position: absolute;
      transform: translateX(24px);
      transition: opacity 0.5s ease, transform 0.5s ease;
      width: 100%;
    }

    .slide.active {
      opacity: 1;
      pointer-events: auto;
      position: relative;
      transform: translateX(0);
    }

    .content h3 {
      color: var(--berry);
      font-family: "Playfair Display", serif;
      font-size: clamp(2.5rem, 6vw, 5.4rem);
      line-height: 0.98;
      margin-bottom: 20px;
      max-width: 680px;
    }

    .content p {
      color: var(--muted);
      font-size: 1.18rem;
      margin-bottom: 12px;
    }

    .discount {
      color: var(--rose);
      font-weight: 800;
    }

    .price {
      color: var(--berry);
      font-size: 1.55rem;
      font-weight: 800;
    }

    .old-price {
      color: #a88f98;
      font-size: 1.05rem;
      font-weight: 600;
      margin-left: 8px;
      text-decoration: line-through;
    }

    .btn,
    .buy-now,
    .btn-submit {
      background: var(--berry);
      border: 0;
      border-radius: 999px;
      box-shadow: 0 10px 22px rgba(123, 45, 67, 0.24);
      color: #fff;
      cursor: pointer;
      display: inline-flex;
      font-family: inherit;
      font-weight: 800;
      justify-content: center;
      margin-top: 12px;
      padding: 13px 24px;
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .btn:hover,
    .buy-now:hover,
    .btn-submit:hover {
      background: #5f2033;
      transform: translateY(-2px);
    }

    .img-container {
      align-items: center;
      display: flex;
      justify-content: center;
    }

    .home .img-container {
      aspect-ratio: 1;
      background: radial-gradient(circle at 50% 45%, #fff 0 40%, var(--mint) 41% 65%, transparent 66%);
      min-height: 330px;
    }

    .home .img-container img {
      filter: drop-shadow(0 22px 25px rgba(80, 34, 48, 0.24));
      max-height: 430px;
      object-fit: contain;
    }

    #prev-slide,
    #next-slide {
      align-items: center;
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 50%;
      box-shadow: var(--shadow);
      color: var(--berry);
      cursor: pointer;
      display: flex;
      font-size: 1.45rem;
      height: 48px;
      justify-content: center;
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 48px;
      z-index: 5;
    }

    #prev-slide {
      left: 24px;
    }

    #next-slide {
      right: 24px;
    }

    section {
      padding: 78px 22px;
    }

    .section-title {
      color: var(--berry);
      font-family: "Playfair Display", serif;
      font-size: clamp(2rem, 4vw, 3.2rem);
      line-height: 1.05;
      margin: 0 auto 34px;
      max-width: 1180px;
      text-align: center;
    }

    .about {
      background: #fff;
    }

    .about-container,
    .container {
      display: grid;
      gap: 36px;
      grid-template-columns: minmax(280px, 0.9fr) minmax(0, 1.1fr);
      margin: 0 auto;
      max-width: 1180px;
    }

    .about-img {
      background: var(--cream);
      border: 1px solid var(--line);
      border-radius: 8px;
      min-height: 360px;
      overflow: hidden;
    }

    .about-img img {
      height: 100%;
      object-fit: contain;
      padding: 30px;
      width: 100%;
    }

    .about-content {
      align-self: center;
    }

    .about-content h3,
    .contact h3 {
      color: var(--berry);
      font-family: "Playfair Display", serif;
      font-size: 2rem;
      line-height: 1.15;
      margin-bottom: 14px;
    }

    .about-content p {
      color: var(--muted);
      max-width: 640px;
    }

    .about-highlights {
      display: grid;
      gap: 16px;
      grid-template-columns: repeat(3, 1fr);
      margin-top: 28px;
    }

    .highlight {
      background: var(--cream);
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 18px;
      text-align: center;
    }

    .highlight i {
      color: var(--rose);
      font-size: 1.8rem;
      margin-bottom: 10px;
    }

    .highlight p {
      color: var(--ink);
      font-size: 0.92rem;
      font-weight: 700;
    }

    .products {
      background: linear-gradient(180deg, #fffaf6 0%, #fff 100%);
    }

    .product-container {
      display: grid;
      gap: 22px;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      margin: 0 auto;
      max-width: 1180px;
    }

    .product-card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 8px;
      box-shadow: 0 12px 34px rgba(80, 34, 48, 0.08);
      overflow: hidden;
      padding: 18px;
      text-align: center;
    }

    .product-card .img-container {
      aspect-ratio: 4 / 3;
      background: var(--cream);
      border-radius: 6px;
      margin-bottom: 16px;
      overflow: hidden;
    }

    .product-card img {
      height: 100%;
      object-fit: contain;
      padding: 14px;
      width: 100%;
    }

    .product-card h3 {
      font-size: 1.08rem;
      margin-bottom: 6px;
    }

    .product-card .price {
      font-size: 1.2rem;
      margin-bottom: 4px;
    }

    .buy-now {
      margin-top: 8px;
      padding: 11px 20px;
      width: 100%;
    }

    .contact {
      background: var(--cream);
    }

    .contact-info,
    .contact-form {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 8px;
      box-shadow: var(--shadow);
      padding: 30px;
    }

    .contact-item {
      align-items: flex-start;
      border-top: 1px solid var(--line);
      display: flex;
      gap: 14px;
      padding: 18px 0;
    }

    .contact-item i {
      align-items: center;
      background: var(--mint);
      border-radius: 50%;
      color: var(--berry);
      display: flex;
      flex: 0 0 42px;
      height: 42px;
      justify-content: center;
      width: 42px;
    }

    .label,
    .value {
      display: block;
    }

    .label {
      color: var(--muted);
      font-size: 0.86rem;
      font-weight: 700;
      text-transform: uppercase;
    }

    .value {
      color: var(--ink);
      font-weight: 600;
    }

    .form-group {
      margin-bottom: 15px;
    }

    input,
    textarea {
      border: 1px solid var(--line);
      border-radius: 8px;
      color: var(--ink);
      font: inherit;
      outline: none;
      padding: 13px 14px;
      resize: vertical;
      width: 100%;
    }

    input:focus,
    textarea:focus {
      border-color: var(--rose);
      box-shadow: 0 0 0 4px rgba(213, 87, 120, 0.12);
    }

    .btn-submit {
      width: 100%;
    }

    .footer {
      background: var(--berry);
      color: #fff;
      padding: 26px 22px;
      text-align: center;
    }

    @media (max-width: 900px) {
      .nav {
        align-items: flex-start;
        flex-direction: column;
      }

      .nav-links {
        flex-wrap: wrap;
        gap: 14px;
      }

      .slide,
      .about-container,
      .container {
        grid-template-columns: 1fr;
      }

      .home,
      .slides-container {
        min-height: auto;
      }

      .slide {
        padding-top: 42px;
      }

      #prev-slide,
      #next-slide {
        top: auto;
        bottom: 20px;
      }

      .product-container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 620px) {
      .cart-button {
        display: none;
      }

      .nav-links {
        width: 100%;
      }

      .slide {
        gap: 18px;
        padding-bottom: 84px;
      }

      .home .img-container {
        min-height: 260px;
      }

      .about-highlights,
      .product-container {
        grid-template-columns: 1fr;
      }

      section {
        padding: 58px 18px;
      }
    }
  </style>
</head>
<body>
  <header class="header">
    <nav class="nav" aria-label="Primary navigation">
      <a class="brand" href="#home">
        <i class="fas fa-birthday-cake"></i>
        Sweet Crumbs
      </a>
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#products">Products</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <a class="cart-button" href="#products">
        <i class="fas fa-shopping-bag"></i>
        Order Now
      </a>
    </nav>
  </header>

  <main>
    <section class="home" id="home">
      <div class="slides-container">
        <div class="slide active">
          <div class="content">
            <h3>Delicious Chocolate Cake</h3>
            <p>Upto <span class="discount">20% Off</span></p>
            <p class="price">₹600 <span class="old-price">₹700</span></p>
            <a href="#products" class="btn">Buy Now</a>
          </div>
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301114007/image1_100.png" alt="Delicious Chocolate Cake">
          </div>
        </div>

        <div class="slide">
          <div class="content">
            <h3>Fresh Strawberry Cake</h3>
            <p>Upto <span class="discount">15% Off</span></p>
            <p class="price">₹800 <span class="old-price">₹900</span></p>
            <a href="#products" class="btn">Buy Now</a>
          </div>
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113714/image12_100.png" alt="Fresh Strawberry Cake">
          </div>
        </div>
      </div>
      <button id="prev-slide" class="fas fa-angle-left" type="button" aria-label="Previous slide"></button>
      <button id="next-slide" class="fas fa-angle-right" type="button" aria-label="Next slide"></button>
    </section>

    <section class="about" id="about">
      <h2 class="section-title">About Us</h2>
      <div class="about-container">
        <div class="img-container about-img">
          <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113805/image11_100.png" alt="Assorted bakery cake">
        </div>
        <div class="about-content">
          <h3>Our Bakery Story</h3>
          <p>
            We are passionate bakers crafting delicious cakes, cookies, and pastries with love and creativity.
            Our bakery uses the finest ingredients to ensure every bite is perfect. From custom-designed cakes
            to delightful desserts, we make every occasion sweeter.
          </p>
          <div class="about-highlights">
            <div class="highlight">
              <i class="fas fa-leaf"></i>
              <p>Fresh Ingredients</p>
            </div>
            <div class="highlight">
              <i class="fas fa-birthday-cake"></i>
              <p>Custom Cakes</p>
            </div>
            <div class="highlight">
              <i class="fas fa-heart"></i>
              <p>Handmade with Love</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="products" id="products">
      <h2 class="section-title">Our Products</h2>
      <div class="product-container">
        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113849/image3_100.png" alt="Fruit Cake">
          </div>
          <h3>Fruit Cake</h3>
          <p class="price">₹600</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113943/image4_100.png" alt="Donut">
          </div>
          <h3>Donut</h3>
          <p class="price">₹100</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113914/image6_100.png" alt="Nutella Cake">
          </div>
          <h3>Nutella Cake</h3>
          <p class="price">₹800</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301114007/image1_100.png" alt="Dark Chocolate">
          </div>
          <h3>Dark Chocolate</h3>
          <p class="price">₹650</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113714/image12_100.png" alt="Strawberry Cake">
          </div>
          <h3>Strawberry Cake</h3>
          <p class="price">₹700</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301113805/image11_100.png" alt="Vanilla Cupcake">
          </div>
          <h3>Vanilla Cupcake</h3>
          <p class="price">₹250</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301114030/image5_100.png" alt="Chocolate Brownie">
          </div>
          <h3>Chocolate Brownie</h3>
          <p class="price">₹450</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301114111/image8_100.png" alt="Blueberry Muffin">
          </div>
          <h3>Blueberry Muffin</h3>
          <p class="price">₹800</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>

        <div class="product-card">
          <div class="img-container">
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20240301114053/image9_100.png" alt="Caramel Cake">
          </div>
          <h3>Caramel Cake</h3>
          <p class="price">₹800</p>
          <button class="buy-now" type="button">Buy Now</button>
        </div>
      </div>
    </section>

    <section class="contact" id="contact">
      <h2 class="section-title">Contact Us</h2>
      <div class="container">
        <div class="contact-info">
          <h3>Contact Details</h3>
          <div class="contact-item">
            <i class="fas fa-phone"></i>
            <div>
              <span class="label">Phone</span>
              <span class="value">+91 **********</span>
            </div>
          </div>
          <div class="contact-item">
            <i class="fas fa-envelope"></i>
            <div>
              <span class="label">Email</span>
              <span class="value">bakery@example.com</span>
            </div>
          </div>
          <div class="contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
              <span class="label">Location</span>
              <span class="value">Nagercoil, Kanyakumari, India</span>
            </div>
          </div>
        </div>

        <form class="contact-form">
          <h3>Send Your Feedback</h3>
          <div class="form-group">
            <input type="text" placeholder="Your Name" required>
          </div>
          <div class="form-group">
            <input type="email" placeholder="Your Email" required>
          </div>
          <div class="form-group">
            <input type="tel" placeholder="Phone Number">
          </div>
          <div class="form-group">
            <textarea rows="5" placeholder="Your Message" required></textarea>
          </div>
          <button type="submit" class="btn-submit">Send Message</button>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    &copy; 2026 Sweet Crumbs. Fresh cakes baked for every celebration.
  </footer>

  <script>
    const slides = Array.from(document.querySelectorAll(".slide"));
    const nextButton = document.getElementById("next-slide");
    const prevButton = document.getElementById("prev-slide");
    const contactForm = document.querySelector(".contact-form");
    let currentSlide = 0;

    function showSlide(index) {
      slides[currentSlide].classList.remove("active");
      currentSlide = (index + slides.length) % slides.length;
      slides[currentSlide].classList.add("active");
    }

    nextButton.addEventListener("click", () => showSlide(currentSlide + 1));
    prevButton.addEventListener("click", () => showSlide(currentSlide - 1));

    setInterval(() => {
      showSlide(currentSlide + 1);
    }, 5000);

    document.querySelectorAll(".buy-now").forEach((button) => {
      button.addEventListener("click", () => {
        const productName = button.closest(".product-card").querySelector("h3").textContent;
        alert(`${productName} added to your order list.`);
      });
    });

    contactForm.addEventListener("submit", (event) => {
      event.preventDefault();
      alert("Thank you for your feedback!");
      contactForm.reset();
    });
  </script>
</body>
</html>
