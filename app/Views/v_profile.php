<?= $this->extend('layout') ?>
<?= $this->section('content') ?>


<main id="main" class="main">
    

    <section class="section profile">
        <div class="card">
            <div class="card-body pt-3">
                <h5 class="card-title">Profile Information</h5>
                <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 label text-primary fw-bold">Username</div>
                    <div class="col-lg-9 col-md-8"><?= session()->get('username'); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 label text-primary fw-bold">Role</div>
                    <div class="col-lg-9 col-md-8"><span class="badge bg-danger"><?= session()->get('role'); ?></span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 label text-primary fw-bold">Email</div>
                    <div class="col-lg-9 col-md-8 text-primary"><?= session()->get('email'); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 label text-primary fw-bold">Login Time</div>
                    <div class="col-lg-9 col-md-8"><?= session()->get('login_time') ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 label text-primary fw-bold">Status</div>
                    <div class="col-lg-9 col-md-8">
                        <span class="badge bg-success">
                            <?= session()->get('isLoggedIn') ? 'Sudah Login' : 'Belum Login'; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?= $this->endSection(); ?>