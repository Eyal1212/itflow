<?php

/*
 * ITFlow - GET/POST request handler for client entities (grouping of assets/credentials)
 */

defined('FROM_POST_HANDLER') || die("Direct file access is not allowed");

if (isset($_POST['add_entity'])) {

    validateCSRFToken($_POST['csrf_token']);

    enforceUserPermission('module_support', 2);

    require_once 'entity_model.php';

    enforceClientAccess($client_id);

    if (empty($name)) {
        flash_alert("Entity name is required", 'error');
        redirect();
    }

    mysqli_query($mysqli, "INSERT INTO entities SET entity_name = '$name', entity_description = '$description', entity_client_id = $client_id");

    $entity_id = mysqli_insert_id($mysqli);

    logAction("Entity", "Create", "$session_name created entity $name", $client_id, $entity_id);

    flash_alert("Entity <strong>$name</strong> created.");

    redirect();

}

if (isset($_POST['edit_entity'])) {

    validateCSRFToken($_POST['csrf_token']);

    enforceUserPermission('module_support', 2);

    require_once 'entity_model.php';

    // Fetch current client_id for access check
    $sql = mysqli_query($mysqli, "SELECT entity_client_id FROM entities WHERE entity_id = $entity_id");
    $row = mysqli_fetch_assoc($sql);
    if (!$row) {
        flash_alert("Entity not found", 'error');
        redirect();
    }
    $client_id = intval($row['entity_client_id']);

    enforceClientAccess($client_id);

    if (empty($name)) {
        flash_alert("Entity name is required", 'error');
        redirect();
    }

    mysqli_query($mysqli, "UPDATE entities SET entity_name = '$name', entity_description = '$description' WHERE entity_id = $entity_id");

    logAction("Entity", "Edit", "$session_name edited entity $name", $client_id, $entity_id);

    flash_alert("Entity <strong>$name</strong> updated.");

    redirect();

}

if (isset($_GET['delete_entity'])) {

    validateCSRFToken($_GET['csrf_token']);

    enforceUserPermission('module_support', 3);

    $entity_id = intval($_GET['delete_entity']);

    // Fetch details for logging and access check
    $sql = mysqli_query($mysqli, "SELECT entity_name, entity_client_id FROM entities WHERE entity_id = $entity_id");
    $row = mysqli_fetch_assoc($sql);
    if (!$row) {
        flash_alert("Entity not found", 'error');
        redirect();
    }

    $entity_name = sanitizeInput($row['entity_name']);
    $client_id = intval($row['entity_client_id']);

    enforceClientAccess($client_id);

    mysqli_query($mysqli, "DELETE FROM entities WHERE entity_id = $entity_id");

    logAction("Entity", "Delete", "$session_name deleted entity $entity_name", $client_id);

    flash_alert("Entity <strong>$entity_name</strong> deleted.", 'error');

    redirect();

}
