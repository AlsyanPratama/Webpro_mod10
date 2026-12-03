<?php
// Menangani permintaan AJAX dari index.html
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Tangkap data "nama" yang dikirim dengan method POST
    $nama = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";

    // Validasi: input tidak boleh kosong
    if ($nama === "") {
        http_response_code(400);
        echo "Input nama tidak boleh kosong!";
        exit;
    }

    // Cegah XSS dengan meng-escape karakter khusus
    $namaAman = htmlspecialchars($nama, ENT_QUOTES, "UTF-8");

    // Kembalikan response dalam format teks
    echo "Halo, " . $namaAman . "! Selamat datang di AJAX!";
} else {
    http_response_code(405);
    echo "Metode request tidak diizinkan.";
}