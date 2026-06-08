<?php

$tgl_pinjam = date("d-m-Y");
$tujuh_hari = mktime(0,0,0, date("n"), date("j")+7, date("Y"));
$kembali = date("d-m-Y", $tujuh_hari);

?>


<div class="panel panel-default">
<div class="panel-heading">
    Tambah Data
</div>
<div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <form method="POST" onsubmit="return validasi(this)">

                                        <div class="form-group">
                                            <label>Judul Buku</label>
                                            <select class="form-control" name="buku" required>
                                                <option value="" disabled selected>-- Pilih Buku --</option>
                                                <?php
                                                $sql = $koneksi->query("SELECT * FROM tb_buku ORDER BY id");
                                                while ($data = $sql->fetch_assoc()) {
                                                    echo "<option value='{$data['id']}:{$data['judul']}'>{$data['judul']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Nama Anggota</label>
                                            <select class="form-control" name="nama" required>
                                                <option value="" disabled selected>-- Pilih Anggota --</option>
                                                <?php
                                                $sql = $koneksi->query("SELECT * FROM tb_anggota ORDER BY nim");
                                                while ($data = $sql->fetch_assoc()) {
                                                    echo "<option value='{$data['nim']}:{$data['nama']}'>{$data['nim']} - {$data['nama']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>


                                        <div class="form-group">
                                            <label>Tanggal Pinjam</label>
                                            <input class="form-control" type="text" name="tgl_pinjam" value="<?php echo $tgl_pinjam;?>" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Tanggal Kembali</label>
                                            <input class="form-control" type="text" name="tgl_kembali" value="<?php echo $kembali;?>" />
                                            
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
if (isset($_POST['simpan'])) {

    $tgl_pinjam   = $_POST['tgl_pinjam'];
    $tgl_kembali  = $_POST['tgl_kembali'];

    $buku         = $_POST['buku'];
    $pecah_buku   = explode(":", $buku);
    $id_buku      = $pecah_buku[0];
    $judul_buku   = $pecah_buku[1];

    $nama_data    = $_POST['nama'];
    $pecah_nama   = explode(":", $nama_data);
    $nim          = $pecah_nama[0];
    $nama_anggota = $pecah_nama[1];

    $sql = $koneksi->query("SELECT * FROM tb_buku WHERE id = '$id_buku'");
    $data = $sql->fetch_assoc();
    $sisa = $data['jumlah_buku'];

    if ($sisa == 0) {
        echo "<script>alert('Stok buku habis!');</script>";
    } else {
    
        $koneksi->query("UPDATE tb_buku SET jumlah_buku = jumlah_buku - 1 WHERE id = '$id_buku'");

        $koneksi->query("INSERT INTO tb_transaksi (nim, nama_anggota, judul_buku, tgl_pinjam, tgl_kembali, status)
                        VALUES ('$nim', '$nama_anggota', '$judul_buku', '$tgl_pinjam', '$tgl_kembali', 'borrowed')");

        echo "<script>
            alert('Transaksi peminjaman berhasil disimpan!');
            window.location.href='?page=transaksi';
        </script>";
    }
}
?>