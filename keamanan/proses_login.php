<?php
include 'koneksi.php';

function checkpenggunahType($username)
{
    global $koneksi;
    $query_admin = "SELECT * FROM admin WHERE username = '$username'";
    $query_kepala_sekolah = "SELECT * FROM kepala_sekolah WHERE username = '$username'";
    $query_guru = "SELECT * FROM guru WHERE username = '$username'";
    $query_wali_kelas = "SELECT * FROM wali_kelas WHERE username = '$username'";
    $query_siswa = "SELECT * FROM siswa WHERE username = '$username'";

    $result_admin = mysqli_query($koneksi, $query_admin);
    $result_kepala_sekolah = mysqli_query($koneksi, $query_kepala_sekolah);
    $result_guru = mysqli_query($koneksi, $query_guru);
    $result_wali_kelas = mysqli_query($koneksi, $query_wali_kelas);
    $result_siswa = mysqli_query($koneksi, $query_siswa);

    if (mysqli_num_rows($result_admin) > 0) {
        return "admin";
    } elseif (mysqli_num_rows($result_kepala_sekolah) > 0) {
        return "kepala_sekolah";
    } elseif (mysqli_num_rows($result_guru) > 0) {
        return "guru";
    } elseif (mysqli_num_rows($result_wali_kelas) > 0) {
        return "wali_kelas";
    } elseif (mysqli_num_rows($result_siswa) > 0) {
        return "siswa";
    } else {
        return "not_found";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Lakukan validasi data
    if (empty($username) && empty($password)) {
        echo "tidak_ada_data";
        exit();
    }
    if (empty($username)) {
        echo "username_tidak_ada";
        exit();
    }

    if (empty($password)) {
        echo "password_tidak_ada";
        exit();
    }


    $penggunahType = checkpenggunahType($username);
    if ($penggunahType !== "not_found") {
        $query_penggunah = "SELECT * FROM $penggunahType WHERE username = '$username'";
        $result_penggunah = mysqli_query($koneksi, $query_penggunah);

        if (mysqli_num_rows($result_penggunah) > 0) {
            $row = mysqli_fetch_assoc($result_penggunah);
            $hashed_password = $row['password'];

            if ($password === $hashed_password) {

                // Process login for other penggunah types
                session_start();
                $_SESSION['username'] = $username;

                switch ($penggunahType) {
                    case "admin":
                        $_SESSION['id_admin'] = $row['id_admin'];
                        break;
                    case "kepala_sekolah":
                        $_SESSION['id_kepala_sekolah'] = $row['id_kepala_sekolah'];
                        break;
                    case "guru":
                        $_SESSION['id_guru'] = $row['id_guru'];
                        break;
                    case "wali_kelas":
                        $_SESSION['id_wali_kelas'] = $row['id_wali_kelas'];
                        break;
                    case "siswa":
                        $_SESSION['id_siswa'] = $row['id_siswa'];
                        break;
                    default:
                        break;
                }

                // Success response
                switch ($penggunahType) {
                    case "admin":
                        echo "success:" . $username . ":" . $penggunahType . ":" . "../pengguna/admin/";
                        break;
                    case "kepala_sekolah":
                        echo "success:" . $username . ":" . $penggunahType . ":" . "../pengguna/kepala_sekolah/";
                        break;
                    case "guru":
                        echo "success:" . $username . ":" . $penggunahType . ":" . "../pengguna/guru/";
                        break;
                    case "wali_kelas":
                        echo "success:" . $username . ":" . $penggunahType . ":" . "../pengguna/wali_kelas/";
                        break;
                    case "siswa":
                        echo "success:" . $username . ":" . $penggunahType . ":" . "../pengguna/siswa/";
                        break;
                    default:
                        echo "success:" . $username . ":" . $penggunahType . ":" . "../berlangganan/login";
                        break;
                }
            } else {
                echo "error_password";
            }
        } else {
            echo "error_username";
        }
    } else {
        echo "error_username";
    }
}
