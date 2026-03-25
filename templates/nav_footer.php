        </div>
    </main>

    <!-- Scripts -->
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');

            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        // Auto-collapse sidebar on mobile
        window.addEventListener('resize', function() {
            const sidebar = document.querySelector('.sidebar');
            if (window.innerWidth < 768) {
                sidebar.classList.add('collapsed');
            } else {
                sidebar.classList.remove('collapsed');
            }
        });

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth < 768) {
                document.querySelector('.sidebar').classList.add('collapsed');
            }
        });
    </script>
</body>
</html>