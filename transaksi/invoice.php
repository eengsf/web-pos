<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: /web-pos/login");
    exit; 
}
$menu_aktif = 'transaksi';
$header_menu_aktif = '';
include '../config.php';
if (!cekAksesMenu($con, $menu_aktif)) { header("Location: {$base_url}403"); exit; }
include '../layout/header.php';
include 'invoice-data.php';

?>
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none !important;
    }
}
</style>



					<!--begin::Main-->
					<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						<!--begin::Content wrapper-->
						<div class="d-flex flex-column flex-column-fluid">
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<div id="kt_app_content_container" class="app-container container-xxl">
                                    <form method="post" id="formTrx">
                                        <input type="hidden" name="trx_id" value="<?= $trx_id ?>">
                                        <input type="hidden" name="trx_toko" value="<?= $toko_kode ?>">
                                        <input type="hidden" name="cart_json" id="cart_json">
                                        <input type="hidden" name="grand_total" id="grand_total_input">
                                        <input type="hidden" name="customer_id" value="<?= $data['customer_id'];?>">
                                        <input type="hidden" name="pakai_poin" id="pakai_poin" value="0">
                                        <input type="hidden" name="poin_dipakai" id="poin_dipakai" value="0">

                                        <div class="card card-flush">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <div class="card">
                                                                    <div class="card-body">

                                                                        <!-- HEADER -->
                                                                        <div class="text-center mb-4">
                                                                            <h3 class="fw-bold mb-1"><?= $data_toko['nama_toko'] ?? 'TOKO POS' ?></h3>
                                                                            <div><?= $data_toko['alamat_toko'] ?? '-' ?></div>
                                                                            <div>Telp: <?= $data_toko['telepon_toko'] ?? '-' ?></div>
                                                                        </div>

                                                                        <hr>

                                                                        <!-- INFO TRANSAKSI -->
                                                                        <div class="row mb-3">
                                                                            <div class="col-6">
                                                                                <div><strong>No Transaksi</strong></div>
                                                                                <div><?= $trx_id ?></div>
                                                                            </div>
                                                                            <div class="col-6 text-end">
                                                                                <div><strong>Tanggal</strong></div>
                                                                                <div><?= date('d/m/Y H:i', strtotime($data['tanggal'])) ?></div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <strong>Customer:</strong>
                                                                            <?= !empty($cust) ? $cust['nama'].' ('.$cust['kode'].')' : 'Umum' ?>
                                                                        </div>

                                                                        <!-- DETAIL ITEM -->
                                                                        <table class="table table-sm">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Item</th>
                                                                                    <th class="text-center">Qty</th>
                                                                                    <th class="text-end">Harga</th>
                                                                                    <th class="text-end">Subtotal</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach($cart as $item): ?>
                                                                                <tr>
                                                                                    <td><?= $item['nama'] ?></td>
                                                                                    <td class="text-center"><?= $item['qty'] ?></td>
                                                                                    <td class="text-end">Rp <?= number_format($item['harga'],0,',','.') ?></td>
                                                                                    <td class="text-end">Rp <?= number_format($item['subtotal'],0,',','.') ?></td>
                                                                                </tr>
                                                                                <?php endforeach; ?>
                                                                            </tbody>
                                                                        </table>

                                                                        <hr>

                                                                        <!-- TOTAL -->
                                                                        <table class="table table-borderless table-sm">
                                                                            <tr>
                                                                                <td>Subtotal</td>
                                                                                <td class="text-end">
                                                                                    Rp <?= number_format($data['total'],0,',','.') ?>
                                                                                </td>
                                                                            </tr>

                                                                            <?php if($data['cashback'] > 0): ?>
                                                                            <tr>
                                                                                <td>Potongan Poin</td>
                                                                                <td class="text-end text-danger">
                                                                                    - Rp <?= number_format($data['cashback'],0,',','.') ?>
                                                                                </td>
                                                                            </tr>
                                                                            <?php endif; ?>

                                                                            <tr class="fw-bold border-top">
                                                                                <td>Total Bayar</td>
                                                                                <td class="text-end">
                                                                                    Rp <?= number_format($data['total_bayar'],0,',','.') ?>
                                                                                </td>
                                                                            </tr>
                                                                        </table>

                                                                        <div class="text-center mt-4">
                                                                            <strong>Status:</strong>
                                                                            <span class="badge badge-success">LUNAS</span>
                                                                        </div>

                                                                        <hr>

                                                                        <!-- FOOTER -->
                                                                        <div class="text-center small">
                                                                            Terima kasih telah berbelanja 🙏<br>
                                                                            Barang yang sudah dibeli tidak dapat dikembalikan
                                                                        </div>

                                                                        <!-- ACTION -->
                                                                        <div class="d-flex gap-2 mt-4 no-print">
                                                                            <button onclick="window.print()" type="button" class="btn btn-info w-50"> <i class="fa fa-print"></i>
                                                                                Cetak
                                                                            </button>
                                                                            <a href="<?= $base_url ?>transaksi" class="btn btn-secondary w-50">
                                                                                Kembali
                                                                            </a>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Card body-->
                                        </div>
                                    </form>
									
									<!--end::Products-->
								</div>
								<!--end::Content container-->
							</div>
							<!--end::Content-->
						</div>
						<!--end::Content wrapper-->
						
					</div>

<script>
const cart = <?= json_encode($cart) ?>;
const subtotal = <?= $grand_total ?>;
const poinCashback = <?= (int)$poin_cashback ?>;

let totalBayar = subtotal;

function formatRp(n){
    return n.toLocaleString('id-ID');
}

function hitungTotal() {
    let pakaiPoin = $('#redeemPoin').is(':checked');

    if (pakaiPoin) {
        let potongan = Math.min(poinCashback, subtotal);
        totalBayar = subtotal - potongan;

        $('#row_poin').show();
        $('#poin_text').text(formatRp(potongan));

        $('#pakai_poin').val(1);
        $('#poin_dipakai').val(potongan);
    } else {
        totalBayar = subtotal;

        $('#row_poin').hide();
        $('#pakai_poin').val(0);
        $('#poin_dipakai').val(0);
    }

    $('#total_bayar_text').text(formatRp(totalBayar));
    $('#grand_total_input').val(totalBayar);
}

$('#redeemPoin').on('change', hitungTotal);

// init
$('#cart_json').val(JSON.stringify(cart));
hitungTotal();

</script>



<?php
include '../layout/footer-invoice.php';
?>