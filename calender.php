<?php
date_default_timezone_set('UTC');

$current_year = date('Y'); // 當前年份
$current_month = date('n'); // 當前月份 (1-12, 無前導零)

if (isset($_GET['year']) && is_numeric($_GET['year'])) {
    $year = (int) $_GET['year'];
} else {
    $year = $current_year;
}

if (isset($_GET['month']) && is_numeric($_GET['month']) && $_GET['month'] >= 1 && $_GET['month'] <= 12) {
    $month = (int) $_GET['month'];
} else {
    $month = $current_month;
}

$timestamp = mktime(0, 0, 0, $month, 1, $year);
$month_name = date('F', $timestamp);

$firstDayMonth = date("Y-m-1", $timestamp);
$firstWeek = date("w", strtotime($firstDayMonth));
$monthDays = date("t", $timestamp);
$tableFirstDay = strtotime("-$firstWeek days", strtotime($firstDayMonth));

$prev_year = $year - 1;
$next_year = $year + 1;

$prev_month = $month - 1;
$prev_month_year = $year;
if ($prev_month == 0) {
    $prev_month = 12;
    $prev_month_year--;
}

$next_month = $month + 1;
$next_month_year = $year;
if ($next_month == 13) {
    $next_month = 1;
    $next_month_year++;
}

$month_messages = [
    1 => '長明燈下石欄干,長共松杉守歲寒。葉厚有棱犀甲健,花深少態鶴頭丹。<br>-蘇軾《詠山茶》',
    2 => '雅克·拉岡(Jaques Lacan)<br>「愛是把你不具備的東西給一個不需要它的人。」',
    3 => '阿爾貝·卡繆（Albert Camus)<br>「第三種自殺的態度是堅持奮鬥,對抗人生的荒謬。」',
    4 => '庫洛洛·魯西魯<br>「對我來說,旅團才是最重要的。團長的性命比不上旅團的存在。」',
    5 => '幫我做直播,拿者,照我,(師傅確定要拍嗎)小宇照我,我中了兩槍,<br>希望大家,如果這次我不幸 的話(哎)請大家一定要傳承我的精神(復誦附帶痛苦嘶吼),請大家照顧我的...',
    6 => '約翰·F·甘迺迪 (John F. Kennedy) <br>- Children are the living messages we send to a time we will not see.',
    7 => '濃似猩猩初染素,輕如燕燕欲凌空。可憐細麗難勝日,照得深紅作淺紅。<br>-皮日休《重題薔薇》',
    8 => '弗里德里希·威廉·尼采（Friedrich Wilhelm Nietzsche)<br>「在孤獨中,一切都可以獲得,除了精神正常。」',
    9 => '楊柳青青江水平,聞郎江上踏歌聲。東邊日出西邊雨,道是無晴卻有晴。<br>-劉禹錫《竹枝詞》',
    10 => '強心針,續命丸上滿,準備過聖誕節,跨年好好玩!!!',
    11 => '只有今天限定,冰冰姐泡湯,第一次我在日本這個地方,叫做什麼壓,由布院,由布院啊~~~<br>你看這麼多讚,是毋是看我的身材讚,肥軟肥軟,謀跨怕sun...',
    12 => "Mariah Carey <br>- Whatever you're going through in your life,don't ever give up.",
];

$current_month_message = $month_messages[$month] ?? '這個月有特殊的一天!';

if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
    $current_month_message .= " ({$year} 年是閏年)";
}

$today = strtotime("now");
?>

