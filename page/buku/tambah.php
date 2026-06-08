<?php
session_start();
include "../../function.php";

if (!isset($_SESSION['user']) || !isAdmin()) {
    echo "<script>alert('Akses ditolak!'); window.location='../../index.php';</script>";
    exit;
}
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
                                            <label>Judul</label>
                                            <input class="form-control" name="judul" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Pengarang</label>
                                            <input class="form-control" name="pengarang" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Penerbit</label>
                                            <input class="form-control" name="penerbit" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Tahun Terbit</label>
                                            <select class="form-control" name="tahun">
                                                <?php
                                                
                                                    $tahun = date("Y");

                                                    for ($i=$tahun-25; $i <= $tahun; $i++) { 
                                                        echo'
                                                        
                                                        <option value="'.$i.'">'.$i.'</option>

                                                        ';
                                                    }
                                                
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>ISBN</label>
                                            <input class="form-control" name="isbn" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Jumlah Buku</label>
                                            <input class="form-control" type="number" name="jumlah" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Lokasi</label>
                                            <select class="form-control" name="lokasi">
                                                <option value="rak1">Rak 1</option>
                                                <option value="rak2">Rak 2</option>
                                                <option value="rak3">Rak 3</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Tanggal Input</label>
                                            <input class="form-control" name="tanggal" type="date"/>
                                            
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

$judul     = isset($_POST['judul']) ? $_POST['judul'] : '';
$pengarang = isset($_POST['pengarang']) ? $_POST['pengarang'] : '';
$penerbit  = isset($_POST['penerbit']) ? $_POST['penerbit'] : '';
$tahun     = isset($_POST['tahun']) ? $_POST['tahun'] : '';
$isbn      = isset($_POST['isbn']) ? $_POST['isbn'] : '';
$jumlah    = isset($_POST['jumlah']) ? $_POST['jumlah'] : '';
$lokasi    = isset($_POST['lokasi']) ? $_POST['lokasi'] : '';
$tanggal   = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
$simpan    = isset($_POST['simpan']) ? $_POST['simpan'] : '';

if ($simpan) {

    if ($judul == "" || $pengarang == "" || $penerbit == "" || $tahun == "" || $isbn == "" || $jumlah == "" || $lokasi == "" || $tanggal == "") {
        echo "<script>alert('Harap isi semua data wajib!');</script>";
    } else {

        $sql = $koneksi->query("INSERT INTO tb_buku 
            (judul, pengarang, penerbit, tahun_terbit, isbn, jumlah_buku, lokasi, tgl_input) 
            VALUES 
            ('$judul','$pengarang','$penerbit','$tahun','$isbn','$jumlah','$lokasi','$tanggal')");

        if ($sql) {
            echo "<script>
                alert('Data Berhasil Disimpan :)');
                window.location.href='?page=buku';
            </script>";
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
    }
}
?>