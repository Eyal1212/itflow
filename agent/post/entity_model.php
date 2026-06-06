<?php
defined('FROM_POST_HANDLER') || die("Direct file access is not allowed");

$name = sanitizeInput($_POST['name']);
$description = sanitizeInput($_POST['description']);
$client_id = intval($_POST['client_id'] ?? 0);
$entity_id = intval($_POST['entity_id'] ?? 0);
