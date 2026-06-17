<?php

/**
 * auth_petani.php – versi UI cantik
 * ---------------------------------------------------------------
 * •  Melindungi halaman khusus petani.
 * •  Bila gagal autentikasi => tampilkan page cantik,
 *    atau (bila diaktifkan) redirect otomatis.
 * ---------------------------------------------------------------
 */

if (session_status() === PHP_SESSION_NONE) session_start();

/* ------------ CEK ROLE ------------ */
$authorized = isset($_SESSION['user_id']) && ($_SESSION['user_type'] ?? '') === 'petani';

/* ------------ HEADER ANTI‑CACHE ------------ */
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

/* ============================================================= */
/*  TAMPILAN KETIKA TIDAK DIAUTENTIKASI                          */
/* ============================================================= */
if (!$authorized) {

    // === PILIH MODE ======================================================
    // 1) redirect otomatis:
    //    header('Location: login.php'); exit();
    // 2) tampilkan halaman di bawah:
    //    biarkan kode di bawah berjalan
    // ====================================================================

?>
    <!doctype html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <title>Akses Ditolak | Sistem Garam Desa Wini</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: url('Icons/petani3.jpg') center/cover no-repeat;
                position: relative;
                overflow: hidden;
                font-family: 'Segoe UI', Tahoma, Arial, sans-serif
            }

            body::before {
                content: '';
                position: absolute;
                inset: 0;
                background: rgba(126, 119, 224, .45);
                backdrop-filter: blur(6px)
            }

            .card-unauth {
                position: relative;
                z-index: 1;
                max-width: 420px;
                width: 90%;
                padding: 35px 40px;
                border-radius: 20px;
                background: linear-gradient(135deg, #b3e5fc, #81d4fa);
                box-shadow: 0 16px 32px rgba(0, 0, 0, .15);
                color: #065a9c;
                text-align: center
            }

            .card-unauth h1 {
                font-size: 24px;
                margin-bottom: 15px;
                font-weight: 700
            }

            .card-unauth p {
                margin-bottom: 25px
            }

            .card-unauth a.btn {
                font-weight: bold;
                padding: 10px 28px;
                border-radius: 8px
            }
        </style>
    </head>

    <body>
        <div class="card-unauth">
            <h1>Oops! Akses ditolak</h1>
            <p>Halaman ini khusus untuk <strong>petani</strong>.
                Silakan login menggunakan akun petani Anda.</p>
            <a href="login.php" class="btn btn-primary shadow">Login dulu</a>
        </div>
    </body>

    </html><?php
            exit();
        }
