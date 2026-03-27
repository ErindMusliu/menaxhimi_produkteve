<?php

include("../classes/Produkt.php");

$id = $_GET['id'];
$produkt = new Produkt();
$produkt->fshiProdukt($id);