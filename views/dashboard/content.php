<div class="d-flex flex-wrap align-items-center gap-3 mb-4">
    <div>
        <p class="text-muted mb-1">This week</p>
        <h2 class="mb-0">Revenue focus</h2>
    </div>
    <div class="ms-auto d-flex gap-2">
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel me-1"></i> Filters</button>
        <button class="btn btn-primary"><i class="bi bi-upload me-1"></i> Export</button>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small">New leads</p>
                <h3><?= $kpis['new_leads']; ?></h3>
                <span class="text-success"><i class="bi bi-arrow-up"></i> +12% vs last week</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small">Conversion rate</p>
                <h3><?= $kpis['conversion_rate']; ?>%</h3>
                <span class="text-success"><i class="bi bi-arrow-up"></i> +3.4% MoM</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small">Active deals</p>
                <h3><?= $kpis['active_deals']; ?></h3>
                <span class="text-danger"><i class="bi bi-arrow-down"></i> 2 deals slipped</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small">Forecast</p>
                <h3>$<?= number_format($kpis['forecast']); ?></h3>
                <span class="text-success"><i class="bi bi-arrow-up"></i> +$12k QoQ</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Pipeline health</span>
                <button class="btn btn-sm btn-outline-secondary">View board</button>
            </div>
            <div class="card-body">
                <canvas id="pipelineChart" height="180"></canvas>
                <div class="row text-center mt-3">
                    <?php foreach ($pipeline as $stage): ?>
                        <div class="col-6 col-sm-3 mb-3">
                            <p class="text-muted small mb-1"><?= htmlspecialchars($stage['stage']); ?></p>
                            <h5 class="mb-0">$<?= number_format($stage['value']); ?></h5>
                            <small class="text-muted"><?= $stage['count']; ?> deals</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Upcoming tasks</span>
                <button class="btn btn-sm btn-outline-secondary">Add</button>
            </div>
            <div class="card-body">
                <?php foreach ($tasks as $task): ?>
                    <div class="d-flex align-items-center mb-3">
                        <div class="task-indicator me-3"></div>
                        <div>
                            <p class="mb-1 fw-semibold small"><?= htmlspecialchars($task['title']); ?></p>
                            <small class="text-muted"><?= htmlspecialchars($task['owner']); ?> • Due <?= htmlspecialchars($task['due']); ?></small>
                        </div>
                        <button class="btn btn-sm btn-outline-success ms-auto"><i class="bi bi-check"></i></button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Recent contacts</span>
                <button class="btn btn-sm btn-outline-secondary">See all</button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($contact['name'] ?? ($contact['first_name'] ?? 'Unknown')); ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($contact['email'] ?? ''); ?></small>
                                </td>
                                <td><?= htmlspecialchars($contact['company'] ?? ($contact['account_name'] ?? '—')); ?></td>
                                <td>
                                    <span class="badge bg-<?= ($contact['status'] ?? '') === 'Active' ? 'success' : 'secondary'; ?>">
                                        <?= htmlspecialchars($contact['status'] ?? 'Pending'); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary">Open</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Activity feed</span>
                <button class="btn btn-sm btn-outline-secondary">Customize</button>
            </div>
            <div class="card-body">
                <?php foreach ($activities as $activity): ?>
                    <div class="d-flex mb-4">
                        <div class="avatar me-3">
                            <span><?= strtoupper(substr($activity['owner'], 0, 2)); ?></span>
                        </div>
                        <div>
                            <p class="mb-1"><strong><?= htmlspecialchars($activity['owner']); ?></strong> <?= htmlspecialchars($activity['action']); ?> <strong><?= htmlspecialchars($activity['target']); ?></strong></p>
                            <small class="text-muted"><?= htmlspecialchars($activity['timestamp']); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
