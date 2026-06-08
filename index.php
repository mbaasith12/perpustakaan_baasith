<?php
session_start();
error_reporting(0);

include "function.php";
$koneksi = new mysqli("localhost","root","","perpustakaan_baasith");

if (!isset($_SESSION['user'])) {
    header("location:login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Perpustakaan</title>
    <!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
    <!-- GOOGLE FONTS-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
</head>
<body>
<div id="wrapper">
    <nav class="navbar navbar-default navbar-cls-top" role="navigation" style="margin-bottom: 0;">
        <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>

        <a class="navbar-brand" href="index.php">
            <i class="fa fa-book"></i> Perpustakaan
        </a>
        </div>

        <div class="navbar-info" style="
        color: #fff;
        padding: 15px 50px 5px 50px;
        float: right;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;">
        
        <i class="fa fa-clock-o"></i>
        <span>Last access: <strong>20 Okt 2025</strong></span>

        <a href="logout.php" class="btn btn-danger square-btn-adjust" style="margin-left: 10px;">
            <i class="fa fa-sign-out"></i> Logout
        </a>
        </div>
    </nav>

    <!-- /. NAV TOP  -->
    <nav class="navbar-default navbar-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav" id="main-menu">
                <li class="text-center">
                    <img src="assets/img/find_user.png" class="user-image img-responsive"/>
                </li>
                <li>
                    <a href="index.php"><i class="fa fa-home fa-3x"></i> Dashboard</a>
                </li>

                <?php if(isAdmin()): ?>
                <li>
                    <a href="?page=anggota"><i class="fa fa-users fa-3x"></i> Data Anggota</a>
                </li>
                <li>
                    <a href="?page=transaksi"><i class="fa fa-exchange fa-3x"></i> Transaksi</a>
                </li>
                <?php endif; ?>

                <li>
                    <a href="?page=buku"><i class="fa fa-book fa-3x"></i> Data Buku</a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- /. NAV SIDE  -->

    <div id="page-wrapper">
        <div id="page-inner">
            <div class="row">
                <div class="col-md-12">

                <?php
                    $page = $_GET['page'] ?? '';
                    $aksi = $_GET['aksi'] ?? '';

                    // === ROUTING HALAMAN ===
                    if ($page == "buku") {
                        if ($aksi == "") {
                            include "page/buku/buku.php";
                        } elseif ($aksi == "tambah") {
                            requireAdmin(); 
                            include "page/buku/tambah.php";
                        } elseif ($aksi == "ubah") {
                            requireAdmin(); 
                            include "page/buku/ubah.php";
                        } elseif ($aksi == "hapus") {
                            requireAdmin(); 
                            include "page/buku/hapus.php";
                        }
                    } elseif ($page == "anggota") {
                        requireAdmin(); 
                        if ($aksi == "") {
                            include "page/anggota/anggota.php";
                        } elseif ($aksi == "tambah") {
                            include "page/anggota/tambah.php";
                        } elseif ($aksi == "ubah") {
                            include "page/anggota/ubah.php";
                        } elseif ($aksi == "hapus") {
                            include "page/anggota/hapus.php";
                        }
                    } elseif ($page == "transaksi") {
                        requireAdmin(); 
                        if ($aksi == "") {
                            include "page/transaksi/transaksi.php";
                        } elseif ($aksi == "tambah") {
                            include "page/transaksi/tambah.php";
                        } elseif ($aksi == "kembali") {
                            include "page/transaksi/kembali.php";
                        } elseif ($aksi == "perpanjang") {
                            include "page/transaksi/perpanjang.php";
                        }
                    } elseif ($page=="") {
                        include "home.php";
                    }
                ?>

                </div>
            </div>
            <hr />
        </div>
        <!-- /. PAGE INNER  -->
    </div>
    <!-- /. PAGE WRAPPER  -->
</div>
<!-- /. WRAPPER  -->

<!-- SCRIPTS -->
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.metisMenu.js"></script>
<script src="assets/js/dataTables/jquery.dataTables.js"></script>
<script src="assets/js/dataTables/dataTables.bootstrap.js"></script>

<script>
$(document).ready(function() {
    var table = $('#dataTables-example').DataTable();

    $('#statusFilter').on('change', function() {
        var status = $(this).val();
        if (status) {
            table.column(7).search('^' + status + '$', true, false).draw();
        } else {
            table.column(7).search('').draw();
        }
    });

    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            var min = $('#minDate').val();
            var max = $('#maxDate').val();
            var tglPinjam = data[4];

            if (tglPinjam) {
                var parts = tglPinjam.split('-');
                if (parts.length === 3) {
                    tglPinjam = parts[2] + '-' + parts[1] + '-' + parts[0];
                }
            }

            if (
                (min === "" && max === "") ||
                (min === "" && tglPinjam <= max) ||
                (min <= tglPinjam && max === "") ||
                (min <= tglPinjam && tglPinjam <= max)
            ) {
                return true;
            }
            return false;
        }
    );

    $('#minDate, #maxDate').on('change', function() {
        table.draw();
    });
});
</script>

<script src="assets/js/custom.js"></script>
</body>
</html>
