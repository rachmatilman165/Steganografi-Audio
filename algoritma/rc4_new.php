<?php
function initializeSBox($key)
{
    $sBox = range(0, 255);
    $j = 0;
    $keyLength = strlen($key);

    for ($i = 0; $i < 256; $i++) {
        $j = ($j + $sBox[$i] + ord($key[$i % $keyLength])) % 256;
        list($sBox[$i], $sBox[$j]) = array($sBox[$j], $sBox[$i]);
    }

    return $sBox;
}

function generateKeyStream($sBox, $length)
{
    $keyStream = array();
    $i = 0;
    $j = 0;

    for ($k = 0; $k < $length; $k++) {
        $i = ($i + 1) % 256;
        $j = ($j + $sBox[$i]) % 256;
        list($sBox[$i], $sBox[$j]) = array($sBox[$j], $sBox[$i]);
        $keyStream[] = $sBox[($sBox[$i] + $sBox[$j]) % 256];
    }

    return $keyStream;
}

function rc4Encrypt($data, $key)
{
    $sBox = initializeSBox($key);
    $keyStream = generateKeyStream($sBox, strlen($data));

    $encryptedData = "";
    for ($i = 0; $i < strlen($data); $i++) {
        $encryptedData .= chr(ord($data[$i]) ^ $keyStream[$i]);
    }

    return $encryptedData;
}

function rc4Decrypt($encryptedData, $key)
{
    return rc4Encrypt($encryptedData, $key); // Enkripsi dan dekripsi RC4 sama
}

// Contoh penggunaan
// $plaintext = "Hello, RC4!";
// $key = "yomang";
// $encrypted = rc4Encrypt($plaintext, $key);
// $decrypted = rc4Decrypt($encrypted, $key);

// echo "Plaintext: $plaintext\n";
// echo "Encrypted: $encrypted\n";
// echo "Decrypted: $decrypted\n";
