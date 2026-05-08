<?php
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Pengunjung';
?>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h2 class="card-title"><i class="bi bi-house-fill text-primary"></i> Halaman Home</h2>
        <p class="lead">Selamat datang, <strong><?= htmlspecialchars($user_name) ?></strong>! Ini adalah website personal saya.</p>
        <hr>
        
        <!-- Card Horizontal Bootstrap -->
        <div class="card mb-3 shadow-sm">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="image/foto 1.jpg" class="img-fluid rounded-start h-100 object-fit-cover" alt="Foto Profil" style="object-fit: cover; height: 100%; min-height: 200px;">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">Abdul Munir</h5>
                        <p class="card-text">
                            <strong>masiswa aktif di STT NF</strong>
                        </p>
                        <p class="card-text">
                            <strong>Program studi Teknik Informatika</strong>
                        </p>
                        <p class="card-text">
                            Saya adalah seorang mahasiswa aktif di STT NF, dengan program studi teknik informatika, 
                            sekarang saya semester 2, saya sudah mempelajari dasar-dasar pemrograman dan ui/ux.

                        </p>
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="bi bi-geo-alt"></i> Jakarta, Indonesia &nbsp;|&nbsp;
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5><i class="bi bi-star-fill text-warning"></i> Keahlian</h5>
                        <ul>
                            <li>PHP & MySQL</li>
                            <li>JavaScript & python</li>
                            <li>Bootstrap 5</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5><i class="bi bi-flag-fill text-success"></i> Tujuan</h5>
                        <p>saya ingin menjadi seorang data analyst dan dapat bermanfaat bagi orang banyak dan masyarakat .</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.object-fit-cover {
    object-fit: cover;
    height: 100%;
    min-height: 200px;
}
</style>