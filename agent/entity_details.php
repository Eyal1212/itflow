<?php

// Check if entity_id is provided
if (isset($_GET['entity_id'])) {
    $entity_id = intval($_GET['entity_id']);
} else {
    header("Location: entities.php");
    exit;
}

// Fetch Entity Details
$sql_entity = mysqli_query($mysqli, "SELECT * FROM entities LEFT JOIN clients ON entity_client_id = client_id WHERE entity_id = $entity_id LIMIT 1");
$row_entity = mysqli_fetch_assoc($sql_entity);

if (!$row_entity) {
    echo "<center><h1 class='text-secondary mt-5'>Entity not found</h1><a class='btn btn-lg btn-secondary mt-3' href='javascript:history.back()'><i class='fa fa-fw fa-arrow-left'></i> Go Back</a></center>";
    exit;
}

$entity_name = nullable_htmlentities($row_entity['entity_name']);
$entity_description = nullable_htmlentities($row_entity['entity_description']);
$client_id = intval($row_entity['entity_client_id']);
$client_name = nullable_htmlentities($row_entity['client_name']);

// If client_id is in URI then show client Side Bar and client header
if (isset($_GET['client_id'])) {
    require_once "includes/inc_all_client.php";
} else {
    require_once "includes/inc_client_overview_all.php";
    // If we didn't load inc_all_client.php, we still need to enforce access if we have a client_id
    if ($client_id > 0) {
        enforceClientAccess();
    }
}

// Update Tab Title
$tab_title = $entity_name;

// Fetch Related Assets
$sql_assets = mysqli_query(
    $mysqli,
    "SELECT * FROM assets
    WHERE asset_entity_id = $entity_id
    AND asset_archived_at IS NULL
    ORDER BY asset_name ASC"
);

// Fetch Related Credentials
$sql_credentials = mysqli_query(
    $mysqli,
    "SELECT * FROM credentials
    WHERE credential_entity_id = $entity_id
    AND credential_archived_at IS NULL
    ORDER BY credential_name ASC"
);

// Fetch Recent Activity (Logs)
$sql_logs = mysqli_query(
    $mysqli,
    "SELECT * FROM logs
    LEFT JOIN users ON log_user_id = user_id
    WHERE log_entity_id = $entity_id
    ORDER BY log_created_at DESC
    LIMIT 10"
);

?>

<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="clients.php">Clients</a></li>
            <li class="breadcrumb-item"><a href="client_overview.php?client_id=<?= $client_id; ?>"><?= $client_name; ?></a></li>
            <li class="breadcrumb-item"><a href="entities.php?client_id=<?= $client_id; ?>">Entities</a></li>
            <li class="breadcrumb-item active"><?= $entity_name; ?></li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <!-- Entity Information -->
        <div class="card card-dark mb-3">
            <div class="card-header p-2">
                <h5 class="card-title"><i class="fa fa-fw fa-info-circle mr-2"></i>Entity Information</h5>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary btn-sm ajax-modal" data-modal-url="modals/entity/entity_edit.php?id=<?= $entity_id ?>">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="text-bold"><?php echo $entity_name; ?></div>
                <div class="text-secondary"><?php echo $entity_description; ?></div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card card-dark mb-3">
            <div class="card-header p-2">
                <h5 class="card-title"><i class="fa fa-fw fa-history mr-2"></i>Recent Activity</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm mb-0">
                        <tbody>
                            <?php
                            if (mysqli_num_rows($sql_logs) > 0) {
                                while ($row = mysqli_fetch_assoc($sql_logs)) {
                                    $log_action = nullable_htmlentities($row['log_action']);
                                    $log_description = nullable_htmlentities($row['log_description']);
                                    $log_created_at = nullable_htmlentities($row['log_created_at']);
                                    $user_name = nullable_htmlentities($row['user_name']);
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="text-bold"><?php echo $log_action; ?></div>
                                            <small class="text-secondary"><?php echo $log_description; ?></small>
                                            <div class="text-xs text-muted"><?php echo $log_created_at; ?> - <?php echo $user_name; ?></div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td class='text-center text-muted p-3'>No recent activity</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Related Assets -->
        <div class="card card-dark mb-3">
            <div class="card-header p-2">
                <h5 class="card-title"><i class="fa fa-fw fa-tag mr-2"></i>Related Assets</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Make/Model</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($sql_assets) > 0) {
                                while ($row = mysqli_fetch_assoc($sql_assets)) {
                                    $asset_id = intval($row['asset_id']);
                                    $asset_name = nullable_htmlentities($row['asset_name']);
                                    $asset_type = nullable_htmlentities($row['asset_type']);
                                    $asset_make = nullable_htmlentities($row['asset_make']);
                                    $asset_model = nullable_htmlentities($row['asset_model']);
                                    $asset_icon = getAssetIcon($asset_type);
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="asset_details.php?asset_id=<?= $asset_id ?>&client_id=<?= $client_id ?>">
                                                <i class="fas fa-fw fa-<?= $asset_icon ?> text-secondary mr-2"></i><?php echo $asset_name; ?>
                                            </a>
                                        </td>
                                        <td><?php echo $asset_type; ?></td>
                                        <td><?php echo "$asset_make $asset_model"; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-muted p-3'>No related assets</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Related Credentials -->
        <div class="card card-dark mb-3">
            <div class="card-header p-2">
                <h5 class="card-title"><i class="fa fa-fw fa-key mr-2"></i>Related Credentials</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Password</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($sql_credentials) > 0) {
                                while ($row = mysqli_fetch_assoc($sql_credentials)) {
                                    $credential_id = intval($row['credential_id']);
                                    $credential_name = nullable_htmlentities($row['credential_name']);
                                    $credential_username = nullable_htmlentities(decryptCredentialEntry($row['credential_username']));
                                    $credential_password = nullable_htmlentities(decryptCredentialEntry($row['credential_password']));
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="#" class="ajax-modal" data-modal-url="modals/credential/credential_edit.php?id=<?= $credential_id ?>">
                                                <i class="fas fa-fw fa-key text-secondary mr-2"></i><?php echo $credential_name; ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php echo $credential_username; ?>
                                            <button class="btn btn-sm clipboardjs" type="button" data-clipboard-text="<?php echo $credential_username; ?>"><i class="far fa-copy text-secondary"></i></button>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm" type="button" data-toggle="popover" data-trigger="focus" data-placement="top" data-content="<?php echo $credential_password; ?>"><i class="fas fa-ellipsis-h text-secondary"></i><i class="fas fa-ellipsis-h text-secondary"></i></button>
                                            <button class="btn btn-sm clipboardjs" type="button" data-clipboard-text="<?php echo $credential_password; ?>"><i class="far fa-copy text-secondary"></i></button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-muted p-3'>No related credentials</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php

require_once "../includes/footer.php";
