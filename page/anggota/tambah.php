<div class="panel panel-default">
<div class="panel-heading">
    Tambah Data
</div>
<div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <form method="POST" onsubmit="return validasi(this)">
                                        <div class="form-group">
                                            <label>NIM</label>
                                            <input class="form-control" name="nim" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Nama</label>
                                            <input class="form-control" name="nama" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Tempat Lahir</label>
                                            <input class="form-control" name="tempat_lahir" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Tanggal Lahir</label>
                                            <input class="form-control" type="date" name="tgl_lahir" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Jenis Kelamin</label><br/>
                                            <label class="radio-inline">
                                                <input type="radio" value="L" name="jenis_kelamin"/> Laki - laki
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" value="P" name="jenis_kelamin"/> Wanita
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label>Program Studi</label>
                                            <select class="form-control" name="prodi" required>
                                                <option value="" disabled selected>-- Pilih Program Studi --</option>
                                                <option value="Teknik Elektro">Teknik Elektro</option>
                                                <option value="Teknik Mesin">Teknik Mesin</option>
                                                <option value="Teknik Kimia">Teknik Kimia</option>
                                                <option value="Teknik Tambang">Teknik Tambang</option>
                                                <option value="Teknik Sipil">Teknik Sipil</option>
                                                <option value="Teknik Geologi">Teknik Geologi</option>
                                                <option value="Arsitek">Arsitek</option>
                                            </select>
                                        </div>

                                        
                                        <div>

                                            <input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

                                        </div>
                                </div>
                                    </form>
                            </div>
</div>
</div>
</div>


<?php

// Ambil data dari form
$nim            = isset($_POST['nim']) ? $_POST['nim'] : '';
$nama           = isset($_POST['nama']) ? $_POST['nama'] : '';
$tempat_lahir   = isset($_POST['tempat_lahir']) ? $_POST['tempat_lahir'] : '';
$tgl_lahir      = isset($_POST['tgl_lahir']) ? $_POST['tgl_lahir'] : '';
$jenis_kelamin  = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '';
$prodi          = isset($_POST['prodi']) ? $_POST['prodi'] : '';
$simpan         = isset($_POST['simpan']) ? $_POST['simpan'] : '';

if ($simpan) {

    if ($nim == "" || $nama == "" || $tempat_lahir == "" || $tgl_lahir == "" || $jenis_kelamin == "" || $prodi == "") {
        echo "<script>alert('Harap isi semua data wajib!');</script>";
    } else {

        $sql = $koneksi->query("INSERT INTO tb_anggota (nim, nama, tempat_lahir, tgl_lahir, jenis_kelamin, prodi)
                                VALUES ('$nim', '$nama', '$tempat_lahir', '$tgl_lahir', '$jenis_kelamin', '$prodi')");

        if ($sql) {
            echo "<script>
                alert('Data anggota berhasil disimpan :)');
                window.location.href='?page=anggota';
            </script>";
        } else {
            echo "<script>alert('Gagal menyimpan data anggota!');</script>";
        }
    }
}
?>
