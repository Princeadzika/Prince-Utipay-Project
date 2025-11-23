<?php
/**
 * Database Setup Script
 * Run this file once to initialize the database
 */

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Admin.php';

$setupLog = [];

try {
    $db = Database::getInstance();
    $setupLog[] = "✓ Database connection established";
    
    // Read and execute schema
    $schemaFile = __DIR__ . '/../src/config/schema.sql';
    
    if (file_exists($schemaFile)) {
        $schema = file_get_contents($schemaFile);
        
        // Split into individual statements
        $statements = array_filter(
            array_map('trim', explode(';', $schema)),
            function($stmt) { return !empty($stmt); }
        );
        
        foreach ($statements as $statement) {
            if (empty(trim($statement))) continue;
            
            try {
                $db->execute($statement);
            } catch (Exception $e) {
                // Skip if table already exists
                if (strpos($e->getMessage(), 'already exists') === false) {
                    throw $e;
                }
            }
        }
        
        $setupLog[] = "✓ Database tables created successfully";
    } else {
        $setupLog[] = "⚠ Schema file not found, skipping table creation";
    }
    
    // Create admins table
    $adminModel = new Admin();
    $setupLog[] = "✓ Admins table initialized";
    
    // Check if default admin exists
    $defaultAdmin = $adminModel->findByUsername('admin');
    
    if (!$defaultAdmin) {
        // Create default admin account
        $adminId = $adminModel->create(
            'admin',
            'admin@utipay.local',
            'admin123',
            'System Administrator',
            'super_admin'
        );
        
        if ($adminId) {
            $setupLog[] = "✓ Default admin account created";
            $setupLog[] = "  Username: admin";
            $setupLog[] = "  Password: admin123";
            $setupLog[] = "  ⚠ IMPORTANT: Change this password immediately!";
        } else {
            $setupLog[] = "✗ Failed to create default admin account";
        }
    } else {
        $setupLog[] = "ℹ Default admin account already exists";
    }
    
    // Verify tables exist
    $tables = [
        'users',
        'linked_sources',
        'transactions',
        'utility_payments',
        'transfers',
        'payment_methods',
        'transaction_logs',
        'user_sessions',
        'api_keys',
        'admins'
    ];
    
    $existingTables = [];
    foreach ($tables as $table) {
        try {
            $result = $db->fetchOne("SELECT 1 FROM {$table} LIMIT 1");
            $existingTables[] = $table;
        } catch (Exception $e) {
            // Table doesn't exist
        }
    }
    
    $setupLog[] = "\n✓ Database setup completed successfully!";
    $setupLog[] = "\nExisting tables: " . implode(', ', $existingTables);
    $setupLog[] = "\nYou can now:";
    $setupLog[] = "1. Login to admin panel: /admin/login.php";
    $setupLog[] = "2. Register new users: /views/register.php";
    $setupLog[] = "3. Test payments: /views/Payments/";
    $setupLog[] = "4. Test transfers: /views/Transfers/";
    
} catch (Exception $e) {
    $setupLog[] = "\n✗ Setup failed: " . $e->getMessage();
    $setupLog[] = "\nPlease check your database configuration in src/config/database.php";
}

// Output setup log
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UtiPay Database Setup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            background: #1a1a1a;
            color: #00ff00;
            padding: 40px;
            line-height: 1.6;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #0d0d0d;
            border: 2px solid #00ff00;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0, 255, 0, 0.2);
        }
        h1 {
            color: #00ff00;
            margin-bottom: 20px;
            font-size: 24px;
            text-align: center;
        }
        .log {
            background: #000;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
            font-size: 14px;
            white-space: pre-wrap;
        }
        .success { color: #00ff00; }
        .warning { color: #ffaa00; }
        .error { color: #ff0000; }
        .info { color: #00aaff; }
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .btn {
            padding: 12px 24px;
            background: #00ff00;
            color: #000;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #00dd00;
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>⚡ UTIPAY DATABASE SETUP ⚡</h1>
        <div class="log">
<?php 
foreach ($setupLog as $line) {
    $class = 'info';
    if (strpos($line, '✓') === 0) $class = 'success';
    if (strpos($line, '✗') === 0) $class = 'error';
    if (strpos($line, '⚠') === 0) $class = 'warning';
    if (strpos($line, 'ℹ') === 0) $class = 'info';
    
    echo "<span class='{$class}'>" . htmlspecialchars($line) . "</span>\n";
}
?>
        </div>
        
        <div class="actions">
            <a href="../admin/login.php" class="btn">Admin Login</a>
            <a href="../admin/register.php" class="btn">Register Admin</a>
            <a href="../views/home.php" class="btn">Go to Homepage</a>
        </div>
    </div>
</body>
</html>
