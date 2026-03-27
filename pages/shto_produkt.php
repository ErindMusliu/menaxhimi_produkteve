<?php

include_once("../classes/Produkt.php");

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $error = [];

    if(isset($_POST['emri']) && !empty($_POST['emri'])){
        $emri = htmlspecialchars(strip_tags(trim($_POST['emri'])));
    }

    else{
        $error[] = "Ju lutem plotesoni fushen e Emrit";
    }

    if(isset($_POST['pershkrimi']) && !empty($_POST['pershkrimi'])){
        $pershkrimi = htmlspecialchars(strip_tags(trim($_POST['pershkrimi'])));
    }

    else{
        $error[] = "Ju lutem plotesoni fushen e Pershkrimit";
    }

    if(isset($_POST['cmimi']) && !empty($_POST['cmimi'])){
        $cmimi = htmlspecialchars(strip_tags(trim($_POST['cmimi'])));
    }

    else{
        $error[] = "Ju lutem plotesoni fushen e Cmimimit";
    }

    if(isset($_POST['sasia']) && !empty($_POST['sasia'])){
        $sasia = htmlspecialchars(strip_tags(trim($_POST['sasia'])));
    }

    else{
        $error[] = "Ju lutem plotesoni fushen e Sasise";
    }

    if(isset($_POST['kategoria']) && !empty($_POST['kategoria'])){
        $kategoria = htmlspecialchars(strip_tags(trim($_POST['kategoria'])));
    }

    else{
        $error[] = "Ju lutem zgjedheni Kategorine";
    }

    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $file_name = $_FILES['foto']['name'];
        $file_size = $_FILES['foto']['size'];
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_type = $_FILES['foto']['type'];

        $extensions = ['jpg','png','jpeg','wepb'];
        $file_ext = strtolower(pathinfo($file_name,PATHINFO_EXTENSION));
        $new_file = uniqid('photo',true).".".$file_ext;

        if(!move_uploaded_file($file_tmp,"image/" . $new_file)){
            die("Gabim");
        }
    }

    else{
        $error[] = "Ju lutem beni upload foton e produktit";
    }

    if(count($error) > 0){
        foreach($error as $e){
            echo $e."<br>";
        }
    }

    else{
        $produkt = new Produkt();
        $produktet = $produkt->shtoProdukt($emri, $pershkrimi, $cmimi, $sasia, $new_file, $kategoria);

        if($produktet){
            header("Location:../index.php");
        }
    }
}