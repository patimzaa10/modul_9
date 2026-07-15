<?php
//koneksi ke MySQL
$cnn = mysqli_connect('localhost', 'root', '');   
if(!$cnn) {
    echo "koneksi gagal";
}else{
    echo "koneksi berhasil";
}
?>