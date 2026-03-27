<?php

include('../includes/header.php');
include("../classes/Kategori.php");

$id = $_GET['id'];
$kategori = new Kategori();
$kategorite = $kategori->merrKategoriSipasId($id);

?>

<div class="container" style="min-height: 83vh;">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6 mt-5">
            <form action="kategori_edit.php" class="shadow-lg p-3 rounded-3" method="post">
                <h2 class="mb-4">Edito Kategorine <strong><?php echo $kategorite['emri']; ?></strong></h2>

                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <!-- Emri -->

                <div class="mb-3">
                    <input type="text" name="emri" class="form-control" placeholder="Sheno Emrin" value="<?php echo $kategorite['emri']; ?>">
                </div>

                <!-- Pershkrimi -->

                <div class="mb-3">
                    <textarea name="pershkrimi" id="pershkrimi" class="form-control" placeholder="Sheno Pershkrimin" value="<?php echo $kategorite['pershkrimi']; ?>"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>

<?php 

include('../includes/footer.php');

?>