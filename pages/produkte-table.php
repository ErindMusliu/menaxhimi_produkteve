<?php

include("../includes/header.php");
include("../classes/Kategori.php");

$kategori = new Kategori();
$kategorite = $kategori->merrKategorite();

?>

<div class="container" style="min-height: 90vh;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <p class="display-1">Lista e Kategorive</p>

            <div class="row my-4">
                <div class="col-md-4">
                    <a href="shtrenjte.php" class="btn btn-success">Me shtrenjte</a>
                    <a href="lire.php" class="btn btn-success">Me lire</a>
                </div>
            </div>

            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Emri</th>
                        <th>Pershkrimi</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($kategorite as $k){ ?>
                        <tr>
                            <td><?php echo $k['id'] ?></td>
                            <td><?php echo $k['emri'] ?></td>
                            <td><?php echo $k['pershkrimi'] ?></td>
                            <td><a class="btn btn-danger" href="delete_kategori.php?id=<?php echo $k['id']; ?>">Delete</a> <a class="btn btn-warning" href="edit_kategori.php?id=<?php echo $k['id']; ?>">Edit</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php

include("../includes/footer.php");

?>