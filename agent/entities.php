<?php

// Default Column Sortby Filter
$sort = "entity_name";
$order = "ASC";

// If client_id is in URI then show client Side Bar and client header
if (isset($_GET['client_id'])) {
    require_once "includes/inc_all_client.php";
    $client_query = "AND entity_client_id = $client_id";
    $client_url = "client_id=$client_id&";
} else {
    require_once "includes/inc_client_overview_all.php";
    $client_query = '';
    $client_url = '';
}

if (!$client_url) {
    // Client Filter
    if (isset($_GET['client']) & !empty($_GET['client'])) {
        $client_query = 'AND (entity_client_id = ' . intval($_GET['client']) . ')';
        $client = intval($_GET['client']);
    } else {
        // Default - any
        $client_query = '';
        $client = '';
    }
}

$sql = mysqli_query($mysqli, "SELECT SQL_CALC_FOUND_ROWS * FROM entities
    LEFT JOIN clients ON client_id = entity_client_id
    WHERE (entity_name LIKE '%$q%' OR entity_description LIKE '%$q%' OR client_name LIKE '%$q%')
    $access_permission_query
    $client_query
    ORDER BY $sort $order LIMIT $record_from, $record_to"
);

$num_rows = mysqli_fetch_row(mysqli_query($mysqli, "SELECT FOUND_ROWS()"));

?>

<div class="card card-dark">
    <div class="card-header py-2">
        <h3 class="card-title mt-2"><i class="fa fa-fw fa-th-list mr-2"></i>Entities</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-primary ajax-modal" data-modal-url="modals/entity/entity_add.php?client_id=<?= $client_id ?>">
                <i class="fas fa-plus mr-2"></i>New Entity
            </button>
        </div>
    </div>
    <div class="card-body">
        <form autocomplete="off">
            <?php if ($client_url) { ?>
            <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">
            <?php } ?>
            <div class="row">

                <div class="col-md-4">
                    <div class="input-group">
                        <input type="search" class="form-control" name="q" value="<?php if (isset($q)) { echo stripslashes(nullable_htmlentities($q)); } ?>" placeholder="Search Entities">
                        <div class="input-group-append">
                            <button class="btn btn-dark"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>

                <?php if (!$client_url) { ?>
                <div class="col-md-3">
                    <select class="form-control select2" name="client" onchange="this.form.submit()">
                        <option value="" <?php if ($client == "") { echo "selected"; } ?>>- All Clients -</option>
                        <?php
                        $sql_clients_filter = mysqli_query($mysqli, "
                            SELECT DISTINCT client_id, client_name
                            FROM clients
                            JOIN entities ON entity_client_id = client_id
                            WHERE 1
                            $access_permission_query
                            ORDER BY client_name ASC
                        ");
                        while ($row = mysqli_fetch_assoc($sql_clients_filter)) {
                            $client_id_select = intval($row['client_id']);
                            $client_name = nullable_htmlentities($row['client_name']);
                        ?>
                            <option <?php if ($client == $client_id_select) { echo "selected"; } ?> value="<?php echo $client_id_select; ?>"><?php echo $client_name; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <?php } ?>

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
                    <?php if (!$client_url) { ?>
                    <th>
                        <a class="text-secondary" href="?<?php echo $url_query_strings_sort; ?>&sort=client_name&order=<?php echo $disp; ?>">
                            Client <?php if ($sort == 'client_name') { echo $order_icon; } ?>
                        </a>
                    </th>
                    <?php } ?>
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
                            <a class="text-dark" href="#" class="ajax-modal" data-modal-url="modals/entity/entity_edit.php?id=<?= $entity_id ?>">
                                <strong><?php echo $entity_name; ?></strong>
                            </a>
                        </td>
                        <td><?php echo $entity_description; ?></td>
                        <?php if (!$client_url) { ?>
                        <td><a href="entities.php?client_id=<?php echo $client_id_row; ?>"><?php echo $client_name; ?></a></td>
                        <?php } ?>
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
