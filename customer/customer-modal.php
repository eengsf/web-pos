<div class="modal fade" id="modalCustomer" tabindex="-1" aria-labelledby="modalCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="modalCustomerLabel"><i class="fa fa-user-plus"></i> Tambah Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="formCustomer">
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Customer</label>
                    <input type="text" name="nama_customer" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="telepon_customer" class="form-control"
                        oninput="this.value=this.value.replace(/[^0-9]/g,'');">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat_customer" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Provinsi</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <select name="provinsi" id="provinsi" class="form-control">
                                    <option value="">-- Pilih Provinsi --</option>
                                    <?php while($row = $result_prov->fetch_assoc()){?>
                                        <option value="<?= $row['provinsi_kode']?>"><?= $row['provinsi_nama'];?></option>
                                    <?php }?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Kabupaten / Kota</label>
                                <div class="input-group">
                                    <select name="kabkota" id="kabkota" class="form-control">
                                        <option value="">-- Pilih Kabupaten/Kota --</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Kecamatan</label>
                                <div class="input-group">
                                    <select name="kecamatan" id="kecamatan" class="form-control">
                                        <option value="">-- Pilih Kecamatan --</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Kelurahan</label>
                                <div class="input-group">
                                    <select name="kelurahan" id="kelurahan" class="form-control">
                                        <option value="">-- Pilih Kelurahan --</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                
                
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-info btn-sm">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
$('#provinsi').change(function () {
    let provinsi_kode = $(this).val();
    $('#kabkota').html('<option value="">Loading...</option>');
    if (provinsi_kode !== '') {
        $.ajax({
            url: '<?= $path_ajax?>ajax/get_kabkota.php',
            type: 'POST',
            data: { provinsi_kode: provinsi_kode },
            dataType: 'html',
            success: function (response) {
                $('#kabkota').html(response);
            },
            error: function () {
                $('#kabkota').html('<option value="">Gagal mengambil data</option>');
            }
        });
    } else {
        $('#kabkota').html('<option value="">-- Pilih Kabupaten/Kota --</option>');
    }
});
$('#kabkota').change(function () {
    let kabkota_kode = $(this).val();
    $('#kecamatan').html('<option value="">Loading...</option>');
    if (kabkota_kode !== '') {
        $.ajax({
            url: '<?= $path_ajax?>ajax/get_kecamatan.php',
            type: 'POST',
            data: { kabkota_kode: kabkota_kode },
            dataType: 'html',
            success: function (response) {
                $('#kecamatan').html(response);
            },
            error: function () {
                $('#kecamatan').html('<option value="">Gagal mengambil data</option>');
            }
        });
    } else {
        $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
    }
});
$('#kecamatan').change(function () {
    let kecamatan_kode = $(this).val();
    $('#kelurahan').html('<option value="">Loading...</option>');
    if (kecamatan_kode !== '') {
        $.ajax({
            url: '<?= $path_ajax?>ajax/get_kelurahan.php',
            type: 'POST',
            data: { kecamatan_kode: kecamatan_kode },
            dataType: 'html',
            success: function (response) {
                $('#kelurahan').html(response);
            },
            error: function () {
                $('#kelurahan').html('<option value="">Gagal mengambil data</option>');
            }
        });
    } else {
        $('#kelurahan').html('<option value="">-- Pilih kelurahan --</option>');
    }
});

$('#formCustomer').on('submit', function(e){
    e.preventDefault();

    let formData = $(this).serialize();

    $.ajax({
        url: '<?= $path_ajax ?>ajax/add_customer.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function(){
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
        },
        success: function(res){
            if(res.status === 'success'){
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                });

                // Tutup modal
                $('#modalCustomer').modal('hide');
                $('#formCustomer')[0].reset();

                // Tambahkan ke select customer transaksi
                if ($('#customer_trx').length) {
                    let option = new Option(
                        res.data.nama + ' [' + res.data.kode + ']',
                        res.data.id,
                        true,
                        true
                    );
                    $('#customer_trx').append(option).trigger('change');
                }
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        },
        error: function(){
            Swal.fire('Error', 'Gagal menyimpan customer', 'error');
        }
    });
});
</script>
                                                           