<?php

include_once("../classes/Kategori.php");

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

    if(count($error) > 0){
        foreach($error as $e){
            echo $e."<br>";
        }
    }

    else{
        $kategorite = new Kategori();
        $result = $kategorite->shtoKategori($emri,$pershkrimi);

        if($result){
            header("Location:../index.php");
        }
    }
}