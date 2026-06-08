<style>

.running-text {
  background: linear-gradient(90deg, #c90000, #ff5c5c);
  color: #fff;
  padding: 10px 16px;         
  font-weight: 600;
  overflow: hidden;            
  position: relative;
  border-radius: 0 0 6px 6px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.08);
  display: block;
  align-items: center;         
  min-height: 44px;            
  line-height: 1;              
}

.running-text span {
  display: inline-block;
  white-space: nowrap;
  transform: translateX(100%);     
  will-change: transform;
  animation: scrollText 14s linear infinite;
  padding-left: 8px;              
}

@keyframes scrollText {
  0%   { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}

.running-text { z-index: 50; }


/* ====== Welcome Header ====== */
.welcome-header {
  background: linear-gradient(135deg, #A2C7E5, #1D4E89);
  color: #fff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  text-align: center;
  margin-bottom: 35px;
  transition: 0.3s;
}

.welcome-header h2 {
  margin: 0;
  font-size: 26px;
  font-weight: 700;
  letter-spacing: 0.5px;
}
.welcome-header p {
  margin: 6px 0 0;
  font-size: 20px;
  opacity: 0.95;
}

.panel.panel-back.noti-box {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
  text-align: center;
  padding: 20px 10px;
}

.panel.panel-back.noti-box:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.icon-box {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 0 auto 12px;
  color: #fff;
  font-size: 28px;
  position: relative;
  text-align: center;
  flex-shrink: 0;
}

.icon-box i {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  height: 100%;
  margin: 0;
  padding: 0;
  line-height: normal;
}


.bg-color-red { background-color: #4533e8ff; }
.bg-color-green { background-color: #2ecc71; }
.bg-color-blue { background-color: #9b59b6; }
.bg-color-brown { background-color: #a0522d; }

.text-box .main-text {
  font-size: 22px;
  font-weight: 700;
  color: #222;
}

.text-box .text-muted {
  color: #777;
  margin: 0;
}
</style>

<div class="running-text">
  <span>📚 Selamat datang di halaman utama aplikasi perpustakaan berbasis web 📚</span>
</div>

<div id="page-inner">
  <div class="welcome-header">
    <?php if (isAdmin()): ?>
      <h2>Selamat Datang Kembali, <strong>Admin</strong> 👋</h2>
      <p>Aplikasi Perpustakaan Digital — Kelola data buku, anggota, dan transaksi dengan mudah!</p>
    <?php else: ?>
      <h2>Selamat Datang Kembali, <strong>Member</strong> 👋</h2>
      <p>Temukan koleksi buku menarik dan nikmati layanan perpustakaan digital kami!</p>
    <?php endif; ?>
  </div>


  <div class="row">
    <div class="col-md-3 col-sm-6 col-xs-6">           
      <div class="panel panel-back noti-box">
        <span class="icon-box bg-color-red">
          <i class="fa fa-envelope-o"></i>
        </span>
        <div class="text-box">
          <p class="main-text">120</p>
          <p class="text-muted">Pesan Baru</p>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-6">           
      <div class="panel panel-back noti-box">
        <span class="icon-box bg-color-green">
          <i class="fa fa-tasks"></i>
        </span>
        <div class="text-box">
          <p class="main-text">30</p>
          <p class="text-muted">Tugas Tersisa</p>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-6">           
      <div class="panel panel-back noti-box">
        <span class="icon-box bg-color-blue">
          <i class="fa fa-bell-o"></i>
        </span>
        <div class="text-box">
          <p class="main-text">240</p>
          <p class="text-muted">Notifikasi Baru</p>
        </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-6">           
      <div class="panel panel-back noti-box">
        <span class="icon-box bg-color-brown">
          <i class="fa fa-shopping-cart"></i>
        </span>
        <div class="text-box">
          <p class="main-text">3</p>
          <p class="text-muted">Pesanan Pending</p>
        </div>
      </div>
    </div>
  </div>
</div>