<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <title>國際時間日曆</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            <?php
            // 月份背景圖片對應表
            $month_backgrounds = [
                1 => '1jan.png',
                2 => '2feb.png',
                3 => '3mar.png',
                4 => '4apr.png',
                5 => '5may.png',
                6 => '6jun.png',
                7 => '7jul.png',
                8 => '8aug.png',
                9 => '9sep.png',
                10 => '10oct.png',
                11 => '11nov.png',
                12 => '12dec.png'
            ];
            $current_background = $month_backgrounds[$month] ?? '';
            if ($current_background) {
                echo "background-image: url('{$current_background}');";
                echo "background-size: auto 59%;";
                echo "background-position: 90% center;";
                echo "background-repeat: no-repeat;";
                echo "background-attachment: fixed;";
                echo "display: flex;";
                echo "align-items: center;";
                echo "justify-content: center;";
            }
            ?>
            background-color: #000000;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #13c3f8ff;
            letter-spacing: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        h1 img {
            width: 40px;
            height: 40px;
            vertical-align: middle;
        }

        .calendar-container {
            width: 700px;
            margin: 20px auto;
            text-align: center;
            border: 0px solid #ccc;
            padding: 10px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            gap: 10px;
        }

        .calendar-header h2 {
            margin: 0;
            white-space: nowrap;
        }

        .calendar-nav {
            flex-grow: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .calendar-nav a {
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #ddd;
            background-color: #fff;
            color: #333;
            transition: all 0.3s ease;
            border-radius: 4px;
            display: inline-block;
        }

        .calendar-nav a:hover {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
            transform: translateY(-2px);
        }

        .calendar-nav:first-child a {
            margin: 0 5px 0 0;
        }

        .calendar-nav:last-child a {
            margin: 0 0 0 5px;
        }

        .calendar-table {
            width: 100%;
            border-collapse: collapse;
        }

        .calendar-table th,
        .calendar-table td {
            border: 1px solid #eee;
            padding: 12px;
            text-align: center;
        }

        .calendar-table th {
            background-color: #e3f2fd;
            font-weight: bold;
        }

        .today {
            background-color: #ffffcc !important;
            font-weight: bold;
        }

        .weekend {
            background-color: #ffe4e1;
        }

        .current-month-day {
            background-color: #fff;
        }

        .other-month {
            color: #ccc;
        }

        .calendar-table td:hover {
            background-color: #b3d9ff !important;
            cursor: pointer;
            transform: scale(1.05);
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(0, 123, 255, 0.4);
        }

        .form-select {
            margin-bottom: 15px;
            color: #f50e0eff;
            display: flex;
            justify-content: space-around;
            letter-spacing: 6px;
        }

        .calendar-container>p:first-of-type {
            color: #007bff;
            margin-top: 26px;
            letter-spacing: 3px;
            line-height: 36px;
        }
    </style>
</head>

<body>

    <div class="calendar-container">
        <h1><img src="0.png" alt="圖標">萬年曆</h1>

        <div class="form-select">
            <form method="GET" action="">
                <label for="year">選擇年份:</label>
                <select name="year" id="year" onchange="this.form.submit()">
                    <?php
                    for ($y = 2200; $y >= 1900; $y--) {
                        $selected = ($y == $year) ? 'selected' : '';
                        echo "<option value=\"$y\" $selected>$y 年</option>";
                    }
                    ?>
                </select>

                <label for="month">選擇月份:</label>
                <select name="month" id="month" onchange="this.form.submit()">
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $month_display = date('F', mktime(0, 0, 0, $m, 1, 2000));
                        $selected = ($m == $month) ? 'selected' : '';
                        echo "<option value=\"$m\" $selected>$m 月 ({$month_display})</option>";
                    }
                    ?>
                </select>
            </form>
        </div>

        <div class="calendar-header">
            <div class="calendar-nav">
                <span>
                    <a href="?year=<?php echo $prev_year; ?>&month=<?php echo $month; ?>">&lt;&lt; 上一年</a>
                </span>
                <span>
                    <a href="?year=<?php echo $prev_month_year; ?>&month=<?php echo $prev_month; ?>">&lt; 上一月</a>
                </span>
            </div>

            <h2><?php echo $month_name . ' ' . $year; ?></h2>

            <div class="calendar-nav">
                <span>
                    <a href="?year=<?php echo $next_month_year; ?>&month=<?php echo $next_month; ?>">下一月 &gt;</a>
                </span>
                <span>
                    <a href="?year=<?php echo $next_year; ?>&month=<?php echo $month; ?>">下一年 &gt;&gt;</a>
                </span>
            </div>
        </div>

        <table class="calendar-table">
            <thead>
                <tr>
                    <th>日</th>
                    <th>一</th>
                    <th>二</th>
                    <th>三</th>
                    <th>四</th>
                    <th>五</th>
                    <th>六</th>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 0; $i < 42; $i++) {
                    if ($i % 7 == 0) {
                        $allOtherMonth = true;
                        for ($j = $i; $j < $i + 7 && $j < 42; $j++) {
                            $checkDatetime = strtotime("+$j days", $tableFirstDay);
                            if ($month == date("m", $checkDatetime)) {
                                $allOtherMonth = false;
                                break;
                            }
                        }
                        
                        if ($allOtherMonth) {
                            $i += 6; 
                            continue;
                        }
                        
                        echo "<tr>";
                    }

                    $datetime = strtotime("+$i days", $tableFirstDay);
                    $isToday = (date("Y-m-d", $datetime) == date("Y-m-d", $today));
                    $isWeekend = (date("w", $datetime) == 0 || date("w", $datetime) == 6);
                    $isCurrentMonth = ($month == date("m", $datetime));

                    $class = "";
                    $style = "";

                    if ($isToday) {
                        $class = "today";
                    } elseif ($isWeekend && $isCurrentMonth) {
                        $class = "weekend";
                    } elseif ($isCurrentMonth) {
                        $class = "current-month-day";
                    }

                    echo "<td class='$class'>";

                    $dayNumber = (int)date("d", $datetime);
                    
                    if (!$isCurrentMonth) {
                        if ($dayNumber == 30 || $dayNumber == 31) {
                            echo "<span class='other-month'>";
                            echo $dayNumber;
                            echo "</span>";
                        } else {
                            echo "<img src='fill.png' alt='' style='width: 24px; height: 24px; display: block; margin: 0 auto;'>";
                        }
                    } else {
                        echo "<span>";
                        echo $dayNumber;
                        echo "</span>";
                    }
                    echo "</td>";

                    if ($i % 7 == 6) {
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>

        <p>
            <?php echo $current_month_message; ?>
        </p>

    </div>

</body>

</html>