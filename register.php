<?php
require_once __DIR__ . "/includes/init.php";
$pageTitle = "Kaching | Register";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $errors = validateRegistration($_POST);

    if (empty($errors)) {
        $fullName = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        $stmt = $pdo->prepare("SELECT 1 FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors["email"] = "Email address is already registered";
        }

        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $pdo->beginTransaction();

            try {
                $insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
                $insert->execute([$fullName, $email, $hashedPassword]);

                session_regenerate_id(true);

                $newUserId = (int) $pdo->lastInsertId();

                $insertWallet = $pdo->prepare("INSERT INTO wallets (user_id, name, type, initial_balance) VALUES (?, ?, ?, ?)");

                $insertWallet->execute([$newUserId, "Cash", "cash", 0.0]);

                $pdo->commit();

                setFlash("success", "Account created! Please sign in.");
                redirect("login.php");
            } catch (PDOException $e) {
                $pdo->rollBack();
                $errors["general"] = "Something went wrong when creating your account. Please try again.";
            }
        }
    }
}

require __DIR__ . "/includes/partials/header.php";
?>

<main class="auth-page">
    <div class="auth-card">
        <section class="auth-brand">
            <header class="auth-brand__header">
                <a href="index.php" class="brand">
                    <span class="icon-wrap icon-wrap--white">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-wallet preview-icon">
                            <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </span>
                    <span class="brand__name">LedgerFlow</span>
                </a>
                <span class="badge badge--success auth-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#C3C6D7"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles preview-icon">
                        <path
                            d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
                        <path d="M20 2v4" />
                        <path d="M22 4h-4" />
                        <circle cx="4" cy="20" r="2" />
                    </svg>
                    <span class="badge__text">Expense Tracker</span>
                </span>
            </header>

            <div class="header-stack auth-brand__content">
                <h1 class="h1 h1--hero">Master your cashflow with ease.</h1>
                <p class="text-body">Track every peso, organize your categories, and review monthly reports at a glance.</p>
            </div>

            <div class="auth-brand__preview">
                <article class="card card--category">
                    <header class="header-stack card__header">
                        <h3 class="card__title">Smart Categorization</h3>
                        <p class="card__description">Expenses automatically grouped in real time.</p>
                    </header>

                    <div class="card__body">
                        <div class="progress-bar-group progress-bar-group-teal">
                            <div class="progress-bar-group__header">
                                <span class="progress-bar-group__title">Housing & Rent</span>
                                <span class="progress-bar-group__percentage">47%</span>
                            </div>

                            <div class="progress-bar-group__track">
                                <div class="progress-bar-group__fill"></div>
                            </div>
                        </div>
                    </div>
                </article>

                <div class="transaction-banner">
                    <span class="transaction-banner__title">Freelance UI Project</span>
                    <span class="transaction-banner__amount">₱45,000.00</span>
                </div>

                <article class="card card--transaction">
                    <div class="transaction__icon-wrapper">
                        <span class="transaction__icon">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="#C3C6D7"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-arrow-down-left preview-icon">
                                <path d="M17 7 7 17" />
                                <path d="M17 17H7V7" />
                            </svg>
                        </span>
                    </div>

                    <div class="transaction__content">
                        <header class="transaction__header">
                            <div class="transaction__info">
                                <h4 class="transaction__title">Primary Studio Salary</h4>
                                <time datetime="2026-12-01" class="transaction__date">Dec 01, 2026</time>
                            </div>
                            <button type="button" class="transaction__menu-btn">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#C3C6D7"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-ellipsis-vertical preview-icon">
                                    <circle cx="12" cy="12" r="1" />
                                    <circle cx="12" cy="5" r="1" />
                                    <circle cx="12" cy="19" r="1" />
                                </svg>
                            </button>
                        </header>

                        <div class="transaction__body">
                            <span class="badge badge--subtle">Salary</span>
                            <span class="transaction__amount--income">₱56,000.00</span>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="auth-content">
            <nav class="tabs auth-tabs">
                <a href="login.php" class="tab auth-tab">Log In</a>
                <a href="register.php" class="tab auth-tab tab--active green">Sign Up</a>
            </nav>

            <div class="auth-form-container">
                <header class="auth-form__header">
                    <h1 class="h1 auth-form__h1">Create Your Account</h1>
                    <p class="text-meta auth-form__text-meta">Start tracking your income, budgets, and savings goals in seconds.</p>
                </header>

                <?php if (!empty($errors["general"])): ?>
                    <div class="alert alert--error" role="alert">
                        <?= htmlspecialchars($errors["general"]) ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" class="form auth-form" novalidate>
                    <div class="form-field <?= isset($errors["full_name"]) ? "form-field--error" : "" ?>">
                        <label for="full-name" class="form-label">Full Name</label>
                        <div class="input-control">
                            <span class="icon-wrap icon-wrap--primary-soft">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#C3C6D7"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-user-round preview-icon">
                                    <circle cx="12" cy="8" r="5" />
                                    <path d="M20 21a8 8 0 0 0-16 0" />
                                </svg>
                            </span>
                            <input type="text" id="full-name" name="full_name" class="input-control__input" autocomplete="name" placeholder="Juan Dela Cruz" required />
                        </div>
                        <div class="error-wrap" <?= isset($errors["full_name"]) ? "" : "hidden" ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#C3C6D7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info preview-icon"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            <span class="error-message"><?= e($errors["full_name"] ?? "") ?></span>
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-control">
                            <span class="icon-wrap icon-wrap--primary-soft">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#C3C6D7"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-mail preview-icon">
                                    <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
                                    <rect x="2" y="4" width="20" height="16" rx="2" />
                                </svg>
                            </span>
                            <input type="email" id="email" name="email" class="input-control__input" autocomplete="email" placeholder="juandelacruz@gmail.com" required />
                        </div>
                        <div class="error-wrap" <?= isset($errors["email"]) ? "" : "hidden" ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#C3C6D7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info preview-icon"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            <span class="error-message"><?= e($errors["email"] ?? "") ?></span>
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-control">
                            <span class="icon-wrap icon-wrap--primary-soft">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#C3C6D7"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-key-round preview-icon">
                                    <path
                                        d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z" />
                                    <circle cx="16.5" cy="7.5" r=".5" fill="currentColor" />
                                </svg>
                            </span>
                            <input type="password" id="password" name="password" class="input-control__input" placeholder="Enter your password" required />
                        </div>
                        <div class="error-wrap" <?= isset($errors["password"]) ? "" : "hidden" ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#C3C6D7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info preview-icon"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            <span class="error-message"><?= e($errors["password"] ?? "") ?></span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Create Account</button>
                </form>

                <footer class="auth-form__footer">
                    <p class="text-meta footer__text">Already have an account? <a href="login.php" class="link auth-link">Sign In</a></p>
                </footer>
            </div>
        </section>
    </div>
</main>

<?php require __DIR__ . "/includes/partials/footer.php"; ?>
