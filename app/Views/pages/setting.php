<?= $this->extend('layout/after_login_layout') ?>
<?= $this->section('content') ?>


<?= $this->include('components/header') ?>
<!--//app-header-->

<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <h1 class="app-page-title">Settings</h1>
            <hr class="mb-4">
            <div class="row g-4 settings-section">
                <div class="col-12 col-md-4">
                    <h3 class="section-title">Payment Method</h3>
                    <p class="">RazorPay</p>
                </div>
                <div class="col-12 col-md-8">
                    <div class="app-card app-card-settings shadow-sm p-4">

                        <div class="app-card-body">
                            <?php if (session('message') !== null) : ?>
                                <p class="text-danger"><?= session('message'); ?></p>
                            <?php endif; ?>
                            <form class="settings-form" method="post" action="<?php echo site_url('/admin/update-payment-key') ?>">
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label for="key_id" class="form-label">Key ID</label>
                                    <input type="text" name="key_id" class="form-control" id="key_id" value="<?php echo $payment_method['key_id']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="Key_secret" class="form-label">Key Secret</label>
                                    <input type="text" class="form-control" name="Key_secret" id="Key_secret" value="<?php echo $payment_method['key_secret']; ?>" required>
                                </div>
                                <button type="submit" name="saveChanges" class="btn app-btn-primary">Save
                                    Changes</button>
                            </form>
                        </div>
                        <!--//app-card-body-->

                    </div>
                    <!--//app-card-->
                </div>
            </div>
        </div>
        <!--//container-fluid-->
    </div>
    <!--//app-content-->

    <?= $this->include('components/footer') ?>

</div>
<!--//app-wrapper-->
<!--//app-wrapper-->

<?= $this->endSection() ?>