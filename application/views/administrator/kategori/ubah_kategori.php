<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Kota</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/Kota2422500049') ?>">Kota</a></li>
                        <li class="breadcrumb-item active">Ubah Kota</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Form Ubah Kota</h5>
                            <p class="card-text">
                                <form method="post" action="<?= base_url('admin/Kota2422500049/proses_ubah') ?>">
                                    <input type="hidden" name="id_kota" value="<?= $kota->id ?>">

                                    <div class="mb-3">
                                        <label for="nama_kota" class="form-label">Nama Kota</label>
                                        <input type="text" class="form-control" name="nama_kota" id="nama_kota" value="<?= $kota->nama ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="deskripsi_kota" class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi_kota" id="deskripsi_kota" cols="30" rows="10" class="form-control"><?= $kota->deskripsi ?></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    <a href="<?= base_url('admin/Kota2422500049') ?>" class="btn btn-danger">Kembali</a>
                                </form>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>