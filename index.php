<?php 
  $pageTitle = "Home | Progear Hub";
  include 'includes/header.php'; 
?>

  <section class="hero">
    <img src="images/hero-banner.jpg" alt="Neo Cool Polo" />
    <button class="shop-now">SHOP NOW</button>
  </section>

  <section class="promo">
    <img src="images/promo1.jpg" alt="Eco Cool"/>
    <img src="images/promo2.jpg" alt="Royal Golf"/>
  </section>

  <section class="products">
    <h2>Game on Style on</h2>
    <div class="jogger-info">
      <img src="images/jogger.webp" alt="Jogger Pants"/>
      <p>
        Stay sleek. Stay comfortable.<br/>
        These French Terry jogger pants are designed for your everyday hustle...
      </p>
    </div>
    <div class="product-grid">
      <img src="images/shirt-1.jpg" alt="Black Shirt"/>
      <img src="images/shirt-2.jpg" alt="Red Shirt"/>
      <img src="images/shirt-3.jpg" alt="Yellow Shirt"/>
      <img src="images/shirt-4.jpg" alt="Red Jacket"/>
      <img src="images/shirt-5.jpg" alt="Black Jacket"/>
      <img src="images/shirt-6.jpg" alt="Purple Jacket"/>
    </div>
  </section>

  <section class="myths">
    <img src="images/myths.jpg" alt="The Myths of Olympus" />
  </section>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const params = new URLSearchParams(window.location.search);
  if (params.get('success') === '1') {
    alert('order successfully');

    // ล้างพารามิเตอร์ออกจาก URL ให้สะอาด
    params.delete('success');
    params.delete('msg');
    const cleanUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '') + window.location.hash;
    history.replaceState({}, '', cleanUrl);
  }
});
</script>

