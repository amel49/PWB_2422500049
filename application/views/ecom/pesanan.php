<style>
    .product-img {
        width: 60px;
        height: auto;
    }
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>
    <?php if ($this->session->flashdata('message')) : ?>
        <?= $this->session->flashdata('message') ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order) : ?>
        <div class="card mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-start">
                <div>
                    <div>Pesanan #<?= $order['id_pesanan'] ?></div>
                    <small class="text-muted">Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?></small>
                </div>
                <span class="badge bg-primary"><?= count($order['produk']) ?> jenis produk</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item) : ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if (!empty($item['gambar'])) : ?>
                                            <img src="<?= $item['gambar'] ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($item['harga'] ?? 0) ?></td>
                                <td><?= $item['jumlah'] ?></td>
                                <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <small class="text-muted d-block">Total Pesanan</small>
                    <span class="text-primary fs-6">Rp <?= number_format($order['total_pesanan']) ?></span>
                </div>
            </div>

            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar') : ?>
                        <?php if (!empty($order['pengiriman'])) : ?>
                            <small class="text-muted">Pengiriman:</small><br>
                            <span class="badge bg-info">
                                <?= htmlspecialchars($order['pengiriman']['ekspedisi'] ?? '-') ?> - <?= htmlspecialchars($order['pengiriman']['no_resi'] ?? '-') ?>
                            </span>
                            <small class="text-muted">(<?= htmlspecialchars($order['pengiriman']['tanggal_kirim'] ?? '-') ?>)</small>
                        <?php else : ?>
                            <small class="text-muted">Sudah bayar, menunggu pengiriman.</small>
                        <?php endif; ?>
                    <?php else : ?>
                        <small class="text-muted">Status kirim muncul setelah bayar.</small>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar') : ?>
                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                            <i class="fas fa-check-circle"></i>
                            Sudah dibayar
                        </button>
                    <?php else : ?>
                        <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-money-bill-wave"></i>
                            Bayar Pesanan
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>