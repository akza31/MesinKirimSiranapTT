<?php
$id = "KDRSKEMKES"; 
//kode rs dari kemenkes
$pass = "PASSBRIDGING";
//Get Timestamp
$dt = new DateTime("now", new DateTimeZone("UTC"));
$timestamp = $dt->getTimestamp();
// update data tempat tidur
$url = "https://sirs.kemkes.go.id/fo/index.php/Fasyankes";
$method = "PUT";

// Detail koneksi
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nm_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query SQL
$sql = "SELECT 'id_tt' as id_tt, 'nama_bangsal' as ruang,if(count(no_rm)>15,'15',count(no_rm)) as terpakai, '15' as jumlah  FROM tabel_tt where kode_bangsal like 'kode_bangsal' group by kode_bangsal,kelas";
$result = $conn->query($sql);

// Menampilkan hasil
if ($result->num_rows > 0) {
    // Output data untuk setiap baris
    
        while ($row = $result->fetch_assoc()) {
            $id_tt = $row['id_tt'];
            $ruang = $row['ruang'];
            $jumlah = $row['jumlah'];
            $terpakai = $row['terpakai'];
        }
    } else {
        echo "0 hasil";
    }
    
    $xdata = array(
        'id_tt' => $id_tt,
        'ruang' => $ruang,
        'jumlah' => $jumlah,
        'terpakai' => $terpakai,
    );

$curl = curl_init(); curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HEADER, false); 
curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($xdata));
curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_HTTPHEADER, array( "X-rs-id: ".$id, "X-Timestamp: ".$timestamp,"X-pass: ".$pass, "Content-type: application/json"
));
$result = curl_exec($curl);
curl_close($curl);
echo $result;
// simpan log
$path = "/var/www/html/log/";
$log_name = "LOG_".date('d-m-Y H:i').".txt";
file_put_contents($path.$log_name, $result);
$timestamp = date("Y-m-d H:i:s");
file_put_contents("log.txt", "SHF $timestamp\n", FILE_APPEND);
?>