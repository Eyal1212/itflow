<?php

// Default Column Sortby Filter
$sort = "entity_name";
$order = "ASC";

require_once "includes/inc_all_admin.php";

$sql = mysqli_query($mysqli, "SELECT SQL_CALC_FOUND_ROWS * FROM entities
    LEFT JOIN clients ON client_id = entity_client_id
    WHERE (entity_name LIKE '%$q%' OR entity_description LIKE '%$q%' OR client_name LIKE '%$q%')
    ORDER BY $sort $order LIMIT $record_from, $record_to"
);

$num_rows = mysqli_fetch_row(mysqli_query($mysqli, "SELECT FOUND_ROWS()"));

?>

<div class="card card-dark">
    <div class="card-header py-2">
        <h3 class="card-title mt-2"><i class="fa fa-fw fa-th-list mr-2"></i>Entities</h3>
    </div>
    <div class="card-body">
        <form autocomplete="off">
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="search" class="form-control" name="q" value="<?php if (isset($q)) { echo stripslashes(nullable_htmlentities($q)); } ?>" placeholder="Search Entities">
                        <div class="input-group-append">
                            <button class="btn btn-dark"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <hr>
        <div class="table-responsive">
            <table class="table border">
                <thead class="thead-light <?php if (!$num_rows[0]) { echo "d-none"; } ?>">
                <tr>
                    <th>
                        <a class="text-secondary" href="?<?php echo $url_query_strings_sort; ?>&sort=entity_name&order=<?php echo $disp; ?>">
                            Name <?php if ($sort == 'entity_name') { echo $order_icon; } ?>
                        </a>
                    </th>
                    <th>Description</th>
                    <th>
                        <a class="text-secondary" href="?<?php echo $url_query_strings_sort; ?>&sort=client_name&order=<?php echo $disp; ?>">
                            Client <?php if ($sort == 'client_name') { echo $order_icon; } ?>
                        </a>
                    </th>
                    <th class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php

                while ($row = mysqli_fetch_assoc($sql)) {
                    $entity_id = intval($row['entity_id']);
                    $entity_name = nullable_htmlentities($row['entity_name']);
                    $entity_description = nullable_htmlentities($row['entity_description']);
                    $client_id_row = intval($row['client_id']);
                    $client_name = nullable_htmlentities($row['client_name']);

                    ?>
                    <tr>
                        <td>
                            <a class="text-dark ajax-modal" href="#" data-modal-url="modals/entity/entity_edit.php?id=<?= $entity_id ?>">
                                <strong><?php echo $entity_name; ?></strong>
                            </a>
                        </td>
                        <td><?php echo $entity_description; ?></td>
                        <td><a href="/agent/client_overview.php?client_id=<?php echo $client_id_row; ?>"><?php echo $client_name; ?></a></td>
                        <td class="text-center">
                            <div class="dropdown dropleft text-center">
                                <button class="btn btn-secondary btn-sm" type="button" data-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item ajax-modal" href="#" data-modal-url="modals/entity/entity_edit.php?id=<?= $entity_id ?>">
                                        <i class="fas fa-fw fa-edit mr-2"></i>Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger confirm-link" href="post.php?delete_entity=<?= $entity_id ?>&csrf_token=<?= $_SESSION['csrf_token'] ?>">
                                        <i class="fas fa-fw fa-trash mr-2"></i>Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
        <?php require_once "../includes/filter_footer.php"; ?>
    </div>
</div>

<?php
require_once "../includes/footer.php";
