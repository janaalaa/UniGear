<?php
require_once "../config/database.php";

$message = "";
$messageType = "";

$full_name = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");

    if ($full_name === "" || $email === "" || $password === "") {

        $message = "Please fill in all required fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters long.";
        $messageType = "error";

    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $messageType = "error";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (full_name, email, password, phone)
                VALUES
                (:name, :email, :password, :phone)";

        $stmt = $conn->prepare($sql);

        try {

            $stmt->execute([
                ":name" => $full_name,
                ":email" => $email,
                ":password" => $hashed_password,
                ":phone" => $phone
            ]);

            header("Location: login.php?registered=success");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $message = "This email is already registered.";
            } else {
                $message = "Something went wrong. Please try again.";
            }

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

    <title>Create Account | UniGear</title>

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

        /* BRAND PANEL */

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

        /* FORM PANEL */

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 35px;
            background: var(--white);
        }

        .form-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .mobile-logo {
            display: none;
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 35px;
        }

        .mobile-logo span {
            color: var(--blue);
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .eyebrow {
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }

        .form-heading h2 {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            letter-spacing: -1px;
            margin-bottom: 7px;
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
            margin-bottom: 19px;
        }

        .alert.error {
            background: #FDECE9;
            color: #A83F30;
            border: 1px solid #F7D0C9;
        }

        /* FORM FIELDS */

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 17px;
            min-width: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 47px;
            padding: 0 13px;
            border: 1px solid var(--line);
            border-radius: 6px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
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
            padding-right: 58px;
        }

        .toggle-password {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: var(--blue);
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .password-hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 6px;
        }

        /* BUTTON */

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
            margin-top: 5px;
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
            margin: 22px 0;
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

        .login-link {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .login-link a {
            color: var(--blue);
            font-weight: 800;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 24px;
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
                padding: 30px 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full-width {
                grid-column: auto;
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
                Join the community
            </span>

            <h1>
                Your next project<br>
                <span>starts here.</span>
            </h1>

            <p>
                Become part of a community where students
                share knowledge, equipment, and opportunities
                to build something great.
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


    <!-- REGISTER FORM -->

    <main class="form-panel">

        <div class="form-wrapper">

            <a href="../index.php" class="mobile-logo">
                Uni<span>Gear</span>.
            </a>

            <div class="form-heading">

                <span class="eyebrow">Get started</span>

                <h2>Create your account</h2>

                <p>
                    Join UniGear and start sharing equipment.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="alert <?php echo e($messageType); ?>">
                    <?php echo e($message); ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="register.php">

                <div class="form-grid">

                    <div class="form-group full-width">

                        <label for="full_name">Full name</label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            class="form-control"
                            placeholder="Enter your full name"
                            value="<?php echo e($full_name); ?>"
                            autocomplete="name"
                            required
                        >

                    </div>


                    <div class="form-group full-width">

                        <label for="email">University email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="you@example.com"
                            value="<?php echo e($email); ?>"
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
                                placeholder="Create password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password"
                            >
                                Show
                            </button>

                        </div>

                        <p class="password-hint">
                            At least 8 characters.
                        </p>

                    </div>


                    <div class="form-group">

                        <label for="confirm_password">Confirm password</label>

                        <div class="input-wrapper">

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                class="form-control password-input"
                                placeholder="Repeat password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="confirm_password"
                            >
                                Show
                            </button>

                        </div>

                    </div>


                    <div class="form-group full-width">

                        <label for="phone">
                            Phone number <span style="color:#98A2B3;font-weight:400;">(Optional)</span>
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            class="form-control"
                            placeholder="Enter your phone number"
                            value="<?php echo e($phone); ?>"
                            autocomplete="tel"
                        >

                    </div>

                </div>


                <button type="submit" class="submit-button">
                    Create UniGear Account
                </button>

            </form>


            <div class="form-divider">
                Already a member?
            </div>


            <p class="login-link">
                Already have an account?
                <a href="login.php">Sign in</a>
            </p>


            <a href="../index.php" class="back-home">
                ← Back to homepage
            </a>

        </div>

    </main>

</div>


<script>

    const passwordButtons = document.querySelectorAll(".toggle-password");

    passwordButtons.forEach(button => {

        button.addEventListener("click", function () {

            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);

            if (input.type === "password") {

                input.type = "text";
                this.textContent = "Hide";

            } else {

                input.type = "password";
                this.textContent = "Show";

            }

        });

    });


    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm_password");

    confirmPassword.addEventListener("input", function () {

        if (confirmPassword.value !== password.value) {
            confirmPassword.setCustomValidity("Passwords do not match.");
        } else {
            confirmPassword.setCustomValidity("");
        }

    });

    password.addEventListener("input", function () {

        if (confirmPassword.value !== "") {

            if (confirmPassword.value !== password.value) {
                confirmPassword.setCustomValidity("Passwords do not match.");
            } else {
                confirmPassword.setCustomValidity("");
            }

        }

    });

</script>

</body>
</html>