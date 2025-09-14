
<?php

function retrieveMessageFromAudio($audioPath)
{
    // Baca file audio
    $audioData = file_get_contents($audioPath);

    // Baca panjang pesan dari 32 bit pertama dalam audio
    $binaryMessageLength = substr($audioData, 0, 32);

    // Baca pesan dari audio menggunakan LSB
    $message = '';
    for ($i = 0; $i < $binaryMessageLength; $i++) {
        $index = 44 + $i;
        $bit = substr($audioData, $index, 1);
        $message .= $bit;
    }

    // Konversi pesan biner menjadi teks
    $retrievedMessage = binToStr($message);

    return $retrievedMessage;
}

function strToBin($string)
{
    $binary = '';
    $length = strlen($string);
    for ($i = 0; $i < $length; $i++) {
        $binary .= str_pad(decbin(ord($string[$i])), 8, '0', STR_PAD_LEFT);
    }
    return $binary;
}

function binToStr($binary)
{
    $string = '';
    $length = strlen($binary);
    for ($i = 0; $i < $length; $i += 8) {
        $byte = substr($binary, $i, 8);
        $string .= chr(bindec($byte));
    }
    return $string;
}

function strInsert($string, $insert, $index, $length)
{
    $start = substr($string, 0, $index);
    $end = substr($string, $index + $length);
    return $start . $insert . $end;
}

$audioPath = $_FILES["audios"]["tmp_name"];
$retrievedMessage = retrieveMessageFromAudio($audioPath);

// echo 'Pesan yang berhasil diambil dari audio: ' . $retrievedMessage;
?>