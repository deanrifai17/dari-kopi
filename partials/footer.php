</div>

<footer class="footer-modern text-white pt-5 pb-3" style="background: linear-gradient(135deg, #2D5F3F 0%, #4A7C59 100%);">
  <div class="container">
    <div class="row g-4 mb-4">
      <!-- About Column -->
      <div class="col-6 col-sm-6 col-md-6 col-lg-4">
        <h5 class="fw-bold mb-3" style="color: #C8E6C9;">darikopi</h5>
        <p class="text-light opacity-75 mb-3">Crafting exceptional coffee experiences since day one. Every cup tells a story of passion, quality, and community.</p>
        <div class="social-links d-flex gap-3">
          <a href="https://instagram.com/0xsociety.id" target="_blank" class="text-white" style="font-size: 1.5rem; transition: transform 0.3s;" title="Instagram">
            <i class="bi bi-instagram"></i>
          </a>
          <a href="https://threads.net/@0xsociety.id" target="_blank" class="text-white" style="font-size: 1.5rem; transition: transform 0.3s;" title="Threads">
            <i class="bi bi-threads"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links Column -->
      <div class="col-6 col-sm-6 col-md-6 col-lg-2">
        <h5 class="fw-bold mb-3" style="color: #C8E6C9;">Quick Links</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="index.php?page=home" class="text-light text-decoration-none opacity-75 hover-link">Home</a></li>
          <li class="mb-2"><a href="index.php?page=about" class="text-light text-decoration-none opacity-75 hover-link">About Us</a></li>
          <li class="mb-2"><a href="index.php?page=menu" class="text-light text-decoration-none opacity-75 hover-link">Our Menu</a></li>
        </ul>
      </div>

      <!-- Opening Hours Column -->
      <div class="col-6 col-sm-6 col-md-6 col-lg-3">
        <h5 class="fw-bold mb-3" style="color: #C8E6C9;">Opening Hours</h5>
        <ul class="list-unstyled text-light opacity-75">
          <li class="mb-2">Monday - Thursday: 7:00 AM - 11:00 PM</li>
          <li class="mb-2">Friday - Saturday: 7:00 AM - 12:00 PM</li>
          <li class="mb-2">Sunday: 6:00 AM - 11:00 PM</li>
        </ul>
      </div>

      <!-- Contact Column -->
      <div class="col-6 col-sm-6 col-md-6 col-lg-3">
        <h5 class="fw-bold mb-3" style="color: #C8E6C9;">Contact Us</h5>
        <div class="text-light opacity-75">
          <div class="d-flex align-items-start">
            <i class="bi bi-geo-alt-fill me-2 mt-1" style="font-size: 1.2rem; color: #C8E6C9;"></i>
            <p class="mb-0">Bandung - Dipatiukur 36</p>   
          </div>
            <div class="d-flex align-items-start">
            <i class="bi bi-geo-alt-fill me-2 mt-1" style="font-size: 1.2rem; color: #C8E6C9;"></i>
            <p class="mb-0">Dg Tompo No 30</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-top pt-3 mt-3" style="border-color: rgba(200, 230, 201, 0.2) !important;">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
          <p class="mb-0 text-light opacity-75">© <?= date('Y'); ?> darikopi. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <p class="mb-0 text-light opacity-75">Made with <i class="bi bi-cup-hot-fill"></i> and <i class="bi bi-heart-fill"></i></p>
        </div>
      </div>
    </div>
  </div>
</footer>

<style>
.footer-modern .hover-link:hover {
  opacity: 1 !important;
  color: #C8E6C9 !important;
}

.footer-modern .social-links a:hover {
  transform: scale(1.2);
  filter: brightness(1.2);
}
</style>

</body>
</html>