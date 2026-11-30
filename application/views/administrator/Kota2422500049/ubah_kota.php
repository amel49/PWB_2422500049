<!-- Content Wrapper -->
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Kota</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('index.php/admin') ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('index.php/admin/kota') ?>">Kota</a>
                        </li>
                        <li class="breadcrumb-item active">Ubah Kota</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Form Ubah Kota</h5>

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger mt-4"><?= $error ?></div>
                            <?php endif; ?>

                            <form method="post" class="mt-4">

                                <div class="mb-3">
                                    <label for="nama_kota049" class="form-label">Nama Kota</label>
                                    <input type="text"
                                           class="form-control"
                                           name="nama_kota049"
                                           id="nama_kota049"
                                           value="<?= set_value('nama_kota049', $kota['nama_kota049']) ?>">
                                    <?= form_error('nama_kota049', '<small class="text-danger">', '</small>') ?>
                                </div>

                                <div class="mb-3">
                                    <label for="jenis_kota049" class="form-label">Jenis Kota</label>
                                    <input type="text"
                                           class="form-control"
                                           name="jenis_kota049"
                                           id="jenis_kota049"
                                           value="<?= set_value('jenis_kota049', $kota['jenis_kota049']) ?>">
                                    <?= form_error('jenis_kota049', '<small class="text-danger">', '</small>') ?>
                                </div>

                                <div class="mb-3">
                                    <label for="provinsi049" class="form-label">Provinsi</label>
                                    <input type="text"
                                           class="form-control"
                                           name="provinsi049"
                                           id="provinsi049"
                                           value="<?= set_value('provinsi049', $kota['provinsi049']) ?>">
                                    <?= form_error('provinsi049', '<small class="text-danger">', '</small>') ?>
                                </div>

                                <div class="mb-3">
                                    <label for="status049" class="form-label">Status</label>
                                    <input type="text"
                                           class="form-control"
                                           name="status049"
                                           id="status049"
                                           value="<?= set_value('status049', $kota['status049']) ?>">
                                    <?= form_error('status049', '<small class="text-danger">', '</small>') ?>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="<?= base_url('index.php/admin/kota') ?>"
                                   class="btn btn-danger">
                                    Kembali
                                </a>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>