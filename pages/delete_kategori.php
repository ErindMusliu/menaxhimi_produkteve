<?php

include("../classes/Kategori.php");

$id = $_GET['id'];
$kategori = new Kategori();
$kategori->fshiKategori($id);