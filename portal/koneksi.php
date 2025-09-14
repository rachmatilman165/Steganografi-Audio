<?php
	
$konek = mysqli_connect("localhost", "root", "", "stego_audios");
	
if(mysqli_connect_errno()){
	printf ("Gagal terkoneksi : ".mysqli_connect_error());
	exit();
}
