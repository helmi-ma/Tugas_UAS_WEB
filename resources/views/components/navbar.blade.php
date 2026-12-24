
<nav class="sticky top-0 z-50 border-b border-border bg-white/95 shadow-sm backdrop-blur-md">
    <div class="mx-auto flex h-19 max-w-7xl items-center justify-between px-5 sm:px-6 lg:px-8">

        {{-- LOGO --}}
        <a href="/" class="flex shrink-0 items-center gap-2.5">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary text-xl text-white shadow-sm">
                🐾
            </span>

            <span class="font-heading text-2xl font-extrabold tracking-tight text-dark">
                Pet<span class="text-primary">Care.</span>
            </span>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="/"
               class="nav-link text-sm font-semibold text-primary transition hover:text-primary">
                Beranda
            </a>

            <a href="/#about"
               class="nav-link text-sm font-medium text-muted transition hover:text-primary">
                Tentang Kami
            </a>

            <a href="/#categories"
               class="nav-link text-sm font-medium text-muted transition hover:text-primary">
                Kategori
            </a>

            <a href="/pets"
               class="nav-link text-sm font-medium text-muted transition hover:text-primary">
                Adopsi
            </a>
        </div>

        <div class="hidden items-center gap-3 md:flex">

            <div id="guest-menu" class="flex items-center gap-3">
                <a href="/login"
                   class="rounded-full px-5 py-2.5 text-sm font-semibold text-dark transition hover:bg-secondary">
                    Masuk
                </a>

                <a href="/register"
                   class="rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-hover">
                    Daftar
                </a>
            </div>

            <div id="user-menu" class="flex shrink-0 items-center gap-3 whitespace-nowrap">

                <div class="flex items-center gap-2.5">
                    <div id="user-avatar"
                         class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary font-bold text-primary">
                        U
                    </div>

                    <div class="max-w-32,5">
                        <p id="user-name"
                           class="truncate text-sm font-bold text-dark">
                            Pengguna
                        </p>

                        <p id="user-role"
                           class="text-xs text-muted">
                            Pengguna
                        </p>
                    </div>
                </div>

                <a id="dashboard-link"
                   href="/adopter/dashboard"
                   class="rounded-full border border-border px-5 py-2.5 text-sm font-semibold text-dark transition hover:border-primary hover:bg-secondary">
                    Dashboard
                </a>

                <button id="logout-button"
                        type="button"
                        class="rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-hover">
                    Keluar
                </button>
            </div>
        </div>

        <button id="mobile-menu-button"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="flex h-11 w-11 items-center justify-center rounded-xl border border-border text-dark transition hover:bg-secondary md:hidden">

            <svg id="menu-open-icon"
                 xmlns="http://www.w3.org/2000/svg"
                 class="h-6 w-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

            <svg id="menu-close-icon"
                 xmlns="http://www.w3.org/2000/svg"
                 class="hidden h-6 w-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

    </div>

    <div id="mobile-menu"
         class="hidden border-t border-border bg-white px-5 pb-6 pt-4 md:hidden">

        <div class="flex flex-col gap-1">

            <a href="/"
               class="rounded-xl px-4 py-3 text-sm font-semibold text-primary transition hover:bg-secondary">
                Beranda
            </a>

            <a href="/#about"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-secondary hover:text-primary">
                Tentang Kami
            </a>

            <a href="/#categories"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-secondary hover:text-primary">
                Kategori
            </a>

            <a href="/pets"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-secondary hover:text-primary">
                Adopsi
            </a>

        </div>

        <div class="my-4 border-t border-border"></div>

        <div id="mobile-guest-menu" class="flex flex-col gap-3">
            <a href="/login"
               class="rounded-full border border-border px-5 py-3 text-center text-sm font-semibold text-dark transition hover:bg-secondary">
                Masuk
            </a>

            <a href="/register"
               class="rounded-full bg-primary px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-primary-hover">
                Daftar
            </a>
        </div>

        <div id="mobile-user-menu" class="hidden flex-col gap-3">

            <div class="flex items-center gap-3 rounded-2xl bg-soft p-4">
                <div id="mobile-user-avatar"
                     class="flex h-11 w-11 items-center justify-center rounded-full bg-white font-bold text-primary">
                    U
                </div>

                <div class="min-w-0">
                    <p id="mobile-user-name"
                       class="truncate text-sm font-bold text-dark">
                        Pengguna
                    </p>

                    <p id="mobile-user-role"
                       class="text-xs text-muted">
                        Pengguna
                    </p>
                </div>
            </div>

            <a id="mobile-dashboard-link"
               href="/adopter/dashboard"
               class="rounded-full border border-border px-5 py-3 text-center text-sm font-semibold text-dark transition hover:bg-secondary">
                Dashboard
            </a>

            <button id="mobile-logout-button"
                    type="button"
                    class="rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary-hover">
                Keluar
            </button>

        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const token = sessionStorage.getItem('petcare_token');

    let user = null;

    try {
        user = JSON.parse(
            sessionStorage.getItem('petcare_user') || 'null'
        );
    } catch (error) {
        user = null;
    }

    const guestMenu = document.getElementById('guest-menu');
    const userMenu = document.getElementById('user-menu');

    const mobileGuestMenu = document.getElementById('mobile-guest-menu');
    const mobileUserMenu = document.getElementById('mobile-user-menu');

    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    const openIcon = document.getElementById('menu-open-icon');
    const closeIcon = document.getElementById('menu-close-icon');

    function closeMobileMenu() {
        mobileMenu.classList.add('hidden');

        menuButton.setAttribute('aria-expanded', 'false');

        openIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
    }

    menuButton.addEventListener('click', function () {

        const isOpen = !mobileMenu.classList.contains('hidden');

        if (isOpen) {
            closeMobileMenu();
        } else {
            mobileMenu.classList.remove('hidden');

            menuButton.setAttribute('aria-expanded', 'true');

            openIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        }
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    if (!token || !user) {
        guestMenu.classList.remove('hidden');
        userMenu.classList.add('hidden');

        mobileGuestMenu.classList.remove('hidden');
        mobileUserMenu.classList.add('hidden');

        return;
    }

    guestMenu.classList.add('hidden');
    userMenu.classList.remove('hidden');

    mobileGuestMenu.classList.add('hidden');
    mobileUserMenu.classList.remove('hidden');

    const name = user.name || 'Pengguna';
    const role = user.role || 'adopter';

    const initial = name.trim().charAt(0).toUpperCase();

    const roleLabel = role === 'admin'
        ? 'Administrator'
        : 'Adopter';

    document.getElementById('user-name').textContent = name;
    document.getElementById('user-role').textContent = roleLabel;
    document.getElementById('user-avatar').textContent = initial;

    document.getElementById('mobile-user-name').textContent = name;
    document.getElementById('mobile-user-role').textContent = roleLabel;
    document.getElementById('mobile-user-avatar').textContent = initial;

    const dashboardLink = role === 'admin'
        ? '/admin/dashboard'
        : '/adopter/dashboard';

    const dashboardLabel = role === 'admin'
        ? 'Dashboard Admin'
        : 'Dashboard';

    document.getElementById('dashboard-link').href = dashboardLink;
    document.getElementById('dashboard-link').textContent = dashboardLabel;

    document.getElementById('mobile-dashboard-link').href = dashboardLink;
    document.getElementById('mobile-dashboard-link').textContent = dashboardLabel;

    async function logout(button) {

        const confirmed = confirm('Apakah Anda yakin ingin keluar?');

        if (!confirmed) return;

        button.disabled = true;
        button.textContent = 'Memproses...';

        try {
            const response = await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            if (!response.ok && response.status !== 401) {
                throw new Error('Logout gagal. Silakan coba lagi.');
            }

        } catch (error) {
            alert(error.message || 'Terjadi kesalahan saat logout.');

            button.disabled = false;
            button.textContent = 'Keluar';

            return;
        }

        sessionStorage.removeItem('petcare_token');
        sessionStorage.removeItem('petcare_user');

        window.location.href = '/';
    }

    document.getElementById('logout-button')
        .addEventListener('click', function () {
            logout(this);
        });

    document.getElementById('mobile-logout-button')
        .addEventListener('click', function () {
            logout(this);
        });

});
</script>
