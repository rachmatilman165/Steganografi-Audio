<?php
function hideMessageInAudio($audioPath, $message)
{
    // Baca file audio
    $audioData = file_get_contents($audioPath);

    // Konversi pesan menjadi biner
    $binaryMessage = strToBin($message);
    $binaryMessageLength = strlen($binaryMessage);

    // Periksa apakah pesan terlalu panjang untuk disisipkan dalam audio
    $audioDataLength = strlen($audioData);
    $maxMessageLength = $audioDataLength / 8;
    if ($binaryMessageLength > $maxMessageLength) {
        die('Pesan terlalu panjang untuk disisipkan dalam audio.');
    }

    // Sisipkan panjang pesan pada 32 bit pertama dalam audio
    $audioData = strInsert($audioData, $binaryMessageLength, 0, 32);

    // Sisipkan pesan dalam audio menggunakan LSB
    for ($i = 0; $i < $binaryMessageLength; $i++) {
        $index = 44 + $i;
        $audioData = strInsert($audioData, $binaryMessage[$i], $index, 1);
    }

    // Simpan audio baru yang telah disisipkan pesan
    file_put_contents('audio_with_message.wav', $audioData);
    echo 'Pesan berhasil disisipkan dalam audio.';
}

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

// Contoh penggunaan
$audioPath = $_FILES["audios"]["tmp_name"];
