<?php 
  $pageTitle = "Contact Us | Progear Hub";
  include 'includes/header.php'; 
?>


  <div class="contact-container">
    <h1>Contact Us</h1>
    <p class="contact-intro">
      Have a question or need support? Reach out — our team is ready to assist you.
    </p>

    <div class="contact-grid">
      <div class="contact-form">
        <h2>Send us a message</h2>

        <!-- ฟอร์ม: โพสต์ไป process_contact.php -->
        <form action="process_contact.php" method="post">
          <!-- CSRF (ตัวเลือก): ถ้ามีไฟล์ csrf.php โค้ด JS ด้านล่างจะสร้าง hidden input ให้อัตโนมัติ -->

          <label for="name">Your Name</label>
          <input
            type="text" id="name" name="name"
            placeholder="Full Name" required minlength="2" maxlength="255" autocomplete="name"
          />

          <label for="email">Email</label>
          <input
            type="email" id="email" name="email"
            placeholder="you@example.com" required maxlength="255" autocomplete="email" inputmode="email"
          />

          <label for="subject">Subject</label>
          <input
            type="text" id="subject" name="subject"
            placeholder="Topic..." required maxlength="255"
          />

          <label for="message">Message</label>
          <textarea
            id="message" name="message" rows="5"
            placeholder="Type your message here..." required minlength="5"
          ></textarea>

          <button type="submit">Send Message</button>
        </form>
      </div>

      <div class="contact-details">
        <h2>Our Office</h2>
        <p><strong>Email:</strong> support@progearhub.com</p>
        <p><strong>Phone:</strong> +66 2 123 4567 (Mon–Fri, 9am–6pm)</p>
        <p><strong>Head Office:</strong><br/>
           Progear Hub Co.,Ltd<br/>
           123 Sukhumvit Road, Bangkok 10110, Thailand
        </p>
      </div>
    </div>
  </div>


  <!-- แจ้งผลลัพธ์จาก query string (success/msg) -->
  <script>
    (function(){
      const p = new URLSearchParams(location.search);
      if (p.get('success') === '1') {
        alert('Message sent successfully!');
      } else if (p.get('success') === '0') {
        alert('Failed: ' + (p.get('msg') || 'Please try again'));
      }
    })();

    // เติม CSRF token เฉพาะถ้ามีไฟล์ csrf.php (ถ้าไม่มี ระบบจะไม่เพิ่ม field และฝั่ง PHP จะไม่ตรวจ)
    (function(){
      fetch('csrf.php', { credentials: 'same-origin' })
        .then(r => r.ok ? r.json() : Promise.reject())
        .then(({ token }) => {
          const f = document.querySelector('form[action="process_contact.php"]');
          if (!f) return;
          const hidden = document.createElement('input');
          hidden.type = 'hidden';
          hidden.name = 'csrf';
          hidden.value = token;
          f.appendChild(hidden);
        })
        .catch(() => { /* ไม่มี csrf.php ก็ข้ามไป */ });
    })();
  </script>


<?php include 'includes/footer.php'; ?>
