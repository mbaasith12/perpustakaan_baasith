<a href="?page=transaksi&aksi=tambah" class="btn btn-primary" style="margin-bottom: 5px;">Tambah Data</a>

<div class="row">
    <div class="col-md-12">
        <!-- Advanced Tables -->
        <div class="panel panel-default">
            <div class="panel-heading">
                Data Transaksi Peminjaman
            </div>
            <div class="panel-body">
            <div class="row" style="margin-bottom:10px;">
                <div class="col-md-3">
                    <label for="statusFilter">Filter Status:</label>
                    <select id="statusFilter" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="returned">Returned</option>
                        <option value="overdue">Overdue</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="minDate">Dari Tanggal:</label>
                    <input type="date" id="minDate" class="form-control" />
                </div>

                <div class="col-md-3">
                    <label for="maxDate">Sampai Tanggal:</label>
                    <input type="date" id="maxDate" class="form-control" />
                </div>
            </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Terlambat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                $sql = $koneksi->query("SELECT * FROM tb_transaksi");
                                while ($data = $sql->fetch_assoc()) {

                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['judul_buku']; ?></td>
                                <td><?php echo $data['nim']; ?></td>
                                <td><?php echo $data['nama_anggota']; ?></td>
                                <td><?php echo $data['tgl_pinjam']; ?></td>
                                <td><?php echo $data['tgl_kembali']; ?></td>
                                <td>
                                    
                                    <?php 
                                        $denda = 500;

                                        $tgl_deadline = $data['tgl_kembali'];
                                        $tgl_kembali = date('Y-m-d');         

                                        $lambat = Terlambat($tgl_deadline, $tgl_kembali);
                                        $denda1 = $lambat * $denda;

                                        if ($lambat > 0 && $data['status'] == 'borrowed') {
                                            $update = $koneksi->query("UPDATE tb_transaksi SET status='overdue' WHERE id='{$data['id']}'");
                                        }

                                        if ($data['status'] == 'returned') {
                                            echo "<span style='color:gray;'>Selesai</span>";
                                        } elseif ($lambat > 0) {
                                            echo "<span style='color:red;'>$lambat hari<br>(Rp $denda1)</span>";
                                        } else {
                                            echo "<span>$lambat hari</span>";
                                        }

                                    ?>


                                
                                </td>
                                <td><?php echo $data['status']; ?></td>
                                <td>
                                    
                                    <a href="?page=transaksi&aksi=kembali&id=<?php echo $data['id']; ?>&judul=<?php echo urlencode($data['judul_buku']); ?>" class="btn btn-info">Kembali</a>
                                    <a href="?page=transaksi&aksi=perpanjang&id=<?php echo $data['id']; ?>&judul=<?php echo urlencode($data['judul_buku']); ?>&lambat=<?php echo $lambat; ?>&tgl_kembali=<?php echo urlencode($data['tgl_kembali']); ?>" class="btn btn-danger">Perpanjang</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
