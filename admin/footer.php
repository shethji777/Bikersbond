    </main> <!-- /admin-content -->

    <!-- Admin Footer -->
    <footer style="padding: 20px 32px; background: var(--admin-surface); border-top: 1px solid var(--admin-border); font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
      <div>
        <span>&copy; <?= date('Y') ?> <strong><?= SITE_NAME ?></strong> Admin Console &bull; Academic Project (BCA UDP)</span>
      </div>
      <div>
        <span>System Status: <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#10B981; margin:0 4px;"></span> Operational (PHP 8 + MySQL)</span>
      </div>
    </footer>
  </div> <!-- /admin-main -->

  <script>
    // Responsive sidebar toggle for mobile
    const sidebarToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');
    if (sidebarToggle && adminSidebar) {
      sidebarToggle.addEventListener('click', () => {
        adminSidebar.classList.toggle('open');
      });
    }

    // Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
      document.querySelectorAll('.alert').forEach(el => {
        el.style.transition = 'opacity 0.4s ease';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 400);
      });
    }, 5000);
  </script>
</body>
</html>

