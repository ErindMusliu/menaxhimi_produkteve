<?php

include('../includes/header.php');
include("../classes/Produkt.php");

$id = $_GET['id'];
$produkt = new Produkt();
$produktet = $produkt->merrProduktSipasId($id);

include('../classes/Kategori.php');
$kategori = new Kategori();
$kategorite = $kategori->merrKategorite();


?>

<div class="container" style="min-height: 83vh;">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6 mt-5">
            <form action="produkt_edit.php" class="shadow-lg p-3 rounded-3" method="post">
               <h2 class="mb-4">Edito Produktin <strong><?php echo $produktet['emri']; ?></strong> </h2>

               <input type="hidden" name="id" value="<?php echo $id ?>">
                <!-- Emri -->

                <div class="mb-3">
                    <input type="text" name="emri" class="form-control" placeholder="Sheno Emrin" value="<?php echo $produktet['emri']; ?>">
                </div>

                <!-- Pershkrimi -->

                <div class="mb-3">
                    <textarea name="pershkrimi" id="pershkrimi" class="form-control" placeholder="Sheno Pershkrimin"><?php echo $produktet['pershkrimi']; ?></textarea>
                </div>

                <!-- Cmimi -->

                <div class="mb-3">
                    <input type="number" name="cmimi" class="form-control" placeholder="Sheno Cmimin" value="<?php echo $produktet['cmimi']; ?>">
                </div>

                <!-- Sasia -->

                <div class="mb-3">
                    <input type="number" name="sasia" class="form-control" placeholder="Sheno Sasine" value="<?php echo $produktet['sasia']; ?>">
                </div>

                <!-- Kategori Id -->

                <div class="mb-3">
                    <select name="kategoria" id="kategoria" class="form-select">
                 

                    <?php foreach($kategorite as $k){ ?>
                   
                        <option value="<?php echo $k['id'] ?>"><?php echo $k['emri'] ?></option>
                    
                    <?php } ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>

<?php 

include('../includes/footer.php');

?>