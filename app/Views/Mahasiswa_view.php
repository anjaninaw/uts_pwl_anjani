<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS PWL - Anjani</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #4946eb; color: #333; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0px 10px 20px rgba(0,0,0,0.2); max-width: 800px; margin: auto; }
        h2 { color: #333; text-align: center; border-bottom: 2px solid #4946eb; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #128818; color: white; text-transform: uppercase; font-size: 14px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .form-group { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 20px; }
        input { padding: 10px; width: 180px; border: 1px solid #3c5be4; border-radius: 5px; outline: none; }
        input:focus { border: 2px solid #4946eb; }
        button { padding: 10px 20px; background: #116a8d; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        button:hover { background: #128818; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container">
    <h2>Manajemen Data Mahasiswa - Anjani</h2>

    <div class="form-group">
        <input type="text" id="nim" placeholder="NIM" required>
        <input type="text" id="nama" placeholder="Nama Mahasiswa" required>
        <input type="text" id="jurusan" placeholder="Jurusan" required>
        <button type="button" id="btnSimpan">Simpan Data</button>
    </div>

    <table>
        <thead>
            <tr>
                <th width="20%">NIM</th>
                <th width="40%">Nama</th>
                <th width="40%">Jurusan</th>
            </tr>
        </thead>
        <tbody id="tabelMahasiswa">
            </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        // Ambil Token CSRF dari CI4
        var csrfName = '<?= csrf_token() ?>';
        var csrfHash = '<?= csrf_hash() ?>';

        // Panggil fungsi tampil data saat halaman pertama dimuat
        tampilData();

        // FUNGSI TAMPIL DATA
        function tampilData() {
            $.ajax({
                url: '<?= base_url('mahasiswa/ambilData') ?>',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var baris = '';
                    if (data.length > 0) {
                        for (var i = 0; i < data.length; i++) {
                            baris += '<tr>' +
                                        '<td>' + data[i].nim + '</td>' +
                                        '<td>' + data[i].nama + '</td>' +
                                        '<td>' + data[i].jurusan + '</td>' +
                                     '</tr>';
                        }
                    } else {
                        baris = '<tr><td colspan="3" style="text-align:center;">Belum ada data mahasiswa.</td></tr>';
                    }
                    $('#tabelMahasiswa').html(baris);
                },
                error: function() {
                    console.log("Gagal mengambil data.");
                }
            });
        }

        // FUNGSI SIMPAN DATA
        $('#btnSimpan').click(function() {
            var nim     = $('#nim').val();
            var nama    = $('#nama').val();
            var jurusan = $('#jurusan').val();

            // Validasi sederhana sebelum kirim
            if(nim == '' || nama == '' || jurusan == '') {
                alert('Semua kolom harus diisi!');
                return false;
            }

            $.ajax({
                url: '<?= base_url('mahasiswa/simpan') ?>',
                type: 'POST',
                data: {
                    [csrfName]: csrfHash, // Kirim token CSRF agar tidak error 403
                    nim: nim,
                    nama: nama,
                    jurusan: jurusan
                },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        alert('Data Berhasil Disimpan!');
                        
                        // Update Hash CSRF terbaru agar bisa simpan data lagi tanpa refresh
                        csrfHash = response.token; 
                        
                        // Kosongkan form input
                        $('#nim').val('');
                        $('#nama').val('');
                        $('#jurusan').val('');
                        
                        // Segarkan tabel agar data baru langsung muncul
                        tampilData();
                    } else {
                        alert('Gagal: ' + response.message);
                        // Update hash meskipun gagal
                        csrfHash = response.token;
                    }
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan sistem atau koneksi ditolak.');
                    console.log(xhr.responseText);
                }
            });
        });
    });
</script>
</body>
</html>