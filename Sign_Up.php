<?php
session_start();

// Database connection
$host = "localhost";
$dbname = "student_portal";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$message = "";

// Handle Sign Up
if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Please fill in all fields.";
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $message = "Username already exists!";
        } else {
            // Insert new user with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            if ($stmt->execute([$username, $hashed_password])) {
                $message = "Sign up successful! You can now sign in.";
            } else {
                $message = "Error during sign up. Please try again.";
            }
        }
    }
}

// Handle Sign In
if (isset($_POST['signin'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            header("Location: ../choose/choose.php");
            exit;
        } else {
            $message = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
<title>Student Portal - Sign In / Sign Up</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

  * {
    box-sizing: border-box;
  }

  body, html {
    height: 100%;
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url("../photos/r66147_1296x729_16-9.jpg") no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .container {
    background: rgba(0, 0, 0, 0.15);
    border-radius: 15px;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    width: 350px;
    padding: 40px 30px;
    color: #fff;
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
    letter-spacing: 1.2px;
    font-size:30px;
    font-family: 'Dancing Script', cursive;
  }

  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
  }

  input[type="text"], input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 16px;
    background: rgba(255, 255, 255, 0.25);
    color: #fff;
    transition: background 0.3s ease;
  }

  input[type="text"]::placeholder,
  input[type="password"]::placeholder {
    color: #eee;
  }

  input[type="text"]:focus,
  input[type="password"]:focus {
    background: rgba(255, 255, 255, 0.4);
  }

  button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: #4a90e2;
    color: white;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  button:hover {
    background: #357ABD;
  }

  .toggle-link {
    margin-top: 15px;
    text-align: center;
    cursor: pointer;
    color: #cce4ff;
    font-weight: 600;
    user-select: none;
  }

  .toggle-link:hover {
    text-decoration: underline;
  }

  .message {
    text-align: center;
    margin-bottom: 15px;
    font-weight: 600;
    color: #ffdddd;
  }

  .message.success {
    color: #b6f0b6;
  }
</style>
</head>
<body>

<div class="container">
  <h2 id="form-title">Sign In</h2>

  <?php if ($message): ?>
    <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : ''; ?>">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <!-- Sign In Form -->
  <form id="signin-form" method="POST" style="display: block;">
    <label for="signin-username">Username</label>
    <input type="text" id="signin-username" name="username" placeholder="Enter username" required />

    <label for="signin-password">Password</label>
    <input type="password" id="signin-password" name="password" placeholder="Enter password" required />

    <button type="submit" name="signin">Sign In</button>
  </form>

  <!-- Sign Up Form -->
  <form id="signup-form" method="POST" style="display: none;">
    <label for="signup-username">Username</label>
    <input type="text" id="signup-username" name="username" placeholder="username" required />

    <label for="signup-password">Password</label>
    <input type="password" id="signup-password" name="password" placeholder="password" required />

    <button type="submit" name="signup">Sign Up</button>
  </form>

  <div class="toggle-link" id="toggle-link">Don't have an account? Sign Up</div>
</div>

<script>
  const toggleLink = document.getElementById('toggle-link');
  const signinForm = document.getElementById('signin-form');
  const signupForm = document.getElementById('signup-form');
  const formTitle = document.getElementById('form-title');

  toggleLink.addEventListener('click', () => {
    if (signinForm.style.display === 'block') {
      signinForm.style.display = 'none';
      signupForm.style.display = 'block';
      formTitle.textContent = 'Sign Up';
      toggleLink.textContent = 'Already have an account? Sign In';
    } else {
      signinForm.style.display = 'block';
      signupForm.style.display = 'none';
      formTitle.textContent = 'Sign In';
      toggleLink.textContent = "Don't have an account? Sign Up";
    }
  });
</script>

</body>
</html>