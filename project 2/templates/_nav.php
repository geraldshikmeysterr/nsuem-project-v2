<nav class="navbar px-4 mb-4" style="background-color:#1a1d27;border-bottom:1px solid #2e3250;">
    <span class="navbar-brand fw-bold text-white">Мой Проект</span>
    <div class="d-flex gap-2">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <a href="?page=admin" class="btn btn-sm btn-outline-danger">Админка</a>
            <?php endif; ?>
            <a href="?page=logout" class="btn btn-sm btn-outline-secondary">Выйти</a>
        <?php else: ?>
            <a href="?page=login" class="btn btn-sm btn-outline-light">Войти</a>
            <a href="?page=register" class="btn btn-sm btn-outline-secondary">Регистрация</a>
        <?php endif; ?>
    </div>
</nav>
