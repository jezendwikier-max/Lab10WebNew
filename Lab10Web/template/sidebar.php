<nav>
<?php if (Auth::check()): ?>
    <p class="who">Masuk sebagai<br><strong><?= e(Auth::user()['nama']) ?></strong> (<?= e(Auth::user()['role']) ?>)</p>
    <a class="<?= isActive('dashboard/') ?>" href="<?= e(url('dashboard/index')) ?>">Dashboard</a>
    <a class="<?= isActive('profil/') ?>" href="<?= e(url('profil/index')) ?>">Profil</a>
    <a class="<?= isActive('artikel/') ?>" href="<?= e(url('artikel/index')) ?>">Data Artikel</a>
    <a class="<?= isActive('kategori/') ?>" href="<?= e(url('kategori/index')) ?>">Data Kategori</a>
    <?php if (Auth::isAdmin()): ?>
        <a class="<?= isActive('admin/') ?>" href="<?= e(url('admin/kelola')) ?>">Kelola (Admin)</a>
        <a class="<?= isActive('user/') ?>" href="<?= e(url('user/index')) ?>">Data Pengguna</a>
    <?php endif; ?>
    <a href="<?= e(url('auth/logout')) ?>">Logout</a>
<?php else: ?>
    <a class="<?= isActive('artikel/') ?>" href="<?= e(url('artikel/index')) ?>">Data Artikel</a>
    <a class="<?= isActive('auth/login') ?>" href="<?= e(url('auth/login')) ?>">Login</a>
    <a class="<?= isActive('auth/register') ?>" href="<?= e(url('auth/register')) ?>">Registrasi</a>
<?php endif; ?>
</nav>
