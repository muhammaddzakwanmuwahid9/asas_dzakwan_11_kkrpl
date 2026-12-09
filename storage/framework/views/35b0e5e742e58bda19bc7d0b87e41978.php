<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PPLG</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #000000;
        }

        /* Navbar */
        .navbar {
            background-color: #1b3818;
            height: 75px;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 45px;
            width: 45px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #ffffff;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            background-color: #0f1f0d;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 22px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .nav-links a:hover {
            background-color: #2b5726;
        }

        /* Konten Utama */
        .container {
            max-width: 1100px;
            margin: 25px auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .hero-box {
            background-color: #1c6b12;
            color: #ffffff;
            padding: 35px 45px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            margin-bottom: 25px;
            position: relative;
        }

        .hero-logo img {
            width: 180px;
            height: auto;
        }

        .hero-text {
            flex: 1;
            font-size: 14px;
            line-height: 1.6;
        }

        .btn-next {
            display: inline-block;
            margin-top: 20px;
            float: right;
            background-color: #d9d9d9;
            color: #000000;
            text-decoration: none;
            padding: 6px 18px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        /* Cards Section */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background-color: #1c6b12;
            color: #ffffff;
            padding: 25px;
            border-radius: 6px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            margin-bottom: 18px;
            background-color: #d9d9d9;
        }

        .card p {
            font-size: 13px;
            line-height: 1.5;
            width: 100%;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <!-- Ganti src dengan path logo Anda di folder public/images/ -->
            <img src="<?php echo e(asset('images/pplg.png')); ?>" alt="Logo PPLG">
        </div>
        <div class="nav-links">
            <a href="/dashboard">Dashboard</a>
            <a href="/dataguru">data guru</a>
            <a href="/about">about</a>
        </div>
    </nav>

    <div class="container">
        <div class="hero-box">
            <div class="hero-logo">
                <img src="<?php echo e(asset('images/pplg.png')); ?>" alt="">
            </div>
            <div class="hero-text">
                <p>
                    pplg adalah singkatan dari Pengembangan Perangkat Lunak dan Gim, yaitu salah satu program keahlian di Sekolah Menengah Kejuruan (SMK) yang berfokus pada pembuatan, pengelolaan, dan pengembangan software.<br>
                    Nama jurusan ini merupakan pembaruan dari istilah <strong>Rekayasa Perangkat Lunak (RPL)</strong>.
                </p>
                <a href="/dataguru" class="btn-next">selanjutnya</a>
            </div>
        </div>

        <div class="card">
            <div class="card">
                <img src="<?php echo e(asset('images/lab komputer.png')); ?>" alt="">
                <p>disini di lab ini kita belajar bahasa pemograman atau coding di lab rps ini</p>
            </div>

            <div class="card">
                <img src="<?php echo e(asset('images/rps.png')); ?>" alt="">
                <p>
                    disini juga ada beberapa tipe pplg yaitu:<br>
                    1. ada yang software yang ke pengembangan website<br>
                    2. ada juga yang ke pengembangan game
                </p>
            </div>

            <div class="card">
                <img src="<?php echo e(asset('images/sgd.png')); ?>" alt="">
                <p>
                    ruangan belajar pplg itu ada 2 gedung yaitu:<br>
                    1. rps yang digunakan untuk belajar coding untuk kelas 11-12<br>
                    2. sgd yang digunakan kelas 10 untuk belajar dasar coding
                </p>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>