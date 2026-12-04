  </main>
  <footer style="padding: 18px 32px; border-top: 1px solid var(--line); font-size: 13px; color: var(--muted); display: flex; justify-content: space-between; align-items: center; background: #ffffff;">
    <span>Ashwini Logistics Solutions &bull; Fast &amp; Clean Admin CMS</span>
    <span>PHP <?php echo PHP_VERSION; ?> &bull; Active &amp; Secure</span>
  </footer>
</div>

<script>
(function() {
  const toggleBtn = document.getElementById('adminMenuToggle');
  const sidebar = document.querySelector('.sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');

  if (toggleBtn && sidebar && backdrop) {
    toggleBtn.addEventListener('click', function(e) {
      e.preventDefault();
      const isOpen = sidebar.classList.toggle('open');
      backdrop.classList.toggle('active', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    backdrop.addEventListener('click', function() {
      sidebar.classList.remove('open');
      backdrop.classList.remove('active');
      document.body.style.overflow = '';
    });

    document.querySelectorAll('.sidebar .nav-item').forEach(function(item) {
      item.addEventListener('click', function() {
        if (window.innerWidth <= 900) {
          sidebar.classList.remove('open');
          backdrop.classList.remove('active');
          document.body.style.overflow = '';
        }
      });
    });
  }
})();
</script>
</body>
</html>
