<!DOCTYPE html>
<html lang="en">

<head>
    <title>Dashboard | Ecommerce Management System</title>

    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="">
    <meta name="author" content="Amit">
    <link rel="shortcut icon" href="">

    <!-- FontAwesome JS-->
    <script defer src="<?php echo site_url('assets'); ?>/plugins/fontawesome/js/all.min.js"></script>

    <!-- App CSS -->
    <link id="theme-style" rel="stylesheet" href="<?php echo site_url('assets'); ?>/css/portal.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
    <style>
    div#AllCategory_filter label input {
        width: 73%;
    }

    .avatar-title {
        width: 42px;
        height: 42px;
        text-align: center;
        vertical-align: middle;
        padding: 8px;
    }
    </style>
</head>

<body class="app">
    <?= $this->renderSection('content') ?>


    <!-- Javascript -->
    <script src="<?php echo site_url('assets'); ?>/plugins/popper.min.js"></script>
    <script src="<?php echo site_url('assets'); ?>/plugins/bootstrap/js/bootstrap.min.js"></script>





    <script src="<?php echo site_url('assets'); ?>/js/app.js"></script>

</body>

</html>