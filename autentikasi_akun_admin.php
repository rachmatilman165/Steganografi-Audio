<?php

if (!isset($_SESSION["Login"]) || $_SESSION["Login"] != true) {
	header("Location: pagenotfound/colorlib-error-404-4/index.html");
} else if ($_SESSION["kode_akun"] != 1) {
	header("Location: pagenotfound/colorlib-error-404-4/index.html");
}
