<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <!-- Link untuk Font Awesome -->
    <link href="../Font-Awesome/css/all.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../assets/img/smp/lg1.png" type="" />
    <link rel="stylesheet" href="../bootstrap/dist/css/bootstrap.min.css" type="" />
    <link rel="stylesheet" href="../assets/css/login.css?v=<?= time(); ?>">

</head>

<body>
    <div class="wrapper">
        <div class="text-center mb-2 name">Selamat Datang</div>
        <div class="logo">
            <img src="../assets/img/smp/lg1.png" alt="Logo Kantor Desa">
        </div>

        <form class="p-3 mt-3" id="login">
            <div class="form-field d-flex align-items-center">
                <span class="far fa-user m-2"></span>
                <input type="text" name="username" id="userName" placeholder="Username">
            </div>
            <div class="form-field d-flex align-items-center">
                <span class="fas fa-key m-2"></span>
                <input type="password" name="password" id="password" placeholder="Password">
                <span class="fas fa-eye toggle-password m-3 text-secondary"
                    onclick="togglePasswordVisibility('password')" style="cursor: pointer;"></span>
            </div>


            <button type="submit" class="btn">Login</button>
        </form>
    </div>
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
    <script src="../assets/js/sweetalert2.all.min.js"></script>
    <script src="../assets/js/login.js?v=<?= time(); ?>"></script>
</body>

</html>