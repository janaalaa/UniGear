<?php
session_start();
require_once "../config/database.php";

$message = "";
$messageType = "";

if (isset($_GET["registered"]) && $_GET["registered"] === "success") {
    $message = "Your account has been created successfully. You can log in now.";
    $messageType = "success";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";
        $messageType = "error";

    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = :email"
        );

        $stmt->execute([":email" => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];

            header("Location: ../dashboard/index.php");
            exit;

        } else {

            $message = "Invalid email or password. Please try again.";
            $messageType = "error";

        }
    }
}

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | UniGear</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root {
            --navy: #172B4D;
            --blue: #4169E1;
            --coral: #F07861;
            --ink: #1D2939;
            --muted: #667085;
            --line: #E7EAF0;
            --surface: #F7F8FA;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT BRAND PANEL */

        .brand-panel {
            background: var(--navy);
            color: var(--white);
            padding: 42px 55px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -180px;
            top: 110px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -115px;
            top: 175px;
        }

        .brand-logo {
            font-family: 'Manrope', sans-serif;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
        }

        .brand-logo span {
            color: #F49A83;
        }

        .brand-content {
            max-width: 480px;
            position: relative;
            z-index: 1;
            margin: 50px 0;
        }

        .brand-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #C3CCDC;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .brand-label::before {
            content: "";
            width: 22px;
            height: 2px;
            background: var(--coral);
        }

        .brand-content h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(34px, 4vw, 47px);
            line-height: 1.2;
            letter-spacing: -1.7px;
            margin-bottom: 18px;
        }

        .brand-content h1 span {
            color: #F49A83;
        }

        .brand-content p {
            color: #C3CCDC;
            font-size: 14px;
            line-height: 1.9;
            max-width: 400px;
        }

        .brand-image {
            margin-top: 32px;
            height: 190px;
            border-radius: 9px;
            overflow: hidden;
            position: relative;
        }

        .brand-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            opacity: .8;
        }

        .brand-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(23,43,77,.25), transparent);
        }

        .brand-footer {
            color: #AEBBD0;
            font-size: 11px;
            position: relative;
            z-index: 1;
        }

        /* RIGHT FORM PANEL */

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 45px 35px;
            background: var(--white);
        }

        .form-wrapper {
            width: 100%;
            max-width: 405px;
        }

        .mobile-logo {
            display: none;
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 45px;
        }

        .mobile-logo span {
            color: var(--blue);
        }

        .form-heading {
            margin-bottom: 31px;
        }

        .form-heading .eyebrow {
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-bottom: 11px;
            display: block;
        }

        .form-heading h2 {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        /* ALERT */

        .alert {
            padding: 12px 14px;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 21px;
        }

        .alert.error {
            background: #FDECE9;
            color: #A83F30;
            border: 1px solid #F7D0C9;
        }

        .alert.success {
            background: #EAF6EF;
            color: #26734D;
            border: 1px solid #CDE9D7;
        }

        /* FORM */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 49px;
            padding: 0 14px;
            border: 1px solid var(--line);
            border-radius: 6px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: var(--ink);
            background: var(--white);
            transition: .2s;
        }

        .form-control::placeholder {
            color: #A0A8B5;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(65,105,225,.08);
        }

        .password-input {
            padding-right: 70px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 6px;
            background: var(--blue);
            color: var(--white);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 7px;
            transition: .2s;
        }

        .submit-button:hover {
            background: #3156C7;
            transform: translateY(-1px);
        }

        .form-divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0;
            color: #98A2B3;
            font-size: 11px;
        }

        .form-divider::before,
        .form-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--line);
        }

        .register-link {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .register-link a {
            color: var(--blue);
            font-weight: 800;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 28px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .back-home:hover {
            color: var(--blue);
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .page {
                grid-template-columns: .8fr 1fr;
            }

            .brand-panel {
                padding: 35px 30px;
            }

            .brand-content h1 {
                font-size: 35px;
            }

            .form-panel {
                padding: 35px 25px;
            }
        }

        @media (max-width: 650px) {
            .page {
                display: block;
            }

            .brand-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                padding: 35px 24px;
            }

            .form-wrapper {
                max-width: 430px;
            }

            .mobile-logo {
                display: block;
            }

            .form-heading h2 {
                font-size: 27px;
            }
        }

    </style>

</head>

<body>

<div class="page">

    <!-- BRAND PANEL -->

    <section class="brand-panel">

        <a href="../index.php" class="brand-logo">
            Uni<span>Gear</span>.
        </a>

        <div class="brand-content">

            <span class="brand-label">
                Student equipment community
            </span>

            <h1>
                Build more.<br>
                <span>Spend less.</span>
            </h1>

            <p>
                Great projects start with the right tools.
                Connect with students, access shared equipment,
                and bring your ideas to life.
            </p>

            <div class="brand-image">
                <img
                    src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1000&q=85"
                    alt="Student working on a technology project"
                >
            </div>

        </div>

        <div class="brand-footer">
            © <?php echo date("Y"); ?> UniGear. Built for students.
        </div>

    </section>


    <!-- LOGIN FORM -->

    <main class="form-panel">

        <div class="form-wrapper">

            <a href="../index.php" class="mobile-logo">
                Uni<span>Gear</span>.
            </a>

            <div class="form-heading">

                <span class="eyebrow">Welcome back</span>

                <h2>Sign in to your account</h2>

                <p>
                    Enter your details to continue to UniGear.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="alert <?php echo e($messageType); ?>">
                    <?php echo e($message); ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="login.php">

                <div class="form-group">

                    <label for="email">Email address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="you@example.com"
                        value="<?php echo e($_POST["email"] ?? ""); ?>"
                        autocomplete="email"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control password-input"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                        >
                            Show
                        </button>

                    </div>

                </div>


                <button type="submit" class="submit-button">
                    Sign in to UniGear
                </button>

            </form>


            <div class="form-divider">
                New to UniGear?
            </div>


            <p class="register-link">
                Don't have an account?
                <a href="register.php">Create an account</a>
            </p>


            <a href="../index.php" class="back-home">
                ← Back to homepage
            </a>

        </div>

    </main>

</div>


<script>

    const passwordInput = document.getElementById("password");
    const toggleButton = document.getElementById("togglePassword");

    toggleButton.addEventListener("click", function () {

        if (passwordInput.type === "password") {

            passwordInput.type = "text";
            toggleButton.textContent = "Hide";

        } else {

            passwordInput.type = "password";
            toggleButton.textContent = "Show";

        }

    });

</script>

</body>
</html>