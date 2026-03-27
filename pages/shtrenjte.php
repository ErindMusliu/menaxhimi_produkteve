<?php

include("../includes/header.php");
include("../classes/Produkt.php");

$produkt = new Produkt();
$produktet = $produkt->meShtrenjte();

?>

<div class="container" style="min-height: 90vh;">
    <div class="row justify-content-center">
        <div class="col-md-10 my-5">
            <p class="display-2 text-center">Te renditura nga me e shtrenjta te me e lira</p>

            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Emri</th>
                        <th>Pershkrimi</th>
                        <th>Cmimi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($produktet as $p){ ?>
                        <tr>
                            <td><?php echo $p['emri'] ?></td>
                            <td><?php echo $p['pershkrimi'] ?></td>
                            <td><?php echo $p['cmimi'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <a href="../pages/produkte-table.php" class="btn btn-dark w-100">Kthehu</a>
        </div>
    </div>
</div>

<?php

include("../includes/footer.php");

?>