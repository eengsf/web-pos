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

$sql_prov = "SELECT * FROM m_provinsi ORDER BY provinsi_nama ASC";
$result_prov = $con->query($sql_prov);

$toko_kode = $_SESSION['toko_kode'];

$sqlProduk = "SELECT * 
              FROM produk 
              WHERE toko_kode = ?
              ORDER BY nama ASC";

$stmtP = $con->prepare($sqlProduk);
$stmtP->bind_param("s", $toko_kode);
$stmtP->execute();
$produk = $stmtP->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode_transaksi = $_POST['trx_id'];
    $toko_kode      = $_POST['trx_toko'];
    $customer_id    = $_POST['customer_id'] ?: NULL;
    $user_id        = $_SESSION['user_id'];
    $total          = $_POST['grand_total'];
    $cart           = json_decode($_POST['cart_json'], true);

    if (empty($cart)) {
        die('Cart kosong');
    }

    $con->begin_transaction();

    try {

        /* =====================
           INSERT TRANSAKSI
        ======================*/
        $sqlTrx = "INSERT INTO transaksi 
            (kode_transaksi, toko_kode, customer_id, user_id, tanggal, total)
            VALUES (?, ?, ?, ?, NOW(), ?)";

        $stmt = $con->prepare($sqlTrx);
        $stmt->bind_param(
            "sssii",
            $kode_transaksi,
            $toko_kode,
            $customer_id,
            $user_id,
            $total
        );
        $stmt->execute();

        /* =====================
           INSERT DETAIL
        ======================*/
        $sqlDetail = "INSERT INTO transaksi_detail
            (kode_transaksi, produk_id, harga, qty, subtotal)
            VALUES (?, ?, ?, ?, ?)";

        $stmtD = $con->prepare($sqlDetail);

        foreach ($cart as $produk_id => $item) {
            $subtotal = $item['qty'] * $item['harga'];

            $stmtD->bind_param(
                "siiii",
                $kode_transaksi,
                $produk_id,
                $item['harga'],
                $item['qty'],
                $subtotal
            );
            $stmtD->execute();
        }

        $con->commit();

        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Transaksi berhasil disimpan'
            }).then(() => {
                window.location.href = '{$base_url}kasir/checkout?v=".$kode_transaksi."';
            });
        </script>";

    } catch (Exception $e) {
        $con->rollback();
        echo 'Gagal transaksi: ' . $e->getMessage();
    }
}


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

<style>
#customer_trx + .select2-container .select2-selection--single {
    height: 45px !important;
}
#customer_trx + .select2-container .select2-selection__rendered {
    line-height: 45px !important;
}
#customer_trx + .select2-container .select2-selection__arrow {
    height: 45px !important;
}
.product-card {
    cursor: pointer;
    border: 1px solid #eee;
    transition: all .2s;
}
.product-card:hover {
    transform: scale(1.03);
    border-color: #0dcaf0;
    box-shadow: 0 0 10px rgba(13,202,240,.3);
}
</style>

					<!--begin::Main-->
					<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						<!--begin::Content wrapper-->
						<div class="d-flex flex-column flex-column-fluid">
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<div id="kt_app_content_container" class="app-container container-xxl">
                                    <form method="post" id="formTrx">
                                        <input type="hidden" name="cart_json" id="cart_json">
                                        <input type="hidden" name="grand_total" id="grand_total_input">

                                        <div class="card card-flush">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-2">
                                                        <input type="text" readonly name="trx_id" class="form-control" style="background-color:#f5f7fa;color:#6c757d;border:1px dashed #ced4da;cursor:not-allowed;" value="TRX<?= $_SESSION['user_id'].date('ymdhis')?>">
                                                    </div>
                                                    <div class="col-2">
                                                        <input type="text" readonly name="trx_toko" class="form-control" style="background-color:#f5f7fa;color:#6c757d;border:1px dashed #ced4da;cursor:not-allowed;" value="<?= $_SESSION['toko_kode']?>">
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="row">
                                                            <div class="col-9">
                                                                <div class="input-group">
                                                                    <select name="customer_id" id="customer_trx" class="form-control">
                                                                        <option value="">-Pilih Customer Transaksi-</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-1">
                                                                <button type="button" id="refreshCustomer" class="btn btn-warning btn-sm mt-2"><span class="fa fa-refresh"></span></button>
                                                            </div>
                                                            <div class="col-1">
                                                                <button id="addCustomer" type="button"
                                                                    class="btn btn-info btn-sm mt-2"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalCustomer">
                                                                    <span class="fa fa-plus"></span>
                                                                </button>
                                                            </div>
                                                            <div class="col-1">
                                                                <button type="button"
                                                                    class="btn btn-success btn-sm mt-2"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalHistoryTransaksi">
                                                                    <i class="fa fa-history"></i>
                                                                </button>


                                                            </div>

                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-2 text-end">
                                                        <span class="text-success text-right"><?= date('l, d-m-Y')?></span>
                                                    </div>
                                                </div>

                                                <div class="row mt-4">
                                                    <div class="col-7">
                                                        <div class="card card-flush">
                                                            
                                                            <div class="card-body" style="max-height:65vh;overflow-y:auto;">
                                                                <div class="row">
                                                                    <div class="mb-3 d-flex gap-2">
    <input type="text" id="searchProduk"
        class="form-control"
        placeholder="Cari produk (min 3 huruf)...">

    <button type="button"
        class="btn btn-info"
        onclick="openScanner()">
        <i class="fa fa-camera"></i>
    </button>
