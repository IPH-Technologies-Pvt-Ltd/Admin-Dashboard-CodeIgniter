<?= $this->extend('layout/after_login_layout') ?>
<?= $this->section('content') ?>


<?= $this->include('components/header') ?>
<!--//app-header-->

<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-fluid">
            <form id="addProduct" enctype="multipart/form-data">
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
                                                <h5 class="font-size-16 mb-1">Billing Info</h5>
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
                                            <label class="form-label" for="productname">Product Name</label>
                                            <input id="productname" name="productname" placeholder="Enter Product Name"
                                                type="text" class="form-control" required>
                                        </div>
                                        <div class="row">

                                            <div class="col-lg-6">

                                                <div class="mb-3">
                                                    <label class="form-label" for="manufacturerbrand">Manufacturer
                                                        Brand</label>
                                                    <input id="manufacturerbrand" name="manufacturerbrand"
                                                        placeholder="Enter Manufacturer Brand" type="text"
                                                        class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="price">Price</label>
                                                    <input id="price" name="price" placeholder="Enter Price" type="text"
                                                        class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-single-default"
                                                        class="form-label">Category</label>
                                                    <select id="category" name="category"
                                                        class="form-select shadow-none"
                                                        aria-label="Default select example" required>
                                                        <option value="">-- Please Select Category --</option>
                                                        <?php foreach ($catdata as $cat) { ?>

                                                        <option value="<?php echo $cat['name'] ?>">
                                                            <?php echo $cat['name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label" for="productdesc">Product Description</label>
                                            <textarea class="form-control" id="productdesc"
                                                placeholder="Enter Description" rows="3" style="min-height:120px"
                                                name="productdesc" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-3 border-0">
                                <a href="#addproduct-img-collapse" class="text-reset collapsed"
                                    data-bs-toggle="collapse" aria-expanded="false" aria-haspopup="true"
                                    aria-controls="addproduct-img-collapse">
                                    <div class="p-4">

                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar">
                                                    <div
                                                        class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                        02
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="font-size-16 mb-1">Product Image</h5>
                                                <p class="text-muted text-truncate mb-0">Fill all information below</p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i>
                                            </div>

                                        </div>

                                    </div>
                                </a>

                                <div id="addproduct-img-collapse" class="collapse"
                                    data-bs-parent="#addproduct-accordion">
                                    <div class="p-4 border-top">
                                        <div class="dz-message needsclick">
                                            <div class="mb-4">
                                                <label for="productIMG" class="form-label">Product Image</label>
                                                <input class="form-control" type="file" name="productIMG"
                                                    id="productIMG" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="productGallery" class="form-label">Product Gallery</label>
                                                <input class="form-control" type="file" name="productGallery[]"
                                                    id="productGallery" multiple required>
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
                        <button type="submit" name="add_product" class="btn btn-success"> <i
                                class=" bx bx-file me-1"></i> Add Product </button>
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
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#addProduct').submit(function(e) {
        e.preventDefault();

        var formData = new FormData();
        formData.append('productIMG', $('#productIMG')[0].files[0]);
        var files = $('#productGallery')[0].files;

        for (var i = 0; i < files.length; i++) {
            formData.append('productGallery[]', files[i]);
        }
        formData.append('productname', $('#productname').val());
        formData.append('manufacturerbrand', $('#manufacturerbrand').val());
        formData.append('price', $('#price').val());
        formData.append('category', $('#category').find(":selected").val());
        formData.append('productdesc', $('#productdesc').val());


        $.ajax({
            url: '<?php echo base_url("admin/add-product"); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                    $("#addProduct")[0].reset();
                    $("#success").show();
                    $('#success').html(dataResult.msg);
                    $('#AllCategory').DataTable().ajax.reload();

                } else if (dataResult.statusCode == 201) {
                    $('#success').html(dataResult.msg);
                }
            },
            error: function(xhr, status, error) {
                // Handle the error
                console.log('Upload failed: ' + error);
            }
        });
    });
});
</script>

<?= $this->endSection() ?>