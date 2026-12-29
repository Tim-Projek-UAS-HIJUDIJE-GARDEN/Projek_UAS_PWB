<style>
    .order-card {
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin-bottom: 18px;
        background: #fff;
    }

    .order-header {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }

    .order-body {
        padding: 12px;
    }

    .order-footer {
        padding: 12px;
        border-top: 1px solid #dee2e6;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .product-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 3px;
        margin-right: 12px;
    }

    .product-table th {
        background: #f8f9fa;
        font-weight: 600;
    }

    .product-table td,
    .product-table th {
        vertical-align: middle;
        padding: 10px;
    }

    .order-number {
        color: #2875bd;
        font-weight: bold;
        text-decoration: none;
    }

    .order-total {
        color: #2875bd;
        font-weight: bold;
    }
</style>

<div class="container mb-4 mt-4">

    <h2 class="mb-4">Histori Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (!empty($pesanan)): ?>

        <?php foreach ($pesanan as $index => $order): ?>

            <div class="order-card">

                <!-- Header Pesanan -->
                <div class="order-header">
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <a href="javascript:void(0)" class="order-number">
                                Pesanan #<?= $index + 1 ?>
                            </a>

                            <br>

                            <small class="text-muted">
                                Tanggal:
                                <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                            </small>
                        </div>

                        <span class="badge bg-primary">
                            <?= count($order['produk']) ?> jenis produk
                        </span>

                    </div>
                </div>

                <!-- Detail Produk -->
                <div class="order-body">

                    <div class="table-responsive">
                        <table class="table product-table mb-0">

                            <thead>
                                <tr>
                                    <th style="width:45%">Produk</th>
                                    <th style="width:18%">Harga</th>
                                    <th style="width:12%">Jumlah</th>
                                    <th style="width:25%">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($order['produk'] as $item): ?>

                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">

                                                <?php if (!empty($item['gambar'])): ?>
                                                    <img
                                                        src="<?= htmlspecialchars($item['gambar']) ?>"
                                                        alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                                        class="product-img"
                                                    >
                                                <?php endif; ?>

                                                <strong>
                                                    <?= htmlspecialchars($item['nama_produk']) ?>
                                                </strong>

                                            </div>
                                        </td>

                                        <td>
                                            Rp <?= number_format(isset($item['harga']) ? $item['harga'] : 0, 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            <?= (int) $item['jumlah'] ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format(
                                                (isset($item['harga']) ? $item['harga'] : 0) * $item['jumlah'],
                                                0, ',', '.'
                                            ) ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>
                    </div>

                </div>

                <!-- Footer Pesanan -->
                <div class="order-footer">

                    <div>
                        <small class="text-muted">Total Pesanan</small>
                        <br>

                        <strong class="order-total">
                            Rp <?= number_format(isset($order['total_pesanan']) ? $order['total_pesanan'] : 0, 0, ',', '.') ?>
                        </strong>
                    </div>

                    <div>

                        <!-- STATUS PEMBAYARAN -->
                        <?php if ((isset($order['status_pembayaran']) ? $order['status_pembayaran'] : '') === 'Bayar'): ?>

                            <span class="badge bg-success">
                                <i class="fas fa-check-circle"></i>
                                Sudah Dibayar
                            </span>

                        <?php else: ?>

                            <span class="badge bg-warning text-dark">
                                Menunggu Pembayaran
                            </span>

                        <?php endif; ?>

                        <br><br>

                        <!-- INFORMASI PENGIRIMAN -->
                        <?php if ((isset($order['status_pembayaran']) ? $order['status_pembayaran'] : '') === 'Bayar'): ?>

                            <?php if (!empty($order['pengiriman'])): ?>

                                <div class="mb-2">

                                    <span class="badge bg-info text-dark">
                                        <i class="fas fa-truck"></i>
                                        Sudah Dikirim
                                    </span>

                                    <div class="mt-2">
                                        <small class="text-muted">
                                            Ekspedisi:
                                        </small>

                                        <strong>
                                            <?= htmlspecialchars(isset($order['pengiriman']['ekspedisi']) ? $order['pengiriman']['ekspedisi'] : '-') ?>
                                        </strong>
                                    </div>

                                    <div>
                                        <small class="text-muted">
                                            Nomor Resi:
                                        </small>

                                        <strong>
                                            <?= htmlspecialchars(isset($order['pengiriman']['no_resi']) ? $order['pengiriman']['no_resi'] : '-') ?>
                                        </strong>
                                    </div>

                                    <div>
                                        <small class="text-muted">
                                            Tanggal Kirim:
                                        </small>

                                        <?= htmlspecialchars(isset($order['pengiriman']['tanggal_kirim']) ? $order['pengiriman']['tanggal_kirim'] : '-') ?>
                                    </div>

                                </div>

                            <?php else: ?>

                                <div class="mb-2">
                                    <span class="badge bg-secondary">
                                        Belum Dikirim
                                    </span>

                                    <br>

                                    <small class="text-muted">
                                        Sudah bayar, menunggu pengiriman.
                                    </small>
                                </div>

                            <?php endif; ?>

                        <?php else: ?>

                            <small class="text-muted">
                                Status kirim muncul setelah bayar.
                            </small>

                        <?php endif; ?>

                        <br>

                        <!-- TOMBOL PEMBAYARAN -->
                        <?php if ((isset($order['status_pembayaran']) ? $order['status_pembayaran'] : '') !== 'Bayar'): ?>

                            <a
                                href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>"
                                class="btn btn-success btn-sm"
                            >
                                <i class="fas fa-money-bill-wave"></i>
                                Bayar Pesanan
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="alert alert-info">
            Belum ada pesanan.
        </div>

    <?php endif; ?>

</div>