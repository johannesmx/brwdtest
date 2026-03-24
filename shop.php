<?php 
  $pageTitle = "Shop Our Products | Progear Hub";
  include 'includes/header.php';
?>

<div class="shop-container">
    <aside class="sidebar">
      <label for="category-select">Categories</label>
      <select id="category-select">
        <option>All</option>
        <option>Football</option>
        <option>Tennis</option>
        <option>Swimming</option>
      </select>

      <h3>Price range</h3>
      <div class="price-filter">
        <input type="text" placeholder="Min" />
        <span>–</span>
        <input type="text" placeholder="Max" />
      </div>
      <button class="search-btn">Search</button>
    </aside>

    <section class="shop-content">
      <h2 class="shop-heading">Game on, style on</h2>
      <div class="top-links">
        <a href="order.php">My orders</a>
        <a href="contact.php">Contact us</a>
      </div>

      <div class="product-grid">
        <div class="product-card">
          <img src="images/shirt-1.jpg" alt="Sport Jacket Navy" />
          <p>Sport Jacket, Freestyle</p>
          <strong>$100.00</strong>
        </div>
        <div class="product-card">
          <img src="images/shirt-2.jpg" alt="Sport Jacket Beige" />
          <p>Sport Jacket, Freestyle</p>
          <strong>$100.00</strong>
        </div>
        <div class="product-card">
          <img src="images/shirt-3.jpg" alt="Sport Jacket Gray" />
          <p>Sport Jacket, Freestyle</p>
          <strong>$100.00</strong>
        </div>
        <div class="product-card">
          <img src="images/shirt-4.jpg" alt="Track Suit 001" />
          <p>Track Suit 001</p>
          <strong>$100.00</strong>
        </div>
        <div class="product-card">
          <img src="images/shirt-5.jpg" alt="Track Suit 002" />
          <p>Track Suit 002</p>
          <strong>$100.00</strong>
        </div>
        <div class="product-card">
          <img src="images/shirt-6.jpg" alt="Track Suit 003" />
          <p>Track Suit 003</p>
          <strong>$100.00</strong>
        </div>
      </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
