<?php

include('../includes/header.php');

?>

<div class="container" style="min-height: 83vh;">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6 mt-5">
            <form action="shto_kategori.php" class="shadow-lg p-3 rounded-3" method="post">
                <h2 class="mb-4">➕ Shto Kategori</h2>

                <!-- Emri -->

                <div class="mb-3">
                    <input type="text" name="emri" class="form-control" placeholder="Sheno Emrin">
                </div>

                <!-- Pershkrimi -->

                <div class="mb-3">
                    <textarea name="pershkrimi" id="pershkrimi" class="form-control" placeholder="Sheno Pershkrimin"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>

<?php 

include('../includes/footer.php');

?>