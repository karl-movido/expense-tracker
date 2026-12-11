<?php
require_once __DIR__ . "/includes/init.php";

$pageTitle = "Kaching | Login";
$errors = [];
$email = "";
$flash = getFlash();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $errors = validateLogin($_POST);
    $email = trim($_POST["email"] ?? "");

    if (empty($errors)) {
        $password = $_POST["password"] ?? "";

        $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];

            redirect("dashboard.php");
        } else {
            $errors["general"] = "Invalid email or password.";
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </span>
                    <span class="brand__name">Kaching</span>
                </a>

                <span class="badge badge--success auth-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
                        <path d="M20 2v4" />
                        <path d="M22 4h-4" />
                        <circle cx="4" cy="20" r="2" />
                    </svg>
                    <span class="badge__text">Finance Manager</span>
                </span>
            </header>

            <div class="header-stack">
                <h1 class="h1 h1--hero">Master your cashflow with ease.</h1>
                <p class="text-body">Track every peso, organize your categories, and review monthly reports at a glance.</p>
            </div>

            <!-- Desktop-Only Preview Cards -->
            <div class="auth-brand__preview" aria-hidden="true">
                <article class="preview-card">
                    <header class="header-stack">
                        <h2 class="preview-card__title">Smart Categorization</h2>
                        <p class="text-meta">Expenses automatically grouped in real time.</p>
                    </header>

                    <div class="preview-card__list">
                        <div class="progress-bar progress-bar--primary" style="--progress: 47%;">
                            <div class="progress-bar__header">
                                <span class="progress-bar__label">Housing &amp; Rent</span>
                                <span class="progress-bar__value">47%</span>
                            </div>
                            <div class="progress-bar__track">
                                <div class="progress-bar__fill"></div>
                            </div>
                        </div>

                        <div class="progress-bar progress-bar--info" style="--progress: 28%;">
                            <div class="progress-bar__header">
                                <span class="progress-bar__label">Utilities</span>
                                <span class="progress-bar__value">28%</span>
                            </div>
                            <div class="progress-bar__track">
                                <div class="progress-bar__fill"></div>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="preview-stack">
                    <div class="preview-stack__back">
                        <span>Freelance UI Project</span>
                        <span class="preview-stack__amount">+₱45,000.00</span>
                    </div>

                    <div class="preview-card preview-stack__front">
                        <div class="preview-balance__top">
                            <div class="preview-balance__label">
                                <span class="icon-wrap icon-wrap--primary-soft">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                                        <polyline points="16 7 22 7 22 13" />
                                    </svg>
                                </span>
                                <span class="text-meta">Total Balance</span>
                            </div>
                            <span class="badge badge--success">
                                <span class="badge__text">+Income</span>
                            </span>
                        </div>

                        <div class="preview-balance__main">
                            <span class="preview-balance__amount">₱148,650.00</span>
                            <span class="preview-balance__goal">82% Goal</span>
                        </div>

                        <div class="progress-bar progress-bar--primary" style="--progress: 82%;">
                            <div class="progress-bar__track">
                                <div class="progress-bar__fill"></div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="auth-content">
            <nav class="tabs" aria-label="Authentication">
                <a href="login.php" class="tab tab--active green" aria-current="page">Log In</a>
                <a href="register.php" class="tab">Sign Up</a>
            </nav>

            <div class="auth-form-container">
                <header class="header-stack">
                    <h2 class="h1">Welcome Back</h2>
                    <p class="text-meta">Sign in to manage your accounts and expenses.</p>
                </header>

                <?php if (!empty($flash)): ?>
                    <div class="alert alert--<?= e($flash["type"] ?? "info") ?>" role="status">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4" />
                            <path d="M12 8h.01" />
                        </svg>
                        <span><?= e($flash["message"] ?? "") ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors["general"])): ?>
                    <div class="alert alert--error" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4" />
                            <path d="M12 8h.01" />
                        </svg>
                        <span><?= e($errors["general"]) ?></span>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" class="form auth-form" novalidate>
                    <div class="form-field <?= isset($errors["email"]) ? "form-field--error" : "" ?>">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-control">
                            <span class="icon-wrap icon-wrap--primary-soft">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
                                    <rect x="2" y="4" width="20" height="16" rx="2" />
                                </svg>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="input-control__input"
                                autocomplete="email"
                                placeholder="juandelacruz@gmail.com"
                                value="<?= e($email) ?>"
                                required />
                        </div>
                        <div class="error-wrap" <?= isset($errors["email"]) ? "" : "hidden" ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 16v-4" />
                                <path d="M12 8h.01" />
                            </svg>
                            <span class="error-message"><?= e($errors["email"] ?? "") ?></span>
                        </div>
                    </div>

                    <div class="form-field <?= isset($errors["password"]) ? "form-field--error" : "" ?>">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-control">
                            <span class="icon-wrap icon-wrap--primary-soft">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z" />
                                    <circle cx="16.5" cy="7.5" r=".5" fill="currentColor" />
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="input-control__input"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                required />
                        </div>
                        <div class="error-wrap" <?= isset($errors["password"]) ? "" : "hidden" ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 16v-4" />
                                <path d="M12 8h.01" />
                            </svg>
                            <span class="error-message"><?= e($errors["password"] ?? "") ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn--primary">Sign In</button>
                </form>

                <footer class="auth-form__footer">
                    <p class="text-meta">Don't have an account? <a href="register.php" class="link">Sign Up</a></p>
                </footer>
            </div>
        </section>
    </div>
</main>

<?php require __DIR__ . "/includes/partials/footer.php"; ?>