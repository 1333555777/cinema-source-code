<?php
include './rule/cxurl.php';
$url = $cxlink."?p=1";
$data=json_decode(file_get_contents($url),true);
?>
