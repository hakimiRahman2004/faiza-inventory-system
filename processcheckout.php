<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sambung ke database
include "config/database.php";

// Periksa jika borang dihantar melalui kaedah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Tangkap data input dari borang Shopping Cart
    $nama = mysqli_real_escape_string($conn, $_POST['nama_penuh']);
    $emel = mysqli_real_escape_string($conn, $_POST['emel_rasmi']);
    $telefon = mysqli_real_escape_string($conn, $_POST['no_telefon']);

    // Pastikan input tidak kosong
    if (!empty($nama) && !empty($emel) && !empty($telefon)) {
        
        // Simpan maklumat ke dalam jadual customer
        $query = "INSERT INTO customer (Name, ContactEmail, Phone) VALUES ('$nama', '$emel', '$telefon')";
        
        if (mysqli_query($conn, $query)) {
            // Jika berjaya, kosongkan cart jika perlu (cth: unset($_SESSION['cart']);)
            
            // Hantar pengguna terus ke halaman senarai pesanan
            echo "<script>
                    alert('Pesanan anda telah berjaya dihantar!');
                    window.location.href = 'manageoderbyemp.php';
                  </script>";
            exit();
        } else {
            echo "Ralat Sistem: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Sila isi semua maklumat pelanggan yang wajib!'); window.history.back();</script>";
    }
} else {
    // Jika cuba akses fail ini secara terus, tendang balik ke cart
    header("Location: chartcustomer.php");
    exit();
}
?>