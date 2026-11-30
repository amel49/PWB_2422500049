<div class="container mb-3 mt-4">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-1 text-center">
            <h4>Profil Saya</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-small">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">profil</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header fw-bold">Data Pelanggan</div>
                <div class="card-body">
                    <?php if (!empty($pelanggan)) : ?>
                        <table class="table table-borderless mb-0">
                            <tr><th style="width:30%">Nama Lengkap</th><td><?= html_escape($pelanggan['nama_pelanggan']) ?></td></tr>
                            <tr><th>Email</th><td><?= html_escape($pelanggan['email']) ?></td></tr>
                            <tr><th>No Telpon</th><td><?= html_escape($pelanggan['telp_pelanggan']) ?></td></tr>
                            <tr><th>Alamat</th><td><?= html_escape($pelanggan['alamat']) ?></td></tr>
                            <tr><th>Kota</th><td><?= html_escape($pelanggan['kota']) ?></td></tr>
                            <tr><th>Kode Pos</th><td><?= html_escape($pelanggan['kode_pos']) ?></td></tr>
                            <tr><th>Provinsi</th><td><?= html_escape($pelanggan['provinsi']) ?></td></tr>
                        </table>
                    <?php else : ?>
                        <p class="text-muted mb-0">Data pelanggan tidak ditemukan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
