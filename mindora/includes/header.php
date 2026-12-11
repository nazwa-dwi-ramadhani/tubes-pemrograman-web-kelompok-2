    <header class="navbar fixed-top bg-body border-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="navbar-brand fw-bold fs-4">
            <?php $gelap = ($_COOKIE['tema'] ?? '') === 'gelap'; ?>
            <img id="logo" src="../assets/image/<?= $gelap ? 'mindora-dark.png' : 'mindora-light.png' ?>" alt="Logo Mindora" width="30" height="24" class="d-inline-block align-text-top">
            Mindora
        </span>
    
        

        <?php if (!empty($_SESSION['id_akun']) && !empty($_SESSION['role'])): ?>
            <div>
                <span class="small text-body-secondary me-2">
                    <?= h($_SESSION['nama'] ?? '') ?>
                    <span class="badge text-bg-primary ms-2"><?= h(ucfirst($_SESSION['role'] ?? '')) ?></span>
                </span>
                <a class="btn btn-outline-danger btn-sm" href="../logout.php">Keluar</a>
                
                <button type="button" id="btnTema" class="btn btn-outline-secondary btn-sm" title="Ganti tema">
                    <?= $gelap ? '☀️' : '🌙' ?>
                </button>
            </div>
        <?php endif; ?>
        </div>
    </header>