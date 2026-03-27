<?php

include('../includes/header.php');

?>

<div class="container" style="min-height: 83vh;">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6 mt-5">
            <form action="shto_produkt.php" enctype="multipart/form-data" class="shadow-lg p-3 rounded-3" method="post">
                <h2 class="mb-4">➕ Shto Produkte</h2>

                <!-- Emri -->

                <div class="mb-3">
                    <input type="text" name="emri" class="form-control" placeholder="Sheno Emrin">
                </div>

                <!-- Pershkrimi -->

                <div class="mb-3">
                    <textarea name="pershkrimi" id="pershkrimi" class="form-control" placeholder="Sheno Pershkrimin"></textarea>
                </div>

                <!-- Cmimi -->

                <div class="mb-3">
                    <input type="number" name="cmimi" class="form-control" placeholder="Sheno Cmimin">
                </div>

                <!-- Sasia -->

                <div class="mb-3">
                    <input type="number" name="sasia" class="form-control" placeholder="Sheno Sasine">
                </div>

                <!-- Kategori Id -->

                <div class="mb-3">
                    <select name="kategoria" id="kategoria" class="form-select">
                    <?php
                    include('../classes/Kategori.php');
                    $kategori = new Kategori();
                    $kategorite = $kategori->merrKategorite();
                    ?>

                    <?php foreach($kategorite as $k){ ?>
                    <option value="<?php echo $k['id'] ?>"><?php echo $k['emri'] ?></option>
                    <?php } ?>
                    </select>
                </div>

                <!-- Foto e produktit -->

                <div class="mb-3">
                    <input type="file" name="foto" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>

<?php 

include('../includes/footer.php');

?>