<?php

// ---------------------------------------

function ksa_dec($k)
{  //proses KSA key scheduling algoritm
    //isi array s
    global $s;
    $s = array();
    for ($i = 0; $i < 256; $i++) {
        //ambil nilai ASCII dari tiap karakter password
        // $key[$i]=ord($k[$i % strlen($k)]);
        $s[$i] = $i; //isi array s 0 s/d 255
    }
    //masukan password ke array key secara berulang sampai penuh

    //permutasi/pengacakan isi array s
    $j = 0;
    $i = 0;
    for ($i = 0; $i < 256; $i++) {
        $j = ($j + $s[$i] + ord($k[$i % strlen($k)])) % 256;

        //swap
        $temp = $s[$i];
        $s[$i] = $s[$j];
        $s[$j] = $temp;
    }
}

function PRGA_dec($text)
{ //pseudo-random generation algorithm(PRGA)
    global $s;
    $x = 0;
    $y = 0;
    $hasil = '';
    for ($i = 1; $i <= strlen($text); $i++) {
        $x = ($x + 1) % 256;
        $y = ($y + $s[$x]) % 256;

        //swap
        $temp = $s[$x];
        $s[$x] = $s[$y];
        $s[$y] = $temp;
        /*proses XOR antara text dengan kunci
      dengan $text sebagai text
      dan $s sebagai kunci*/
        $hasil = ($text ^ $s[($s[$x] + $s[$y]) % 256]) % 256;
        return $hasil;
    }
}

$keys = "xxx";
$hsl_dec = '';


ksa_dec($keys);
// Algoritma Dekripsi RC4
function dekrip($teksdariaudio)
{
    $hsl_dec = '';
    for ($i = 0; $i < strlen($teksdariaudio); $i++) {
        $y[$i] = ord($teksdariaudio[$i]); /*rubah ASCII ke desimal*/
        $dec[$i] = PRGA_dec($y[$i]); /*proses dekripsi RC4*/
        $chr_dec[$i] = chr($dec[$i]); /*rubah desimal ke ASCII*/

        $hsl_dec = $hsl_dec . $chr_dec[$i];
    }
    return $hsl_dec;
}

// ---------------------


// echo 'pesan yang diambil dari audio setelah didekripsi : ' . dekrip($retrievedMessage);


// Contoh penggunaan
