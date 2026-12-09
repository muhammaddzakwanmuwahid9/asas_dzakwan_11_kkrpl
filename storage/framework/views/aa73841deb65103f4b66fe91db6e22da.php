<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - PPLG</title>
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

        /* Konten Profil */
        .about-section {
            background-color: #1c6b12;
            min-height: calc(100vh - 75px);
            padding: 50px 80px;
        }

        .about-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 35px;
            margin-left: 45px;
        }

        .profile-container {
            display: flex;
            align-items: center;
            gap: 70px;
        }

        .profile-pic {
            width: 240px;
            height: 240px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #d9d9d9;
        }

        .profile-info table {
            border-collapse: collapse;
            font-size: 16px;
            font-weight: bold;
        }

        .profile-info td {
            padding: 10px 25px 10px 0;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <img src="<?php echo e(asset('images/pplg.png')); ?>" alt="Logo PPLG">
        </div>
        <div class="nav-links">
            <a href="/dashboard">Dashboard</a>
            <a href="/dataguru">data guru</a>
            <a href="/about">about</a>
        </div>
    </nav>

    <div class="about-section">
        <h2 class="about-title">profil saya</h2>

        <div class="profile-container">
            <img src="<?php echo e(asset('images/myself.png')); ?>" alt="" class="profile-pic">

            <div class="profile-info">
                <table>
                    <tr>
                        <td>nama:</td>
                        <td>Muhammad dzakwan muwahid</td>
                    </tr>
                    <tr>
                        <td>kelas:</td>
                        <td>XI PPLG 1</td>
                    </tr>
                    <tr>
                        <td>sekolah:</td>
                        <td>smk negeri 4 tasikmalaya</td>
                    </tr>
                    <tr>
                        <td>email:</td>
                        <td>muhammaddzakwanmuwahid9@gmail.com</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/about.blade.php ENDPATH**/ ?>