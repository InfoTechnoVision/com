<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "info.technovisionsolutions@gmail.com"; // ganti dengan emailmu
    $subject = "Pesan dari Form Kontak";
    $message = "Nama: " . $_POST["nama"] . "\n";
    $message .= "Email: " . $_POST["email"] . "\n";
    $message .= "Pesan: " . $_POST["pesan"];

    $headers = "From: TehcnoVisions.com"; // boleh dikosongin atau ganti

    if (mail($to, $subject, $message, $headers)) {
        echo "Pesan berhasil dikirim!";
    } else {
        echo "Gagal mengirim pesan.";
    }
}
?>