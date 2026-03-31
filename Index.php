<?php
require "vendor/autoload.php";


use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;


$qr =new QrCode('https://getbootstrap.com/docs/5.0/getting-strated/introduction/');
$writer=new PngWriter();
$result=$writer->write($qr);
header("Content-type: ".$result->getMimeType());
echo $result->getString();
?>