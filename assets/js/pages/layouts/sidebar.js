(function() {
    // Tunggu DOM siap
    function initSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const toggle = document.querySelector('.sidebar-toggle');
        const backdrop = document.querySelector('[data-sidebar-close]');

        function closeSidebar() {
            sidebar?.classList.remove('is-open');
            document.body.classList.remove('sidebar-open');
            toggle?.setAttribute('aria-expanded', 'false');
        }

        toggle?.addEventListener('click', function() {
            const isOpen = sidebar?.classList.toggle('is-open') ?? false;
            document.body.classList.toggle('sidebar-open', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        backdrop?.addEventListener('click', closeSidebar);

        const dropdownBtns = document.querySelectorAll('.dropdown-btn');
        
        dropdownBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                this.classList.toggle('active');
                
                const content = this.nextElementSibling;
                if (content && content.classList.contains('dropdown-container')) {
                    content.classList.toggle('show');
                }
            });
        });

        // Highlight menu aktif berdasarkan URL
        const currentPath = window.location.pathname;
        const allLinks = document.querySelectorAll('.sidebar a');
        
        allLinks.forEach(link => {
            link.addEventListener('click', closeSidebar);
            const href = link.getAttribute('href');
            if (href && currentPath.includes(href.replace('../', ''))) {
                link.classList.add('active');
                
                // Jika link ada di dalam dropdown, buka dropdown-nya
                const dropdown = link.closest('.dropdown-container');
                if (dropdown) {
                    dropdown.classList.add('show');
                    const btn = dropdown.previousElementSibling;
                    if (btn && btn.classList.contains('dropdown-btn')) {
                        btn.classList.add('active');
                    }
                }
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    }

    // Jalankan segera jika DOM sudah ready, atau tunggu DOMContentLoaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebar);
    } else {
        initSidebar();
    }
})();
