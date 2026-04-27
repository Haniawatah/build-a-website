<?php

include('../config/config.php');
include('../view/header.php');

// Hämta datum från querysträngen, eller använd aktuellt datum
if (isset($_GET['date'])) {
    $inputDate = $_GET['date'];
    $timestamp = strtotime($inputDate);
} else {
    $timestamp = time();
}

$year = date('Y', $timestamp);
$month = date('m', $timestamp);

// Hämta första och sista dagen av månaden
$firstDayOfMonth = strtotime("$year-$month-01");
$lastDayOfMonth = strtotime('last day of', $firstDayOfMonth);

// Hämta föregående och nästa månad
$prevMonth = date('Y-m', strtotime('-1 month', $firstDayOfMonth));
$nextMonth = date('Y-m', strtotime('+1 month', $firstDayOfMonth));

// Veckodagar och helgdagar
$daysOfWeek = ['Måndag', 'Tisdag', 'Onsdag', 'Torsdag', 'Fredag', 'Lördag', 'Söndag'];
$holidays = [
    '06-06' => 'Nationaldagen',
    '06-23' => 'Midsommarafton',
    '06-24' => 'Midsommardagen',
    '06-09' => 'Pingstdagen'
];

// Funktion för att hämta månadsbild
switch ($month) {
    case '01':
        $monthImage = './img/january.png';
        break;
    case '02':
        $monthImage = './img/february.png';
        break;
    case '03':
        $monthImage = './img/march.png';
        break;
    case '04':
        $monthImage = './img/april.png';
        break;
    case '05':
        $monthImage = './img/may.png';
        break;
    case '06':
        $monthImage = './img/june.png';
        break;
    case '07':
        $monthImage = './img/july.png';
        break;
    case '08':
        $monthImage = './img/august.png';
        break;
    case '09':
        $monthImage = './img/september.png';
        break;
    default:
        $monthImage = './img/october.png'; // detta är Standard för oktober, november, december
        break;
}

// Funktion för att rendera veckodagsrubriker
function renderWeekHeader($daysOfWeek)
{
    $output = '<tr><th>Vecka</th>';
    foreach ($daysOfWeek as $day) {
        $output .= "<th>$day</th>";
    }
    return $output . '</tr>';
}

// Funktion för att rendera tomma celler för dagar innan månaden börjar (Krav 6)
function renderEmptyCells($startDay, $firstDayOfMonth)
{
    $output = '';
    $prevMonthLastDay = strtotime('last day of previous month', $firstDayOfMonth);
    $prevMonthDay = date('j', $prevMonthLastDay) - $startDay + 2; // Fills in the correct last days of previous month

    for ($i = 1; $i < $startDay; $i++) {
        $output .= "<td class='prev-month'>$prevMonthDay</td>";
        $prevMonthDay++;
    }
    return $output;
}

// Funktion för att generera kalendern
function generateCalendar($firstDayOfMonth, $lastDayOfMonth, $daysOfWeek, $holidays)
{
    $output = '<table class="calendar-table">';
    $output .= renderWeekHeader($daysOfWeek);
    $output .= '<tr>';

    $dayOfYear = date('z', $firstDayOfMonth) + 1;
    $currentWeek = date('W', $firstDayOfMonth);
    $output .= "<td class='weeknum'>Vecka $currentWeek</td>";

    // Lägg till tomma celler före första dagen i månaden (Krav 6)
    $currentDayOfWeek = date('N', $firstDayOfMonth);
    $output .= renderEmptyCells($currentDayOfWeek, $firstDayOfMonth);

    // Generera alla dagar i månaden
    for ($currentDay = $firstDayOfMonth; $currentDay <= $lastDayOfMonth; $currentDay += 86400) {
        $day = date('j', $currentDay);
        $dateKey = date('m-d', $currentDay);
        $isHoliday = array_key_exists($dateKey, $holidays);
        $isSunday = date('N', $currentDay) == 7;

        $class = $isSunday ? 'sunday' : '';
        $class .= $isHoliday ? ' holiday' : '';

        $holidayText = $isHoliday ? "<span class='holiday-text'>{$holidays[$dateKey]}</span>" : '';
        $output .= "<td class='$class'>$day<br>Dag $dayOfYear $holidayText</td>";

        if ($isSunday && $currentDay < $lastDayOfMonth) {
            $currentWeek++;
            $output .= "</tr><tr><td class='weeknum'>Vecka $currentWeek</td>";
        }
        $dayOfYear++;
    }

    // Lägg till tomma celler för dagarna efter sista dagen i månaden (Krav 7)
    $lastDayOfWeek = date('N', $lastDayOfMonth);
    if ($lastDayOfWeek != 7) {
        $remainingDays = 7 - $lastDayOfWeek;
        for ($i = 1; $i <= $remainingDays; $i++) {
            $output .= "<td class='next-month'>$i</td>"; // Fill with next month's days
        }
    }

    $output .= '</tr></table>';
    return $output;
}
?>

<link rel="stylesheet" href="css/style.css">

<h1>Kalender Med bild <?= date('F Y', $timestamp) ?></h1>

<!-- Visa månadsbild -->
<img src="<?= $monthImage ?>" alt="Bild för månaden" class="month-image">

<!-- Formulär för att byta månad -->
<form>
    <label for="date">Ange ett datum (YYYY-MM-DD):</label>
    <input type="date" id="date" name="date" value="<?= date('Y-m-d', $timestamp); ?>">
    <input type="submit" value="Visa Kalender">
</form>

<!-- Visa kalendern -->
<div class="calendar">
    <?= generateCalendar($firstDayOfMonth, $lastDayOfMonth, $daysOfWeek, $holidays); ?>
</div>

<!-- Länkar för att navigera mellan månader -->
<div class="nav">
    <form method="get" style="display:inline;">
        <input type="hidden" name="date" value="<?= $prevMonth ?>-01">
        <button type="submit" class="nav-button">Föregående månad</button>
    </form>

    <form method="get" style="display:inline;">
        <input type="hidden" name="date" value="<?= $nextMonth ?>-01">
        <button type="submit" class="nav-button">Nästa månad</button>
    </form>
</div>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
