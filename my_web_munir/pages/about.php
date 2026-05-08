<div class="card shadow-sm border-0">
    <div class="card-body">
        <h2><i class="bi bi-person-badge"></i> About Me</h2>
        <p class="text-muted">Mengenal saya lebih dalam melalui hobi, dan makanan favorit</p>
        <hr>
        
        <!-- Accordion Component -->
        <div class="accordion" id="aboutAccordion">
            <!-- Hobby Accordion Item -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingHobby">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHobby" aria-expanded="true" aria-controls="collapseHobby">
                        <i class="bi bi-heart-fill text-danger me-2"></i> <strong>Hobby</strong>
                    </button>
                </h2>
                <div id="collapseHobby" class="accordion-collapse collapse show" aria-labelledby="headingHobby" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="bi bi-book"></i> Membaca</h5>
                                <p>Buku tentang teknologi dan novel fiksi ilmiah adalah bacaan favorit saya, dan saya paling senang menonton film di youtube,lebih-lebih ngesrol tiktok</p>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="bi bi-music-note-beamed"></i> mendengarkan Musik</h5>
                                <p>mendengarkan musik adalah salah satu hoby saya apalagi lagu galau,tetapi saya juga menyukai lagu dangdut</p>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="bi bi-cup-hot"></i> minum teh</h5>
                                <p>saya sangat menyukai minum teh apalagi ada rati buat temannya kenapa nggak kopi karena kalao minum kopi nanti lambung saya kesakitan karena tidak kuat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Favorite Menu Accordion Item -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingMenu">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMenu" aria-expanded="false" aria-controls="collapseMenu">
                        <i class="bi bi-egg-fried text-warning me-2"></i> <strong>Favorite Menu</strong>
                    </button>
                </h2>
                <div id="collapseMenu" class="accordion-collapse collapse" aria-labelledby="headingMenu" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <i class="bi bi-cup-straw fs-1"></i>
                                <h5>Es jeruk</h5>
                                <p>Minuman favorit</p>
                            </div>
                            <div class="col-md-3">
                                <i class="bi bi-egg-fried fs-1"></i>
                                <h5>Nasi Goreng dan telur ceplok </h5>
                                <p>Sarapan favorit</p>
                            </div>
                            <div class="col-md-3">
                                <i class="bi bi-droplet fs-1 text-danger"></i>
                                <h5>Sate Ayam</h5>
                                <p>Makan malam</p>
                            </div>
                            <div class="col-md-3">
                                <i class="bi bi-cake fs-1 text-warning"></i>
                                <h5>Pancake</h5>
                                <p>Camilan favorit</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>