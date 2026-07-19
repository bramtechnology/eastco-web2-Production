<?php
// =============================================
// Admin Footer
// =============================================
?>
            </div><!-- .admin-content -->
            
            <footer class="admin-footer" style="padding: 15px 30px; border-top: 1px solid var(--gray-200); margin-top: 30px; display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--gray-500);">
                <p>&copy; <?php echo date('Y'); ?> <strong>EASTCSO</strong> Admin Panel. All rights reserved.</p>
                <p>Powered by <a href="../index.php" target="_blank" style="color: var(--gold); text-decoration: none;">EASTCSO Web Portal</a></p>
            </footer>
        </main>
    </div>

    <script>
    // =============================================
    // Admin JavaScript
    // =============================================
    
    // Sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.querySelector('.admin-sidebar').classList.toggle('active');
    });
    
    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Close alerts on click
    document.querySelectorAll('.alert .close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.remove();
        });
    });
    
    // Responsive sidebar on window resize
    if (window.innerWidth <= 992) {
        document.querySelector('.admin-sidebar')?.classList.remove('active');
    }
    
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            document.querySelector('.admin-sidebar')?.classList.remove('active');
        }
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal').forEach(modal => {
                if (modal.style.display === 'block') {
                    modal.style.display = 'none';
                }
            });
        }
    });
    </script>
</body>
</html>