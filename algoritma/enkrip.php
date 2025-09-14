<?php
function KSA($k)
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

function PRGA($text)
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

// $isi = $_POST["text"];
$key = "xxx";


// for ($i = 0; $i < strlen($isi); $i++) {
//     $a[$i] = ord($isi[$i]);/*ord untuk mengubah nilai ascii to decimal */
//     $b[$i] = chr($a[$i]);/*chr untuk mengembalikan nilai decimal to ascii*/
// }

KSA($key);
// Algoritma Enkripsi RC4
function enkrips($isi)
{
    $hsl_enc = '';
    $wew = '';
    for ($i = 0; $i < strlen($isi); $i++) {
        $x[$i] = ord($isi[$i]); /*rubah ASCII ke desimal*/
        $enc[$i] = PRGA($x[$i]); /*proses enkripsi RC4*/
        $chr_enc[$i] = chr($enc[$i]);

        $hsl_enc = $hsl_enc . $chr_enc[$i];
        $wew = $wew . $enc[$i] . ', ';
    }
    return $hsl_enc;
}

// $hasil_enkrips = enkrips($isi);
// echo "hasil enkripsi :" . $hasil_enkrips;






//   ---------------------------
