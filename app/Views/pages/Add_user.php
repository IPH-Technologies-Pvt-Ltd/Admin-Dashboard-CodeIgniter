<?= $this->extend('layout/after_login_layout') ?>
<?= $this->section('content') ?>


<?= $this->include('components/header') ?>
<!--//app-header-->

<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-fluid">
            <form id="addUser" action="<?php echo site_url('/admin/add-users'); ?>" method="post">
                <div class="row">
                    <div class="col-lg-12">
                        <div id="success" class="text-danger mb-3"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div id="addproduct-accordion" class="custom-accordion">
                            <div class="card mb-3 border-0">
                                <a href="#addproduct-billinginfo-collapse" class="text-reset" data-bs-toggle="collapse"
                                    aria-expanded="true" aria-controls="addproduct-billinginfo-collapse">
                                    <div class="p-4">

                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar">
                                                    <div
                                                        class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                        01
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="font-size-16 mb-1">Add User</h5>
                                                <p class="text-muted text-truncate mb-0">Fill all information below</p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i>
                                            </div>

                                        </div>

                                    </div>
                                </a>

                                <div id="addproduct-billinginfo-collapse" class="collapse show"
                                    data-bs-parent="#addproduct-accordion">
                                    <div class="p-4 border-top">

                                        <div class="mb-3">
                                            <label class="form-label" for="productname">Name</label>
                                            <input id="name" name="name" placeholder="Enter User Name" type="text"
                                                class="form-control" required>
                                        </div>
                                        <div class="row">

                                            <div class="col-lg-6">

                                                <div class="mb-3">
                                                    <label class="form-label" for="manufacturerbrand">Email</label>
                                                    <input id="email" name="email" placeholder="Enter User Email"
                                                        type="email" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="price">Password</label>
                                                    <input id="password" name="password" placeholder="Enter Password"
                                                        type="password" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row mb-4">
                    <div class="col text-end">
                        <a href="#" class="btn btn-danger"> <i class="bx bx-x me-1"></i> Cancel </a>
                        <button type="submit" name="add_user" class="btn btn-success"> <i class=" bx bx-file me-1"></i>
                            Add User </button>
                    </div> <!-- end col -->
                </div> <!-- end row-->
                <!-- end row -->
            </form>
        </div>
    </div>
    <!--//app-content-->


</div>
<!--//app-wrapper-->
<!--//app-wrapper-->



<?= $this->endSection() ?>