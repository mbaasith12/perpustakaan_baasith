<?php 

    $nim = $_GET['id'];

    $sql = $koneksi->query("select * from tb_anggota where nim = '$nim'");

    $tampil = $sql->fetch_assoc();

?>

<div class="panel panel-default">
<div class="panel-heading">
    Ubah Data
</div>
<div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <form method="POST">
                                        <div class="form-group">
                                            <label>NIM</label>
                                            <input class="form-control" name="nim" value="<?php echo $tampil['nim']?>" readonly />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Nama</label>
                                            <input class="form-control" name="nama" value="<?php echo $tampil['nama']?>" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Tempat Lahir</label>
                                            <input class="form-control" name="tempat_lahir" value="<?php echo $tampil['tempat_lahir']?>" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Tanggal Lahir</label>
                                            <input class="form-control" type="date" name="tgl_lahir" value="<?php echo $tampil['tgl_lahir']?>" />
                                            
                                        </div>

                                        <div class="form-group">
                                            <label>Jenis Kelamin</label><br/>
                                            <label class="radio-inline">
                                                <input type="radio" value="L" name="jenis_kelamin" 
                                                    <?php echo ($tampil['jenis_kelamin'] == 'L') ? 'checked' : ''; ?>/> Laki-laki
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" value="P" name="jenis_kelamin"
                                                    <?php echo ($tampil['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>/> Perempuan
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <label>Program Studi</label>
                                            <select class="form-control" name="prodi">
                                                <option value="Teknik Elektro" <?php if($tampil['prodi'] == 'Teknik Elektro'){ echo "selected"; } ?>>Teknik Elektro</option>
                                                <option value="Teknik Mesin" <?php if($tampil['prodi'] == 'Teknik Mesin'){ echo "selected"; } ?>>Teknik Mesin</option>
                                                <option value="Teknik Kimia" <?php if($tampil['prodi'] == 'Teknik Kimia'){ echo "selected"; } ?>>Teknik Kimia</option>
                                                <option value="Teknik Tambang" <?php if($tampil['prodi'] == 'Teknik Tambang'){ echo "selected"; } ?>>Teknik Tambang</option>
                                                <option value="Teknik Sipil" <?php if($tampil['prodi'] == 'Teknik Sipil'){ echo "selected"; } ?>>Teknik Sipil</option>
                                                <option value="Teknik Geologi" <?php if($tampil['prodi'] == 'Teknik Geologi'){ echo "selected"; } ?>>Teknik Geologi</option>
                                                <option value="Arsitek" <?php if($tampil['prodi'] == 'Arsitek'){ echo "selected"; } ?>>Arsitek</option>
                                            </select>
                                        </div>

                                        
                                        <div>

                                            <input type="submit" name="simpan" value="Ubah" class="btn btn-primary">

                                        </div>
                                </div>
                                    </form>
                            </div>
</div>
</div>
</div>


<?php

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

        $sql = $koneksi->query("UPDATE tb_anggota SET 
                    nama='$nama',
                    tempat_lahir='$tempat_lahir',
                    tgl_lahir='$tgl_lahir',
                    jenis_kelamin='$jenis_kelamin',
                    prodi='$prodi'
                    WHERE nim='$nim'");

        if ($sql) {
            echo "<script>
                alert('Data anggota berhasil diubah :)');
                window.location.href='?page=anggota';
            </script>";
        } else {
            echo "<script>alert('Gagal mengubah data anggota!');</script>";
        }
    }
}
?>