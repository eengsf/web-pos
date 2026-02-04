<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: /web-pos/login");
    exit; 
}
$menu_aktif = 'kasir';
$header_menu_aktif = '';
include '../config.php';
if (!cekAksesMenu($con, $menu_aktif)) { header("Location: {$base_url}403"); exit; }
include '../layout/header.php';
include 'checkout-data.php';

?>
<?php if (isset($_GET['hapus']) && $_GET['hapus'] == 'success'): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Sukses',
    text: 'Data siswa berhasil dihapus',
    timer: 2000,
    showConfirmButton: false
});
</script>
<?php endif; ?>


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
                                                            <div class="col-md-6">
                                                                <div class="card">
                                                                    <div class="card-header fw-bold"><h3 class="pt-5">Ringkasan</h3></div>
                                                                    <div class="card-body">
                                                                        <table class="table table-sm">
                                                                            <?php foreach ($cart as $item): ?>
                                                                                <tr>
                                                                                    <td><?= $item['nama'] ?> (<?= $item['qty'] ?>x)</td>
                                                                                    <td class="text-end">
                                                                                        Rp <?= number_format($item['subtotal'],0,',','.') ?>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php endforeach; ?>
                                                                            <tr>
                                                                                <td>Subtotal</td>
                                                                                <td class="text-end">
                                                                                    Rp <?= number_format($grand_total,0,',','.') ?>
                                                                                </td>
                                                                            </tr>
                                                                            <?php if ($poin_cashback > 0): ?>
                                                                            <tr id="row_poin" style="display:none">
                                                                                <td>Potongan Poin</td>
                                                                                <td class="text-end text-danger">
                                                                                    - Rp <span id="poin_text"></span>
                                                                                </td>
                                                                            </tr>
                                                                            <?php endif; ?>
                                                                            <tr class="fw-bold border-top">
                                                                                <td>Total Bayar</td>
                                                                                <td class="text-end">
                                                                                    Rp <span id="total_bayar_text"></span>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="card">
                                                                    <div class="card-header fw-bold"><h3 class="pt-5">Pembayaran</h3></div>
                                                                    <div class="card-body">
                                                                        <div class="mb-3">
                                                                            <label>Customer</label>
                                                                            <select name="customer_id" id="customer_trx" class="form-control">
                                                                                <?php if(!empty($id_customer) && !empty($cust)){?>
                                                                                <option value="<?= $cust['id_customer'];?>">- <?= $cust['nama'];?> [<?= $cust['kode'];?>]-</option>
                                                                                <?php }else{?>
                                                                                <option value="">- Umum -</option>
                                                                                <?php }?>
                                                                            </select>
                                                                        </div>
                                                                        <?php if ($poin_cashback > 0): ?>
                                                                        <div class="mb-3">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="checkbox" id="redeemPoin">
                                                                                <label class="form-check-label" for="redeemPoin">
                                                                                    Gunakan Poin Cashback 
                                                                                    <strong>(Rp <?= number_format($poin_cashback,0,',','.') ?>)</strong>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                        <?php endif; ?>
                                                                        <button type="button" id="btnCheckout" class="btn btn-success w-100">
                                                                            Bayar
                                                                        </button>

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

$('#btnCheckout').on('click', function(){
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Simpan transaksi ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya'
    }).then((res)=>{
        if(res.isConfirmed){
            $('#formTrx').submit();
        }
    });
});
</script>

</script>



<?php
include '../layout/footer.php';
?>