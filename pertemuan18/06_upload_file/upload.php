<?php
// Gagal upload biasanya karena file > upload_max_filesize / post_max_size
// Solusi di php.ini:
//   upload_max_filesize = 80M
//   post_max_size = 80M
// lalu restart Apache

if (isset($_FILES['berkas']))
{
    $err = $_FILES['berkas']['error'];

    if ($err == UPLOAD_ERR_INI_SIZE || $err == UPLOAD_ERR_FORM_SIZE)
    {
        echo "Gagal: ukuran file melebihi batas maksimum.";
    }
    else if ($err == UPLOAD_ERR_OK)
    {
        $tujuan = "uploads/" . basename($_FILES['berkas']['name']);
        if (move_uploaded_file($_FILES['berkas']['tmp_name'], $tujuan))
        {
            echo "Upload berhasil: " . $tujuan;
        }
        else
        {
            echo "Gagal memindahkan file.";
        }
    }
    else
    {
        echo "Upload gagal, kode error: " . $err;
    }
}
else
{
    echo "Tidak ada file yang dikirim.";
}
?>
