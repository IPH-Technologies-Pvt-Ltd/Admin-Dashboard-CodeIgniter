<?= $this->extend('layout/after_login_layout') ?>
<?= $this->section('content') ?>


<?= $this->include('components/header') ?>
<!--//app-header-->

<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="row">
                <div class="col-12 col-md-3">
                    <h1 class="app-page-title">Manage Categories</h1>
                </div>
                <div class="col-12 col-md-9">
                    <div id="successmsg" class="mb-3 text-danger"></div>
                </div>
            </div>

            <hr class="mb-4">
            <div class="row g-4 settings-section">
                <div class="col-12 col-md-6">
                    <div class="app-card app-card-settings shadow-sm p-4">

                        <div class="app-card-body">
                            <div id="success" class="mb-3 text-danger"></div>
                            <form id="category_form" class="settings-form" method="post" action="">
                                <div class="mb-3">
                                    <label for="category_name" class="form-label">Category Name<span class="ms-2"
                                            data-bs-container="body" data-bs-toggle="popover"
                                            data-bs-trigger="hover focus" data-bs-placement="top"
                                            data-bs-content="Name of the category"><svg width="1em" height="1em"
                                                viewBox="0 0 16 16" class="bi bi-info-circle" fill="currentColor"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd"
                                                    d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                                <path
                                                    d="M8.93 6.588l-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588z" />
                                                <circle cx="8" cy="4.5" r="1" />
                                            </svg></span></label>
                                    <input type="text" class="form-control" id="category_name" placeholder="Category..."
                                        name="category_name" required>
                                </div>

                                <button id="add_categorybtn" type="submit" name="add_category"
                                    class="btn app-btn-primary">Add
                                    Category</button>
                            </form>
                        </div>
                        <!--//app-card-body-->

                    </div>
                    <!--//app-card-->
                </div>
                <div class="col-12 col-md-6">
                    <div class="app-card app-card-settings shadow-sm p-4">
                        <h3 class="section-title">Categories</h3>
                        <table id="AllCategory" class="table mb-0 text-left">
                            <thead>
                                <tr>
                                    <th style="width: 70%;">Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">


                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <!--//row-->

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
    function getCategory() {
        $('#AllCategory').DataTable({
            processing: true,
            serverSide: true,
            bInfo: false,
            bLengthChange: false,
            order: [
                [0, "desc"]
            ],
            columnDefs: [{
                "orderable": false,
                "searchable": false,
                "targets": 1
            }],
            ajax: "<?php echo base_url("/admin/category-list"); ?>",
            columns: [{
                    name: 'name'
                },
                {
                    "render": function(data, type, row, meta) {
                        return `<div class="d-grid gap-2 d-flex">
                                    <button class="btn btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal${data}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
</svg>
                                    </button>
                                    <button id="deleteCategory" class="btn btn-sm" type="button" data-id-delete=${data} ><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
</svg></button>
                                </div>
                                <!-- Modal -->
<div class="modal fade" id="exampleModal${data}" tabindex="-1" aria-labelledby="exampleModalLabel${data}" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
           <div class="mb-3">
                    <label for="categor_name" class="form-label">Category</label>
                    <input type="text" class="form-control" id="categor_name_edit${data}" value="${row['0']}">
            </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="edit_cat_btn" type="button" class="btn btn-primary" data-edit-id=${data}>Save changes</button>
      </div>
    </div>
  </div>
</div>`;
                    }
                }

            ]

        });

    }
    getCategory();
    $(document).on('submit', '#category_form', function(event) {
        event.preventDefault();
        $("#add_categorybtn").attr("disabled", "disabled");
        $.ajax({
            url: "<?php echo base_url("admin/add-category"); ?>",
            type: "POST",
            data: {
                name: $('#category_name').val()
            },
            success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                    $("#add_categorybtn").removeAttr("disabled");
                    $('#category_name').val('');
                    $("#success").show();
                    $('#success').html(dataResult.msg);
                    $('#AllCategory').DataTable().ajax.reload();

                } else if (dataResult.statusCode == 201) {
                    $('#success').html(dataResult.msg);
                }


            }
        });
    });
    //delete action perform here
    $("body").delegate("#deleteCategory", "click", function() {
        if (confirm("Are you sure you want to delete this?")) {
            var id = $(this).attr("data-id-delete");

            $.ajax({
                url: "<?php echo base_url("admin/delete-category"); ?>",
                type: "POST",
                data: {
                    id: id
                },
                success: function(dataResult) {
                    var dataResult = JSON.parse(dataResult);
                    if (dataResult.statusCode == 200) {
                        $("#successmsg").show();
                        $('#successmsg').html(dataResult.msg);
                        $('#AllCategory').DataTable().ajax.reload();

                    } else if (dataResult.statusCode == 201) {
                        $('#successmsg').html(dataResult.msg);
                    }


                }
            });

        } else {
            return false;
        }
    });

    //delete action close here

    //Edit action perform here
    $("body").delegate("#edit_cat_btn", "click", function() {
        var id = $(this).attr("data-edit-id");

        $.ajax({
            url: "<?php echo base_url("admin/edit-category"); ?>",
            type: "POST",
            data: {
                id: id,
                name: $('#categor_name_edit' + id).val()
            },
            success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                    $("#successmsg").show();
                    $('#successmsg').html(dataResult.msg);

                    $('.modal').each(function() {
                        $(this).modal('hide');
                    });
                    $('#AllCategory').DataTable().ajax.reload();

                } else if (dataResult.statusCode == 201) {
                    $('#successmsg').html(dataResult.msg);
                }


            }
        });


    });
    //Edit action perform here
});
</script>

<?= $this->endSection() ?>