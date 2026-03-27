<?php

include("../includes/header.php");
include("../classes/Produkt.php");

$search = htmlspecialchars(strip_tags(trim($_POST['search'])));
$produkt = new Produkt();
$produktet = $produkt->search($search);

?>

<div class="container" style="min-height: 90vh;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <p class="display-1">Ju kerkuat per kete: <strong><?php echo $search; ?></strong> </p>

            <div class="row">
                <div class="col-md-4 my-4">
                    <form action="search.php" method="post">
                        <div class="input-group">
                            <input type="search" name="search" class="form-control shadow-none">
                            <button class="btn btn-success">Search</button>
                        </div>
                    </form>
                </div>
            </div>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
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