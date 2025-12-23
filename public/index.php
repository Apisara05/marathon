<?php
// ตัวอย่างข้อมูลในตาราง (สามารถแก้ไขข้อมูลในนี้ได้)
$detailText = <<<EOD
<b>Chombueng Marathon</b> has been accepted by health-concerned runners across the country.<br><br>

The event was initiated in 1985 by a group of instructors of Chombueng Village Institute as they had particular interest in running for health, with Acharn Narong Tiammek and Acharn Somjit Sangapun as the initiators. At that time, there were less than 100 participants. The registration fee was 20 baht per person. Numbers of running were made from raw cotton and were written with oil colors. The running distance was 10 km., starting at Khao Bin Cave and ending at Jom Pol Cave.<br><br>

From that day on, the small running event in Chombueng was held regularly in the third week of January until it has become a tradition of Chombueng inhabitants as well as runners for health all over the country as per the remarks stated that “Those who have never run at Chombueng, they are not genuine runners.”<br><br>

Since 1992 on, numbers of participants increased more than 5,000 every year, and that was quite a lot that time. Then, in 1989, 21.1 km. was added to the event, and thus the name of the event was changed to “Chombueng Half Marathon.” In 1999, the year that H.M. the King reached 72 years of age, the race committee determined another new race distance at 42.195 km. which led to the name revision as “Chombueng Marathon”, which has been called up until present.
EOD;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chombueng Marathon 2025</title>
    <style>
        /* ==================== Reset & Basic ==================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: url('https://runningconnect-media-jp.s3.ap-northeast-1.amazonaws.com/SAT2026/illustration/banner-min.jpg?v=1.0') no-repeat center center fixed;
            background-size: cover;
            color: #111;
        }

        a {
            color: #c9e2e2ff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* ==================== Header ==================== */
        header {
            background: #0a5f61;
            color: #fff;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 14px;
        }

        /* Logo */
        .logo-header {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-header img {
            height: 50px;
        }

        /* Navigation Menu */
        nav.menu {
            display: flex;
            gap: 25px;
        }

        nav.menu a {
            color: #fff;
            font-weight: 700;
            transition: color 0.3s ease;
        }

        nav.menu a:hover {
            color: #19b6b3;
        }

        /* ==================== Container ==================== */
        .container {
            max-width: 960px;
            margin: 40px auto 80px;
            background: rgba(255 255 255 / 0.85);
            padding: 25px 30px 40px;
            border-radius: 8px;
        }

        /* Page Title */
        h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #111;
        }

        /* ==================== Top Section: Date + Logo ==================== */
        .top-section {
            display: flex;
            gap: 60px;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        /* Date Card */
        .date-card {
            background: #fff;
            width: 110px;
            padding: 20px 15px 15px;
            text-align: center;
            font-weight: 700;
            box-shadow: 0 6px 12px rgb(0 0 0 / 0.18);
            border-radius: 6px;
            margin-bottom: 30px;
            user-select: none;
        }

        .date-card .day {
            font-size: 36px;
            color: #111;
            margin-bottom: 6px;
        }

        .date-card .month {
            font-size: 15px;
            color: #0a5f61;
            border-bottom: 2.5px solid #0a5f61;
            width: 34%;
            margin: 0 auto 16px;
            padding-bottom: 3px;
            font-weight: 600;
            letter-spacing: 0.8px;
        }

        .date-card button {
            background-color: #0a5f61;
            border: none;
            color: #fff;
            padding: 8px 14px;
            border-radius: 4px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            font-size: 13px;
            box-shadow: 0 3px 5px rgb(0 95 97 / 0.6);
        }

        .date-card button:hover {
            background-color: #19b6b3;
            box-shadow: 0 4px 8px rgb(25 182 179 / 0.7);
        }

        /* Logo Card */
        .logo-card img {
            width: 130px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .logo-card:hover img {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.3), 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        /* ==================== Button Group ==================== */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .btn-group button {
            background-color: #0a5f61;
            border: none;
            color: #fff;
            padding: 10px 18px;
            border-radius: 3px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            font-size: 13px;
            box-shadow: 0 3px 6px rgb(0 95 97 / 0.7);
        }

        .btn-group button:hover {
            background-color: #19b6b3;
            box-shadow: 0 4px 8px rgb(25 182 179 / 0.8);
        }

        /* ==================== Detail Box ==================== */
        .info-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            font-weight: 600;
            color: #fff;
            background-color: #0a5f61;
            padding: 10px 15px;
            border-radius: 3px;
        }

        .info-header svg {
            fill: #fff;
            width: 18px;
            height: 18px;
        }

        .detail-box {
            background-color: #0a5f61a1;
            color: #222;
            padding: 25px 20px;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.4;
        }

        .detail-box b {
            color: #0a5f61;
        }

        /* ==================== Map Section ==================== */
        .map-section h2 {
            font-size: 18px;
            color: #0a5f61;
            margin-bottom: 10px;
        }

        .map-section iframe {
            width: 100%;
            height: 350px;
            border: 0;
            border-radius: 6px;
        }

        /* ==================== Responsive ==================== */
        @media (max-width: 600px) {
            .top-section {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo-header">
            <img src="https://www.runningconnect.com/assets/images/logo2.png?v=3.0" alt="Running Connect Logo">
        </div>
        <nav class="menu">
            <a href="#">HOME</a>
            <a href="#">ALL EVENTS</a>
            <a href="#">FAQ</a>
            <a href="../views/register/register.php">REGISTER</a>
            <a href="#">SIGN IN</a>
        </nav>
    </header>

    <!-- Main Container -->
    <div class="container">
        <h1>CHOMBUENG MARATHON 2025</h1>

        <!-- Top Section: Date + Logo -->
        <div class="top-section">
            <div class="date-card">
                <div class="day">19</div>
                <div class="month">Jan</div>

                <button
                    onclick="window.location.href='https://www.runningconnect.com/auth/login?referer=https%3A%2F%2Fwww.runningconnect.com%2Fevent%2FCBM2025%2Fregister'">
                    Register Now
                </button>
            </div>

            <div class="logo-card">
                <img src="https://runningconnect-media-jp.s3.ap-northeast-1.amazonaws.com/CBM2025/illustration/logo-bg-min.jpg?v=1.0"
                    alt="Marathon Logo">
            </div>
        </div>

        <!-- Button Group -->
        <div class="btn-group">
            <button>Registration Status</button>
            <button>Search Applicants</button>
        </div>

        <!-- Detail Section -->
        <div class="info-header">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="none" />
                <path fill="#fff" d="M11 10h2v6h-2zM12 8a1 1 0 100-2 1 1 0 000 2z" />
            </svg>
            Detail
        </div>
        <div class="detail-box">
            <?= nl2br($detailText) ?>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h2>Location: Nakhon Pathom Rajabhat University</h2>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.057728622571!2d100.0681109148323!3d13.819929901816127!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e296ebd5f08d11%3A0x2200d231d7c1d3cf!2sNakhon%20Pathom%20Rajabhat%20University!5e0!3m2!1sen!2sth!4v1708690590000!5m2!1sen!2sth"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>

</body>

</html>