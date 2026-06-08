<?php
$id = $_GET['id'];
$judul = $_GET['judul'];
$tgl_kembali = $_GET['tgl_kembali'];
$lambat = $_GET['lambat'];

if ($lambat > 7) {
    ?>
    <script type="text/javascript">
        alert("Peminjaman buku tidak dapat diperpanjang karena sudah terlambat lebih dari 7 hari. Silakan kembalikan buku terlebih dahulu, lalu pinjam kembali.");
        window.location.href = "?page=transaksi";
    </script>
    <?php
    exit;
}

$pecah_tgl_kembali = explode("-", $tgl_kembali);
$next_7_hari = mktime(0, 0, 0, $pecah_tgl_kembali[1], $pecah_tgl_kembali[0] + 3, $pecah_tgl_kembali[2]);
$hari_next = date("d-m-Y", $next_7_hari);

$sql_status = $koneksi->query("SELECT status FROM tb_transaksi WHERE id='$id'");
$data_status = $sql_status->fetch_assoc();
$status_sekarang = $data_status['status'];

if ($status_sekarang == 'overdue') {
    $update = $koneksi->query("UPDATE tb_transaksi 
        SET tgl_kembali='$hari_next', status='borrowed' 
        WHERE id='$id'");
} else {
    $update = $koneksi->query("UPDATE tb_transaksi 
        SET tgl_kembali='$hari_next' 
        WHERE id='$id'");
}

if ($update) {
    ?>
    <script type="text/javascript">
        alert("Perpanjangan berhasil! Tanggal pengembalian baru: <?= $hari_next; ?> dan status diperbarui.");
        window.location.href = "?page=transaksi";
    </script>
    <?php
} else {
    ?>
    <script type="text/javascript">
        alert("Perpanjangan gagal, silakan coba lagi.");
        window.location.href = "?page=transaksi";
    </script>
    <?php
}
?>
