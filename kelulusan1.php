<?php
$a = $_POST["a"];
if($a < 75)
{
echo " <b> maaf anda tidak lulus tetap semangat,
nilai anda $a</b>";
}
else
{
echo " <b> selamat anda lulus,
nilai anda $a</b>";
}
?>
<br>
<a href="nilai kelulusan.php">hitung lagi</a>