</div>

                                                                    <div id="produkList"></div>
                                                                    <nav><ul class="pagination justify-content-center mt-3" id="produkPagination"></ul></nav>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-5">
                                                        <div class="card card-flush">
                                                            <div class="card-header">
                                                                <h5 class="card-title text-info">
                                                                    <i class="fa fa-shopping-cart"></i> Transaksi
                                                                </h5>
                                                            </div>

                                                            <div class="card-body p-0" style="max-height:50vh;overflow-y:auto;">
                                                                <table class="table table-bordered mb-0" id="cartTable">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th>Produk & QTY</th>
                                                                            <th width="100">Harga</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>
                                                            </div>

                                                            <div class="card-footer text-end">
                                                                <h5>
                                                                    Total :
                                                                    <span class="text-success" id="grandTotal">Rp 0</span>
                                                                </h5>
                                                                <button type="submit" class="btn btn-success btn-sm">
                                                                    <i class="fa fa-save"></i> Simpan Transaksi
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                            <!--end::Card body-->
                                        </div>
                                    </form>
                                    <?php include 'customer-modal.php';?>
									
									<!--end::Products-->
								</div>
								<!--end::Content container-->
							</div>
							<!--end::Content-->
						</div>
						<!--end::Content wrapper-->
						
					</div>

<div class="modal fade" id="modalScanner" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-qrcode"></i> Scan Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    onclick="stopScanner()"></button>
            </div>

            <div class="modal-body text-center">
                <div id="reader" style="width:100%"></div>
                <div class="text-muted mt-2">
                    Arahkan kamera ke barcode / QR produk
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode;

    function openScanner() {
        $('#modalScanner').modal('show');

        html5QrCode = new Html5Qrcode("reader");

        Html5Qrcode.getCameras().then(devices => {
            if (devices && devices.length) {
                html5QrCode.start(
                    devices[0].id,
                    {
                        fps: 10,
                        qrbox: 250
                    },
                    qrCodeMessage => {
                        onScanSuccess(qrCodeMessage);
                    },
                    errorMessage => {
                        // ignore scan error
                    }
                );
            }
        }).catch(err => {
            alert('Kamera tidak tersedia');
        });
    }

    function stopScanner() {
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                html5QrCode.clear();
            });
        }
    }

    
    function onScanSuccess(code) {

        stopScanner();
        $('#modalScanner').modal('hide');

        $.ajax({
            url: '<?= $path_ajax ?>ajax/get_produk_by_barcode.php',
            type: 'GET',
            dataType: 'json',
            data: { barcode: code },
            success: function(res) {
                if (!res || !res.id_produk) {
                    Swal.fire('Produk tidak ditemukan');
                    return;
                }

                addProduk(
                    res.id_produk,
                    res.nama,
                    res.harga
                );

                Swal.fire({
                    icon: 'success',
                    title: 'Produk ditambahkan',
                    text: res.nama,
                    timer: 1200,
                    showConfirmButton: false
                });
            }
        });
    }


</script>
<script>
let currentPage = 1;

