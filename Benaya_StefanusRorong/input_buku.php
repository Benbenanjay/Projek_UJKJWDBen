<?php
function ambildataForm()
{
    return [
        "kode_buku" => $_POST['kodeB'] ?? '',
        "judul_buku" => $_POST['judulB'] ?? '',
        "kategori" => $_POST['kategori'] ?? '',
        "penerbit" => $_POST['penerbit'] ?? '',
        "harga" => $_POST['harga'] ?? ''
    ];
}

$dataBuku = 'data_buku.json';

if (file_exists($dataBuku)) {
    $json = file_get_contents($dataBuku);
    $dataList = json_decode($json, true);
} else {
    $dataList = [];
}

$databaru = ambildataForm();

$databaru['no'] = count($dataList) + 1;

$dataList[] = $databaru;

file_put_contents($dataBuku, json_encode($dataList, JSON_PRETTY_PRINT));

echo "<script>
        alert('Data Berhasil Ditambahkan');
        window.location.href='form_buku.html';
    </script>";
exit;
?>