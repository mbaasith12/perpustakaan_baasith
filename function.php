<?php
function Terlambat($tgl_deadline, $tgl_kembali) {
    $deadline = strtotime($tgl_deadline);
    $kembali = strtotime($tgl_kembali);

    $selisih = $kembali - $deadline;
    $hari_terlambat = floor($selisih / 86400);

    if ($hari_terlambat < 0) {
        $hari_terlambat = 0;
    }

    return $hari_terlambat;
}


function isAdmin() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin');
}

function isMember() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'member');
}


function requireAdmin() {
    if (!isAdmin()) {
        echo "<script>alert('Akses ditolak: hanya admin yang bisa mengakses halaman ini.'); window.location='index.php';</script>";
        exit;
    }
}
?>
