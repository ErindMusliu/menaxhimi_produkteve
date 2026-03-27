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

    if(count($error) > 0){
        foreach($error as $e){
            echo $e."<br>";
        }
    }

    else{
        $id = htmlspecialchars(strip_tags(trim($_POST['id'])));
        $produkt = new Produkt();
        $produktet = $produkt->perditesoProdukt($id, $emri, $pershkrimi, $cmimi, $sasia, $kategoria);

        if($produktet){
            header("Location:../index.php");
        }
    }
}