<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#home">Ortum</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#homeNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="homeNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                <?php foreach ($navLinks as $link): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= htmlspecialchars($link['href']); ?>"><?= htmlspecialchars($link['label']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="d-flex ms-lg-3 mt-3 mt-lg-0 gap-2">
                <a class="btn btn-outline-secondary" href="#pricing">See pricing</a>
                <a class="btn btn-primary" href="/dashboard.php">Login</a>
            </div>
        </div>
    </div>
</nav>
