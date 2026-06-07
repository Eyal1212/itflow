<?php
// Migration for version 2.4.4

// Create entities table
        mysqli_query($mysqli, "CREATE TABLE `entities` (
          `entity_id` int(11) NOT NULL AUTO_INCREMENT,
          `entity_name` varchar(200) NOT NULL,
          `entity_description` text DEFAULT NULL,
          `entity_created_at` datetime NOT NULL DEFAULT current_timestamp(),
          `entity_updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
          `entity_client_id` int(11) NOT NULL DEFAULT 0,
          PRIMARY KEY (`entity_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

        // Add asset_entity_id to assets
        mysqli_query($mysqli, "ALTER TABLE `assets` ADD `asset_entity_id` int(11) NOT NULL DEFAULT 0 AFTER `asset_client_id` ");

        // Add credential_entity_id to credentials
        mysqli_query($mysqli, "ALTER TABLE `credentials` ADD `credential_entity_id` int(11) NOT NULL DEFAULT 0 AFTER `credential_client_id` ");

        mysqli_query($mysqli, "UPDATE `settings` SET `config_current_database_version` = '2.4.5'");
?>