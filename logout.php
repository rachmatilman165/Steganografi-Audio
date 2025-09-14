<?php

session_start();
session_destroy();

header("Location: awal_masuk.php");
exit();
