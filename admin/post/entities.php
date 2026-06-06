<?php

/*
 * ITFlow - GET/POST request handler for entities
 */

defined('FROM_POST_HANDLER') || die("Direct file access is not allowed");

if (isset($_POST['edit_entity'])) {

    validateCSRFToken($_POST['csrf_token']);

    $entity_id = intval($_POST['entity_id']);
    $name = sanitizeInput($_POST['name']);
    $description = sanitizeInput($_POST['description']);

    if (empty($name)) {
        flash_alert("Entity name is required", 'error');
        redirect();
    }

    mysqli_query($mysqli, "UPDATE entities SET entity_name = '$name', entity_description = '$description' WHERE entity_id = $entity_id");

    logAction("Entity", "Edit", "$session_name edited entity $name", 0, $entity_id);

    flash_alert("Entity <strong>$name</strong> updated.");

    redirect();

}

if (isset($_GET['delete_entity'])) {

    validateCSRFToken($_GET['csrf_token']);

    $entity_id = intval($_GET['delete_entity']);

    // Fetch details for logging
    $sql = mysqli_query($mysqli, "SELECT entity_name FROM entities WHERE entity_id = $entity_id");
    $row = mysqli_fetch_assoc($sql);
    if (!$row) {
        flash_alert("Entity not found", 'error');
        redirect();
    }

    $entity_name = sanitizeInput($row['entity_name']);

    mysqli_query($mysqli, "DELETE FROM entities WHERE entity_id = $entity_id");

    logAction("Entity", "Delete", "$session_name deleted entity $entity_name");

    flash_alert("Entity <strong>$entity_name</strong> deleted.", 'error');

    redirect();

}
