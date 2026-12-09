<footer class="bg-white border-t border-slate-200 px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500 flex items-center justify-between">
    <span>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</span>
    <span>v1.0</span>
</footer>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebar-backdrop').classList.toggle('show');
    }

    function toggleUserMenu() {
        document.getElementById('user-menu').classList.toggle('show');
    }

    document.addEventListener('click', function (e) {
        const menu = document.getElementById('user-menu');
        if (menu && !menu.parentElement.contains(e.target)) {
            menu.classList.remove('show');
        }
    });
</script>