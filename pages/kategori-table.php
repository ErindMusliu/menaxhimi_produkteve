<?php

include("../includes/header.php");
include("../classes/Produkt.php");

$produkt = new Produkt();
$produktet = $produkt->merrProduktet();

?>

<div class="container" style="min-height: 90vh;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <p class="display-1">Lista e Kategorive</p>

            <div class="row">
                <div class="col-md-4 my-4">
                    <form action="search-produkte.php" method="post">
                        <div class="input-group">
                            <input type="search" name="search" class="form-control shadow-none">
                            <button type="submit" class="btn btn-success">Search</button>
                        </div>
                    </form>
                </div>
            </div>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kategoria</th>
                        <th>Emri</th>
                        <th>Pershkrimi</th>
                        <th>Cmimi</th>
                        <th>Sasia</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($produktet as $p){ ?>
                        <tr>
                            <td><?php echo $p['id'] ?></td>
                            <td><?php echo $p['kategoria'] ?></td>
                            <td><?php echo $p['emri'] ?></td>
                            <td><?php echo $p['pershkrimi'] ?></td>
                            <td><?php echo $p['cmimi'] ?></td>
                            <td><?php echo $p['sasia'] ?></td>
                            <td><a class="btn btn-danger" href="delete_produkt.php?id=<?php echo $p['id']; ?>">Delete</a> <a class="btn btn-warning" href="edit_produkt.php?id=<?php echo $p['id']; ?>">Edit</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php

include("footer-admin.php");

?>