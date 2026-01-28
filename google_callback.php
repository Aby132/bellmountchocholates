<?php
session_start();
require_once 'google_config.php';
require_once 'db_connection.php';

if (isset($_GET['code'])) {
    $token_url = 'https://oauth2.googleapis.com/token';
    $params = [
        'code' => $_GET['code'],
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'grant_type' => 'authorization_code'
    ];

    // 1. Get Access Token
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $token_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $token_data = json_decode($response, true);

    if (isset($token_data['access_token'])) {
        $access_token = $token_data['access_token'];

        // 2. Get User Profile
        $user_info_url = 'https://www.googleapis.com/oauth2/v1/userinfo?access_token=' . $access_token;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $user_info_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $user_response = curl_exec($ch);
        curl_close($ch);

        $google_user = json_decode($user_response, true);
        
        if (isset($google_user['email'])) {
            $email = $google_user['email'];
            $name = $google_user['name'];
            $picture = isset($google_user['picture']) ? $google_user['picture'] : ''; 

            // 3. User Logic (Merge or Create)
            $stmt = $conn->prepare("SELECT id, full_name, role, is_active FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                // User Exists -> Log in
                $stmt->bind_result($id, $db_name, $role, $is_active);
                $stmt->fetch();
                
                if ($is_active == 0) {
                     $_SESSION['login_error'] = "Account Deactivated. Contact Support.";
                     header('Location: signin.php');
                     exit;
                }

                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $db_name;
                $_SESSION['role'] = $role;
            } else {
                // New User -> Create
                $role = 'user';
                $password_hash = password_hash(bin2hex(random_bytes(10)), PASSWORD_BCRYPT); // Random secure pass
                
                $insert = $conn->prepare("INSERT INTO users (full_name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, 1)");
                $insert->bind_param("ssss", $name, $email, $password_hash, $role);
                
                if ($insert->execute()) {
                    $_SESSION['user_id'] = $insert->insert_id;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['role'] = $role;
                } else {
                    die("Database Error");
                }
            }
            
            // Redirect
            if ($_SESSION['role'] === 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit;

        } else {
             die("Could not retrieve email from Google.");
        }
    } else {
        // Debugging Token Failure
        echo "<h3>Failed to get access token</h3>";
        echo "<pre>";
        print_r($token_data);
        echo "</pre>";
        echo "<br><b>Debug Info:</b>";
        echo "<br>Client ID: " . GOOGLE_CLIENT_ID; // Safe to show partial if needed, but for now just showing it exists
        echo "<br>Redirect URI: " . GOOGLE_REDIRECT_URI; 
        exit;
    }
} else {
    header('Location: signin.php');
    exit;
}
?>
