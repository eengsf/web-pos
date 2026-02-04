<div class="modal fade" id="modalHistoryTransaksi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-history"></i> History Transaksi
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-striped" id="tableHistory">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Cashback</th>
                            <th>Total Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="7" class="text-center">
                                Pilih customer terlebih dahulu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Batal
                </button>
            </div>

        </div>
    </div>
</div>
<script>

$('#modalHistoryTransaksi').on('shown.bs.modal', function () {

    let customerId = 1; // test dulu

    $('#tableHistory tbody').html(
        '<tr><td colspan="7" class="text-center">Loading...</td></tr>'
    );

    $.ajax({
        url: '<?= $path_ajax ?>ajax/get_history_transaksi.php',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        success: function (res) {
            if (res.status === 'ok' && res.data.length > 0) {
                let html = '';
                let no = 1;

                res.data.forEach(row => {
                    html += `
                        <tr>
                            <td>${no++}</td>
                            <td>${row.kode_transaksi}</td>
                            <td>${row.tanggal}</td>
                            <td>Rp ${Number(row.total).toLocaleString('id-ID')}</td>
                            <td>Rp ${Number(row.cashback).toLocaleString('id-ID')}</td>
                            <td>Rp ${Number(row.total_bayar).toLocaleString('id-ID')}</td>
                            <td>
                                <a href="<?= $base_url ?>kasir/invoice?v=${row.kode_transaksi}"
                                   class="btn btn-sm btn-success" target="_blank">
                                   <i class="fa fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    `;
                });

                $('#tableHistory tbody').html(html);
            } else {
                $('#tableHistory tbody').html(
                    '<tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>'
                );
            }
        }
    });
});
</script>
