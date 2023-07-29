<?= $this->extend('layout/home_layout') ?>
<?= $this->section('content') ?>



<div class="app-content">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo site_url('assets/images/banner') ?>/cat-ge31ad0e2a_1920.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?php echo site_url('assets/images/banner') ?>/cat-ge31ad0e2a_1920.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?php echo site_url('assets/images/banner') ?>/cat-ge31ad0e2a_1920.jpg" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="container-xl">

        <h1 class="app-page-title">My Account</h1>
        <section class="module">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/1.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Classic Chair</h6><span class="shop-item-price">$20.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/2.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Thermo Flask</h6><span class="shop-item-price">$30.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/3.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Folder Calendar</h6><span class="shop-item-price">$50.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/4.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Amber Body Lotion</h6><span class="shop-item-price">$80.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/5.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Solo Headphones</h6><span class="shop-item-price">$100.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/6.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Ceramic Watch</h6><span class="shop-item-price">$20.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/7.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Wooden Bathroom Set</h6><span class="shop-item-price">$40.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="shop-grid-item">
                            <div class="shop-item-thumb"><a href="#"><img src="assets/images/shop/8.jpg" alt=""></a>
                                <div class="shop-item-hidden"><a class="btn btn-new-white" href="#">Add to cart</a>
                                </div>
                            </div>
                            <div class="shop-item-captions">
                                <h6 class="shop-item-title">Plain Glass Bottle</h6><span class="shop-item-price">$40.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="space" data-my="40px" style="margin-top: 40px;"></div>
                    </div>
                </div>

                <!-- Page Navigation-->
                <div class="row">
                    <div class="col-md-12">
                        <nav>
                            <ul class="pagination justify-content-center">
                                <li class="page-item"><a class="page-link" href="#"><span class="fas fa-angle-left"></span></a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">4</a></li>
                                <li class="page-item"><a class="page-link" href="#"><span class="fas fa-angle-right"></span></a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <!-- Page Navigation end-->
            </div>
        </section>
        <!--//row-->

    </div>
    <!--//container-fluid-->
</div>
<!--//app-content-->
<!--//row-->
<!--//app-content-->
<?= $this->endSection() ?>