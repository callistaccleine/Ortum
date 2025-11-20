<footer class="bg-dark text-white py-5 mt-5">
    <div class="container d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
        <div>
            <h5 class="fw-bold">Ortum CRM</h5>
            <p class="mb-0 text-white-50">Powered by Supabase + PHP. Built for modern GTM teams.</p>
        </div>
        <ul class="list-inline mb-0">
            <?php foreach ($footerLinks as $link): ?>
                <li class="list-inline-item"><a class="text-white-50 text-decoration-none" href="<?= htmlspecialchars($link['href']); ?>"><?= htmlspecialchars($link['label']); ?></a></li>
            <?php endforeach; ?>
        </ul>
        <small class="text-white-50">© <?= date('Y'); ?> Ortum Labs</small>
    </div>
</footer>
