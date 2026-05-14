<h2>While Loop</h2>
<?php  // untuk memulai menulis kode
$angka = 0; // inisial variabel awal

while ($angka < 8) { // menetapkan batas maksimal perulangan (kurang dari delapan)

  echo $angka; // menampilkan nilai variabel
  $angka++; // menambahkan nilai variabel sebanyak 1 poin  (increment)
}
?>  
<hr>
<h2>While Break</h2>
<?php // untuk memulai menulis kode
$angka = 1; // Inisial variabel awal

while ($angka < 8) { // Menetapkan perulangan (selama angka kurang dari 8)
    if ($angka == 5) break; // Menghentikan  proses perulangan saat angka mencapai 5
    echo "angka-". $angka; // Menampilkan nilai variabel
    echo "<br>"; //membuat baris baru
    $angka++; // Menambahkan nilai variabel sebanyak 1 (increment)
}
?>  
<hr>
<h2>While Continue</h2>
<?php // untuk memulai menulis kode
$angka = 0; // Inisial variabel awal

while ($angka < 7) { 
    $angka++; // Increment diletakkan di atas agar tidak terjadi infinite loop saat terkena continue

    if ($angka == 5)  continue; // Melompati barang ke-5 dan langsung ke barang ke-6

    echo "Barang masuk-" . $angka; // Menampilkan teks barang masuk disertai nomor
    echo "<br>"; // membuat baris baru
}
?>   
<hr>
<h2>While Alternatif Syntax</h2>
<?php  //untuk memulai menulis kode
$barang = 1; //inisial variabel dimulai dari angka 1

while ($barang <=6): //pengulangan akan berulang sampai barang ke 6
  echo "Barang masuk-" . $barang; //menampilkan jumlah barang masuk dan nomornya
  echo "<br>"; //membuat baris baru
  $barang++; //menambah nilai variabel (increment)
endwhile; //akhir dari pengulangan while untuk mengganti kurung kurawal ({})
?>  
<hr>
<h2>Do While Loop</h2>
<?php //untuk memulai menulis kode
$angka = 1; // inisial variabel dimulai dari angka 1

do {  // digunakan untuk menjalankan perulangan
  echo $angka; //untuk menampilkan jumlah angka
  $angka++; //menambah nilai variabel sebanyak 1
} while ($angka < 6); //untuk menentukan kapan harus lanjut atau berhenti
?>  
<hr>
<h2>Do While Break</h2>
<?php // untuk memulai menulis kode
$angka = 1; // inisial variabel dimulai dari angka 1

do { // digunakan untuk menjalankan perulangan
  
  if ($angka == 4) break; // menghentikan proses pengulangan saat mencapai angka 4
  echo "angka-" . $angka; // untuk menampilkan jumlah angka
  echo "<br>"; // membuat baris baru
  $angka++; // menambah nilai variabel sebanyak 1 (increment)
} while ($angka < 6); // untuk menentukan kapan harus lanjut atau berhenti
?> 
<hr>
<h2>Do While Continue</h2>
<?php // untuk memulai menulis kode
$angka = 0; // inisial variabel dimulai dari angka 0 (agar angka 1 bisa diproses)

do { // digunakan untuk menjalankan perulangan
  $angka++; // menambah nilai variabel sebanyak 1 (increment) di awal agar tidak terjebak loop
  if ($angka == 4) continue; // lompati sisa kode di bawah jika angka mencapai 4
  echo "angka-" . $angka; // untuk menampilkan jumlah angka
  echo "<br>"; // membuat baris baru
} while ($angka < 6); // untuk menentukan kapan harus lanjut atau berhenti
?> 
<hr>
<h2>For Loop </h2>
<?php // untuk memulai menulis kode
for ($i = 1; $i <= 10; $i++) {
      // $i = 1    -> inisial variabel awal (dimulai dari angka 1)
      // $i <= 10  -> menetapkan batas maksimal perulangan (berhenti jika lebih dari 10)
      // $i++      -> menambahkan nilai variabel sebanyak 1 poin (increment) setiap putaran

  echo "Nomor urut: $i <br>"; // menampilkan teks dan nilai variabel ke layar
}
?>
<hr>
<h2>For Break</h2>
<?php
for ($i = 1; $i <= 10; $i++) {
      // $i = 1    -> inisial variabel awal (dimulai dari angka 1)
      // $i <= 10  -> menetapkan batas maksimal perulangan (berhenti jika lebih dari 10)
      // $i++      -> menambahkan nilai variabel sebanyak 1 poin (increment) setiap putaran

  if ($i == 3) break; // instruksi untuk menghentikan perulangan jika sudah mencapai nomor urut 3
  echo "Nomor urut: $i <br>";  // menampilkan teks dan nilai variabel ke layar selama belum dihentikan
}
?>
<hr>
<h2>For Continue</h2>
<?php
for ($i = 1; $i <= 10; $i++) {
      // $i = 1    -> inisial variabel awal (dimulai dari angka 1)
      // $i <= 10 -> menetapkan batas maksimal perulangan (berhenti jika lebih dari 10)
      // $i++      -> menambahkan nilai variabel sebanyak 1 poin (increment) setiap putaran
 
  if ($i == 6) continue; // instruksi untuk melewati sisa kode di bawahnya dan lanjut ke angka 7
  echo "Nomor urut: $i <br>"; // menampilkan teks dan nilai variabel ke layar
}

?>
<hr>
<h2>For Alternatif Syntax</h2>
 <?php
for ($i = 0; $i <= 10; $i++): // memulai perulangan dengan titik dua (:) sebagai pengganti ({)

 echo "The number is: $i <br>"; // menampilkan teks dan nilai variabel ke layar

 endfor; // mengakhiri perulangan dengan kata kunci endfor; sebagai pengganti  (})
 ?>
 <hr>
<h2>Perbaikan jika menggunakan increment</h2>
<?php  // untuk memulai menulis kode php

for ($hitung = 0; $hitung < 10; $hitung++) { 
    // $hitung = 0   -> inisialisasi variabel dimulai dari angka 0
    // $hitung < 10  -> batas perulangan (berhenti jika sudah mencapai angka 10)
    // $hitung++     -> increment: menambah 1 angka agar suatu saat mencapai angka 10

    echo "Hitungan ke - " . $hitung . "<br>"; // menampilkan hasil hitungan maju
}
?> 
<hr>
<h2>Perbaikan jika menggunakan decrement</h2>
<?php  // untuk memulai menulis kode php

for ($hitung = 10; $hitung > 0; $hitung--) { 
    // $hitung = 10  -> inisialisasi dimulai dari angka besar (10)
    // $hitung > 0   -> kondisi: perulangan jalan selama angka lebih besar dari 0
    // $hitung--     -> decrement: mengurangi 1 angka setiap putaran sampai menyentuh 0

    echo "Hitungan ke - " . $hitung . "<br>"; // menampilkan hasil hitung mundur
}
?>