<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$user_level = $_SESSION['level'] ?? 'guest';
$username = $_SESSION['username'] ?? ''; 
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #212529; padding: 0.75rem 2rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
    <div class="container-fluid">
        <a class="navbar-brand" href="
            <?php
            if ($user_level === 'admin') {
                echo 'dasadmin.php';
            } elseif ($user_level === 'panitia') {
                echo 'daspanitia.php';
            } elseif ($user_level === 'berqurban') {
                echo 'dasberqurban.php';
            } elseif ($user_level === 'warga') {
                echo 'daswarga.php';
            } else {
                echo 'formlogin.html'; 
            }
            ?>
        " style="font-weight: 700; font-size: 1.6rem; color: #ffffff !important; transition: color 0.3s ease;">QurbanApp</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-white">Halo, <?= htmlspecialchars($username); ?> (<?= htmlspecialchars($user_level); ?>)</span>
                    </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="
                            <?php
                            if ($user_level === 'admin') {
                                echo 'dasadmin.php';
                            } elseif ($user_level === 'panitia') {
                                echo 'daspanitia.php';
                            } elseif ($user_level === 'berqurban') {
                                echo 'dasberqurban.php';
                            } elseif ($user_level === 'warga') {
                                echo 'daswarga.php';
                            }
                            ?>
                        " style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($user_level === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="tampilregister.php" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">Register</a>
                    </li>

                <?php elseif ($user_level === 'panitia'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="form_informasi.php" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">Form Informasi</a>
                    </li>

                <?php elseif ($user_level === 'berqurban'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="tampil_informasi.php" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">Lihat Informasi</a>
                    </li>

                <?php elseif ($user_level === 'warga'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="tampil_informasi.php" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">Lihat Informasi</a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="formlogin.html" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="formregister.php" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">Register</a>
                    </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php" style="color: rgba(255, 255, 255, 0.8) !important; font-weight: 500; transition: color 0.3s ease;">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
    body {
        padding-top: 70px; 
    }

    @media (max-width: 991.98px) { 
        body {
            padding-top: 56px; 
        }
    }

    .navbar {
        padding-top: 0.75rem !important; 
        padding-bottom: 0.75rem !important; 
    }

    .nav-link {
        color: rgba(255, 255, 255, 0.8) !important;
        font-weight: 500;
        transition: color 0.3s ease;
    }
    .nav-link:hover {
        color: #ffffff !important;
    }
    .nav-link.text-danger:hover {
        color: #ffdddd !important;
    }
    .navbar-brand:hover {
        color: #4caf50 !important; 
    }
</style>