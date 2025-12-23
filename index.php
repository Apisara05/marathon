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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Chombueng Marathon 2025</title>
    <style>
        /* Reset & Basic */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: url('https://images.unsplash.com/photo-1517960413843-8a1a95884e92?auto=format&fit=crop&w=1400&q=80') no-repeat center center fixed;
            background-size: cover;
            color: #111;
        }

        a {
            color: #0a5f61;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Header */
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

        /* Logo on left */
        .logo-header {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-header img {
            height: 28px;
            display: block;

        }

        /* Menu right */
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

        /* Container */
        .container {
            max-width: 960px;
            margin: 40px auto 80px;
            background: rgba(255 255 255 / 0.85);
            padding: 25px 30px 40px;
            border-radius: 8px;
        }

        /* Title */
        h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #111;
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
            transition: background-color 0.3s ease;
            font-size: 13px;
            box-shadow: 0 3px 5px rgb(0 95 97 / 0.6);
        }

        .date-card button:hover {
            background-color: #19b6b3;
            box-shadow: 0 4px 8px rgb(25 182 179 / 0.7);

        }

        /* Logo Card */
        .logo-card {
            width: 130px;
            background: #fff2d8;
            padding: 20px 15px;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgb(0 0 0 / 0.15);
            margin-bottom: 30px;
            user-select: none;
            justify-content: end;

        }

        .logo-card img {
            width: 130px;
            background: #ffffffff;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgb(0 0 0 / 0.15);
        }

        /* Flex container for date + logo */
        .top-section {
            display: flex;
            gap: 60px;
            align-items: center;
            justify-content: space-between;
            ;
          
        }


        /* Button group */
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
            transition: background-color 0.3s ease;
            font-size: 13px;
            box-shadow: 0 3px 6px rgb(0 95 97 / 0.7);
        }

        .btn-group button:hover {
            background-color: #19b6b3;
            box-shadow: 0 4px 8px rgb(25 182 179 / 0.8);
        }

        /* Detail box */
        .detail-box {
            background-color: #0a5f61a1;
            /* teal with transparency */
            color: #111;
            padding: 25px 20px;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.4;
            color: #222;
            user-select: text;
        }

        .detail-box b {
            color: #0a5f61;
        }

        /* Info header */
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
            user-select: none;
        }

        .info-header svg {
            fill: #fff;
            width: 18px;
            height: 18px;
        }

        @media (max-width: 600px) {
            .top-section {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo-header">
            <img src="https://www.runningconnect.com/assets/images/logo2.png?v=3.0" alt="Running Connect Logo" />
        </div>
        <nav class="menu">
            <a href="#">HOME</a>
            <a href="#">ALL EVENTS</a>
            <a href="#">FAQ</a>
            <a href="../views/register/register.php">REGISTER</a>
            <a href="#">SIGN IN</a>
        </nav>
    </header>

    <div class="container">
        <h1>CHOMBUENG MARATHON 2025</h1>

        <div class="top-section">
            <div class="date-card">
                <div class="day">19</div>
                <div class="month">Jan</div>
                <button>Register Now</button>
            </div>

            <div class="logo-card">
                <img src="https://runningconnect-media-jp.s3.ap-northeast-1.amazonaws.com/CBM2025/illustration/logo-bg-min.jpg?v=1.0"
                    alt="Marathon Logo" />
            </div>
        </div>

        <div class="btn-group">
            <button>Registration Status</button>
            <button>Search Applicants</button>
        </div>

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
    </div>

</body>

</html>