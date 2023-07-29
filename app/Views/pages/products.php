<?= $this->extend('layout/after_login_layout') ?>
<?= $this->section('content') ?>


<?= $this->include('components/header') ?>
<!--//app-header-->

<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <h1 class="app-page-title">Products</h1>
            <hr class="mb-4">

            <div class="app-card p-3 table-responsive text-nowrap">
                <table id="all_products" class="table mb-0 text-left">
                    <thead>
                        <tr>
                            <th>Product Title</th>
                            <th>Product Description</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Actions</th>

                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <!--//container-fluid-->
    </div>
    <!--//app-content-->

    <?= $this->include('components/footer') ?>

</div>
<!--//app-wrapper-->
<!--//app-wrapper-->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        function getWordStr(str) {
            return str.split(/\s+/).slice(0, 6).join(" ");
        }

        function getProducts() {
            $('#all_products').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [0, "desc"]
                ],
                columnDefs: [{
                    "orderable": false,
                    "searchable": false,
                    "targets": 1
                }],
                ajax: "<?php echo base_url("/admin/products-list"); ?>",

                columns: [{
                        //product_title: 'product_title',
                        "render": function(data, type, row, meta) {
                            return `<div class="d-flex align-items-center">
                                    <img src="<?php echo site_url('uploads/productImg/') ?>${row['5']}" alt="Oneplus" height="50" width="50" class="me-2 rounded">
                                    <div class="d-flex flex-column">
                                        <span class="lh-1">${row['0']}</span>
                                        <small class="text-muted">${row['2']}</small>
                                    </div>
                                </div>`;
                        }

                    },
                    {
                        //product_description: 'product_description'
                        "render": function(data, type, row, meta) {
                            return `<div>${getWordStr(row['1'])}...</div>`;
                        }
                    },
                    {
                        brand: 'brand'
                    },
                    {
                        price: 'price'
                    },
                    {
                        category: 'category'
                    },
                    {
                        "render": function(data, type, row, meta) {
                            return `<div class="d-grid gap-2 d-flex">
                                    <button class="btn btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal${row['7']}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                                    </svg>
                                    </button>
                                    <button id="deleteCategory" class="btn btn-sm" type="button" data-id-delete=${row['7']} ><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
                                    </svg></button>
                                </div>
                                <!-- Modal -->
                                    <div class="modal fade" id="exampleModal${row['7']}" tabindex="-1" aria-labelledby="exampleModalLabel${row['7']}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                        <label for="categor_name" class="form-label">Category</label>
                                                        <input type="text" class="form-control" id="categor_name_edit${row['7']}" value="${row['0']}">
                                                </div>
                                            
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button id="edit_cat_btn" type="button" class="btn btn-primary" data-edit-id=${row['7']}>Save changes</button>
                                        </div>
                                        </div>
                                    </div>
                                    </div>`;
                        }
                    }

                ]

            });

        }
        getProducts();
    });
</script>

<?= $this->endSection() ?>