function loadProduk(page = 1) {
    let search = $('#searchProduk').val();

    $.ajax({
        url: '<?= $path_ajax ?>ajax/get_produk.php',
        type: 'GET',
        dataType: 'json',
        data: {
            page: page,
            search: search
        },
        success: function(res) {
            let html = '<div class="row">';
            if (res.data.length === 0) {
                html += `<div class="col-12 text-center text-muted">
                            Produk tidak ditemukan
                         </div>`;
            }

            $.each(res.data, function(i, p) {
                let foto = (p.foto && p.foto !== '') ? p.foto : '<?= $base_url;?>assets/default-product.png';
                html += `
                <div class="col-md-4 mb-3">
                    <div class="card product-card h-100"
                        onclick="addProduk('${p.id_produk}','${p.nama}',${p.harga})">
                        <div class="card-body text-center">
                            <div class="row">
                                <div class="col-12">
                                    <img src="${p.foto}" width="80" height="80" onerror="this.src='<?= $base_url;?>assets/default-product.png'">
                                </div>
                                <div class="col-12">
                                    <label class="fs-6">${p.nama}</label>
                                </div>
                                <div class="col-12">
                                    <span class="badge bg-success text-white">
                                        Rp ${Number(p.harga).toLocaleString('id-ID')}
                                    </span>
                                </div>
                                <div class="col-12">
                                <div class="text-muted mt-1 fs-8">
                                        Stok: ${p.stok}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            });

            html += '</div>';
            $('#produkList').html(html);

            renderPagination(res.pages, res.page);
        }
    });
}

function renderPagination(totalPages, page) {
    let pag = '';
    for (let i = 1; i <= totalPages; i++) {
        pag += `
        <li class="page-item ${i === page ? 'active' : ''}">
            <a href="#" class="page-link text-info"
               onclick="event.preventDefault(); loadProduk(${i})">${i}</a>
        </li>`;
    }
    $('#produkPagination').html(pag);
}

/* SEARCH ON TYPE (>=3 CHAR) */
let typingTimer;
$('#searchProduk').on('keyup', function() {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(function() {
        if ($('#searchProduk').val().length >= 3 || $('#searchProduk').val().length === 0) {
            loadProduk(1);
        }
    }, 400);
});

/* LOAD PERTAMA */
$(document).ready(function() {
    loadProduk();
});

let cart = {};

function addProduk(id, nama, harga) {
    if (cart[id]) {
        cart[id].qty++;
    } else {
        cart[id] = {
            nama: nama,
            harga: harga,
            qty: 1
        };
    }
    renderCart();
}

function renderCart() {
    let tbody = $('#cartTable tbody');
    tbody.empty();
    let total = 0;
    $.each(cart, function(id, item) {
        let subtotal = item.qty * item.harga;
        total += subtotal;
        tbody.append(`
            <tr>
                <td>
                    <table class="table table-bordered">
                        <tr>
                            <td colspan="3">
                            ${item.nama}
                            <input type="hidden" name="produk_id[]" value="${item.id}">
                            </td>
                        </tr>
                        <tr>
                            <td width"30">QTY:</td>
                            <td><input type="number" name="qty[]" min="1" class="form-control form-control-sm" value="${item.qty}" onchange="updateQty('${id}', this.value)" style="width:80px;"></td>
                            <td><button type="button" class="btn btn-danger btn-sm"
                                    onclick="removeItem('${id}')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </table>
                </td>
                <td>Rp ${subtotal.toLocaleString('id-ID')}</td>
                
            </tr>
        `);
    });

    $('#grandTotal').text('Rp ' + total.toLocaleString('id-ID'));
}

function updateQty(id, qty) {
    qty = parseInt(qty);
    if (qty <= 0) delete cart[id];
    else cart[id].qty = qty;
    renderCart();
}

function removeItem(id) {
    delete cart[id];
    renderCart();
}

function loadCustomer(selectedId = null) {
    $.ajax({
        url: '<?= $path_ajax ?>ajax/get_customer.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            let $select = $('#customer_trx');

            $select.empty().append('<option value=""></option>');

            $.each(data, function(i, item) {
                let option = new Option(item.text, item.id, false, false);
                $select.append(option);
            });

            if (selectedId) {
                $select.val(selectedId).trigger('change');
            }
        }
    });
}

$(document).ready(function() {
    $('#customer_trx').select2({
        placeholder: "-- Pilih Customer Transaksi --",
        allowClear: true,
        width: '100%'
    });

    loadCustomer();

    $('#refreshCustomer').on('click', function() {
        loadCustomer();
    });
});

$('#searchProduk').on('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        return false;
    }
});

$('#formTrx').on('submit', function () {

    if (Object.keys(cart).length === 0) {
        alert('Cart masih kosong');
        return false;
    }

    $('#cart_json').val(JSON.stringify(cart));

    let total = 0;
    $.each(cart, function(id, item) {
        total += item.qty * item.harga;
    });

    $('#grand_total_input').val(total);
});

</script>
<?php
include '../layout/footer.php';
?>

<?php include 'history-modal.php';?>