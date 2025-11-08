<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Live Data Selling</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            color: #ffffff;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.5);
            color: #4caf50;
        }

        .error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.5);
            color: #f44336;
        }

        .step {
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 3px solid #667eea;
        }

        .step-title {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .step-desc {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.6);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🚀 Installation Wizard</h1>
            <p class="subtitle">Setup your Live Data Selling application</p>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $dbHost = $_POST['db_host'] ?? 'localhost';
                $dbUser = $_POST['db_user'] ?? 'root';
                $dbPass = $_POST['db_pass'] ?? '';
                $dbName = $_POST['db_name'] ?? 'live_data_selling';

                try {
                    // Test connection
                    $conn = new mysqli($dbHost, $dbUser, $dbPass);
                    
                    if ($conn->connect_error) {
                        throw new Exception("Connection failed: " . $conn->connect_error);
                    }

                    echo '<div class="message success">✓ Database connection successful!</div>';

                    // Create database
                    $sql = "CREATE DATABASE IF NOT EXISTS $dbName";
                    if ($conn->query($sql)) {
                        echo '<div class="message success">✓ Database created successfully!</div>';
                    }

                    $conn->select_db($dbName);

                    // Read and execute SQL file
                    $sqlFile = file_get_contents('database.sql');
                    $queries = explode(';', $sqlFile);

                    foreach ($queries as $query) {
                        $query = trim($query);
                        if (!empty($query)) {
                            $conn->query($query);
                        }
                    }

                    echo '<div class="message success">✓ Database tables created successfully!</div>';

                    // Update config.php
                    $configContent = "<?php
// Database Configuration
define('DB_HOST', '$dbHost');
define('DB_USER', '$dbUser');
define('DB_PASS', '$dbPass');
define('DB_NAME', '$dbName');

// Application Configuration
define('SITE_NAME', 'Live Data Selling');
define('SITE_URL', 'http://localhost');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Database Connection
function getDBConnection() {
    try {
        \$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if (\$conn->connect_error) {
            throw new Exception(\"Connection failed: \" . \$conn->connect_error);
        }
        
        \$conn->set_charset(\"utf8mb4\");
        return \$conn;
    } catch (Exception \$e) {
        die(json_encode(['success' => false, 'message' => \$e->getMessage()]));
    }
}

// Start Session
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset(\$_SESSION['user_id']);
}

// Get current user ID
function getCurrentUserId() {
    return \$_SESSION['user_id'] ?? null;
}

// Response Helper
function jsonResponse(\$data) {
    header('Content-Type: application/json');
    echo json_encode(\$data);
    exit;
}
?>";

                    file_put_contents('config.php', $configContent);
                    echo '<div class="message success">✓ Configuration file updated!</div>';

                    $conn->close();

                    echo '<div class="message success" style="margin-top: 30px;">
                        <strong>🎉 Installation Complete!</strong><br><br>
                        <strong>Default Login:</strong><br>
                        Username: demo<br>
                        Email: demo@example.com<br>
                        Password: password<br><br>
                        <a href="index.php" style="color: #667eea; text-decoration: none; font-weight: 600;">→ Go to Application</a>
                    </div>';

                } catch (Exception $e) {
                    echo '<div class="message error">✗ Error: ' . $e->getMessage() . '</div>';
                }
            } else {
            ?>

            <form method="POST">
                <div class="form-group">
                    <label>Database Host</label>
                    <input type="text" name="db_host" value="localhost" required>
                </div>

                <div class="form-group">
                    <label>Database Username</label>
                    <input type="text" name="db_user" value="root" required>
                </div>

                <div class="form-group">
                    <label>Database Password</label>
                    <input type="password" name="db_pass">
                </div>

                <div class="form-group">
                    <label>Database Name</label>
                    <input type="text" name="db_name" value="live_data_selling" required>
                </div>

                <button type="submit" class="btn">Install Now</button>
            </form>

            <?php } ?>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 20px; font-size: 20px;">Installation Steps</h2>
            
            <div class="step">
                <div class="step-title">1. Database Configuration</div>
                <div class="step-desc">Enter your MySQL database credentials above</div>
            </div>

            <div class="step">
                <div class="step-title">2. Automatic Setup</div>
                <div class="step-desc">The installer will create database and tables automatically</div>
            </div>

            <div class="step">
                <div class="step-title">3. Start Using</div>
                <div class="step-desc">Login with demo credentials and start selling data</div>
            </div>
        </div>
    </div>
</body>
</html>
