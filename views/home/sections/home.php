<section class="hero-section text-center text-lg-start py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p class="text-primary text-uppercase fw-semibold small mb-3">Customer operations platform</p>
                <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($hero['title']); ?></h1>
                <p class="lead text-muted mb-4"><?= htmlspecialchars($hero['subtitle']); ?></p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a class="btn btn-primary btn-lg" href="<?= htmlspecialchars($hero['primaryCta']['href']); ?>"><?= htmlspecialchars($hero['primaryCta']['label']); ?></a>
                    <a class="btn btn-outline-dark btn-lg" href="<?= htmlspecialchars($hero['secondaryCta']['href']); ?>"><?= htmlspecialchars($hero['secondaryCta']['label']); ?></a>
                </div>
            </div>
            <div class="col-lg-5 ms-lg-auto mt-5 mt-lg-0">
                <div class="home-card shadow-lg rounded-4 p-4">
                    <p class="text-muted small mb-1">Next best action</p>
                    <h5>Reconnect with Northwind</h5>
                    <p class="text-muted">Deal idle for 12 days. Send renewal playbook?</p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary flex-fill">Remind me later</button>
                        <button class="btn btn-primary flex-fill">Send now</button>
                    </div>
                    <hr>
                    <p class="text-muted small mb-1">Live metrics</p>
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-uppercase small text-muted mb-1">Win rate</p>
                            <h4>27%</h4>
                        </div>
                        <div>
                            <p class="text-uppercase small text-muted mb-1">Forecast</p>
                            <h4>$312k</h4>
                        </div>
                        <div>
                            <p class="text-uppercase small text-muted mb-1">Cycle</p>
                            <h4>23d</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-primary fw-semibold mb-2">Why Ortum</p>
            <h2 class="fw-bold">Everything revenue teams need in one workspace</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($features as $feature): ?>
                <div class="col-md-4">
                    <div class="feature-card h-100 p-4 rounded-4 shadow-sm">
                        <div class="icon-circle mb-3">
                            <i class="bi <?= htmlspecialchars($feature['icon']); ?>"></i>
                        </div>
                        <h5><?= htmlspecialchars($feature['title']); ?></h5>
                        <p class="text-muted mb-0"><?= htmlspecialchars($feature['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="pricing" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-primary fw-semibold mb-2">Pricing</p>
            <h2 class="fw-bold">Flexible plans that scale with you</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($pricing as $plan): ?>
                <div class="col-md-4">
                    <div class="pricing-card h-100 p-4 rounded-4 <?= !empty($plan['highlight']) ? 'highlight' : 'shadow-sm'; ?>">
                        <p class="text-uppercase small text-muted mb-1"><?= htmlspecialchars($plan['name']); ?></p>
                        <h3 class="fw-bold mb-0"><?= htmlspecialchars($plan['price']); ?></h3>
                        <p class="text-muted"><?= htmlspecialchars($plan['per']); ?></p>
                        <ul class="list-unstyled mb-4">
                            <?php foreach ($plan['features'] as $item): ?>
                                <li class="mb-2"><i class="bi bi-check-lg text-primary me-2"></i><?= htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button class="btn <?= !empty($plan['highlight']) ? 'btn-primary' : 'btn-outline-secondary'; ?> w-100">
                            <?= !empty($plan['highlight']) ? 'Start trial' : 'Contact sales'; ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
