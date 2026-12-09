<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - PPLG</title>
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

        /* Konten Data Guru */
        .container {
            max-width: 950px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .title-banner {
            background-color: #d9d9d9;
            text-align: center;
            padding: 16px;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .table-wrapper {
            background-color: #1c6b12;
            padding: 35px 45px;
            border-radius: 6px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .row-item {
            background-color: #d9d9d9;
            padding: 16px 25px;
            display: grid;
            grid-template-columns: 80px 1fr 220px;
            align-items: center;
            font-weight: bold;
            font-size: 20px;
        }

        .row-item span:last-child {
            text-align: center;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <img src="<?php echo e(asset('images/pplg.png')); ?>" alt="">
        </div>
        <div class="nav-links">
            <a href="/dashboard">Dashboard</a>
            <a href="/dataguru">data guru</a>
            <a href="/about">about</a>
        </div>
    </nav>

    <div class="container">
        <div class="title-banner">
            data-data guru produktif smk negeri 4 tasikmalaya
        </div>

        <div class="table-wrapper">
            <div class="row-item">
                <span>no</span>
                <span>nama guru</span>
                <span>mata pelajaran</span>
            </div>

            <div class="row-item">
                <span>1.</span>
                <span>pak deni</span>
                <span>database</span>
            </div>

            <div class="row-item">
                <span>2.</span>
                <span>pak bintang</span>
                <span>Laravel</span>
            </div>

            <div class="row-item">
                <span>3.</span>
                <span>pak andi</span>
                <span>figma</span>
            </div>

            <div class="row-item">
                <span>4.</span>
                <span>pak adi</span>
                <span>css</span>
            </div>

            <div class="row-item">
                <span>5.</span>
                <span>ibu suminar</span>
                <span>brd</span>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/dataguru.blade.php ENDPATH**/ ?>