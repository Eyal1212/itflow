<?php
/*
 * ITFlow
 * This file applies database migrations by running files in admin/migrations/
 */

// Check if our database versions are defined
if (!defined("LATEST_DATABASE_VERSION") || !isset($mysqli)) {
    echo "Cannot access this file directly.";
    exit();
}

// Get the current version from the database
$result = mysqli_query($mysqli, "SELECT config_current_database_version FROM settings LIMIT 1");
$row = mysqli_fetch_assoc($result);
$current_db_version = $row['config_current_database_version'];

// Check if we need an update
if (version_compare(LATEST_DATABASE_VERSION, $current_db_version, '>')) {

    // Get all migration files
    $migrations = glob(__DIR__ . '/migrations/v*.php');
    
    // Sort them by version
    usort($migrations, function($a, $b) {
        $versionA = preg_replace('/^.*v([\d\.]+)\.php$/', '$1', $a);
        $versionB = preg_replace('/^.*v([\d\.]+)\.php$/', '$1', $b);
        return version_compare($versionA, $versionB);
    });
    
    foreach ($migrations as $migrationFile) {
        $version = preg_replace('/^.*v([\d\.]+)\.php$/', '$1', $migrationFile);
        
        // Only run migrations greater than current version
        if (version_compare($version, $current_db_version, '>')) {
            echo "Applying migration for version $version...\n";
            include($migrationFile);
            
            // Update the current version in memory
            $current_db_version = $version;
        }
    }
}
?>
