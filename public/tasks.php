<?php
require_once '../app/bootstrap.php';
requireLogin();
require_once '../app/classes/habits.php';
$userid = $_SESSION["user_id"];
$habitModel = new Habits($pdo);

$class = "Daycircle";
$weekDays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];

//Retrieving current dates
//create a loop with i+ 
for ($i = 0; $i <=6; $i++) {
 $time[] = date('Y-m-d', strtotime("monday this week +$i days"));
}


// for the loop and the count

  $habits = $habitModel->getHabits($userid);
$habitsNumber = count($habits);


//get completed habit logs row count
$habitLogCount = $habitModel->getCompletedHabitCount($userid);

$habitsCompleted = $habitModel->getWeeklyHabitProgress($userid);

$weeklyProgress = [
    'monday' => 0,
    'tuesday' => 0,
    'wednesday' => 0,
    'thursday' => 0,
    'friday' => 0,
    'saturday' => 0,
    'sunday' => 0
];

$weekDaysGraph = [
    'monday'    => date('Y-m-d', strtotime('monday this week')),
    'tuesday'   => date('Y-m-d', strtotime('tuesday this week')),
    'wednesday' => date('Y-m-d', strtotime('wednesday this week')),
    'thursday'  => date('Y-m-d', strtotime('thursday this week')),
    'friday'    => date('Y-m-d', strtotime('friday this week')),
    'saturday'  => date('Y-m-d', strtotime('saturday this week')),
    'sunday'    => date('Y-m-d', strtotime('sunday this week'))
];

foreach($habitsCompleted as $habitCompleted) {
    foreach ($weekDaysGraph as $day => $date) {
    if ($habitCompleted["log_date"] == $date) {
        $weeklyProgress[$day]++;
    }

    }
}

// How many times each habit was done this week: [habit_id => count]
$weeklyCountPerHabit = [];
foreach ($habitsCompleted as $habitCompleted) {
    $id = $habitCompleted['habit_id'];
    $weeklyCountPerHabit[$id] = ($weeklyCountPerHabit[$id] ?? 0) + 1;
}

// Stat: how many habits were checked off today
$completedToday = 0;
foreach ($habitsCompleted as $habitCompleted) {
    if ($habitCompleted['log_date'] == date('Y-m-d')) {
        $completedToday++;
    }
}

// Stat: weekly completion % = done / planned (frequency) for all habits.
// A habit done more often than planned only counts up to its frequency.
$weeklyPlanned = 0;
$weeklyDone = 0;
foreach ($habits as $habit) {
    $weeklyPlanned += (int) $habit['frequency'];
    $weeklyDone += min($weeklyCountPerHabit[$habit['id']] ?? 0, (int) $habit['frequency']);
}
$weeklyPercentage = $weeklyPlanned > 0 ? round($weeklyDone / $weeklyPlanned * 100) : 0;







// The habit that is being edited (null = popup is used to create a new habit)
$selectedHabit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

switch ($_POST['action']) {
case 'create':
    $title = $_POST['title'];
    $description = $_POST['description'];
    $frequency = $_POST['frequency'];
    $iconChoice = $_POST['image'];
    $habitModel->createHabit($title, $description, $frequency, $userid, $iconChoice);
    echo "<meta http-equiv='refresh' content='0'>";
    break;
 case 'delete':
  $habit_id = $_POST['habit_id'];
        $habitModel->deleteHabit($habit_id, $userid);
        echo "<meta http-equiv='refresh' content='0'>";
        break;
case 'habitCase':
  $habit_id = $_POST['habit_id'];
    $habit_date = $_POST['habit_date'];
    $habitModel->habitCompleted($habit_id, $habit_date, $userid);
    echo "<meta http-equiv='refresh' content='0'>";
    break;
case 'edit':
    // Find the clicked habit so the popup can be filled with its current values
    $habit_id = $_POST['habit_id'];
    foreach ($habits as $habit) {
        if ($habit['id'] == $habit_id) {
            $selectedHabit = $habit;
        }
    }
    break;
case 'editCurrentHabit':
    $habit_id = $_POST['habit_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $frequency = $_POST['frequency'];
    $iconChoice = $_POST['image'];
    $habitModel->editHabit($habit_id, $title, $description, $frequency, $iconChoice, $userid);
    echo "<meta http-equiv='refresh' content='0'>";
    break;
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="./assets/css/dashboardHeader.css">
    <link rel="stylesheet" href="./assets/css/global.css">
    <link rel="stylesheet" href="./assets/css/tasks.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Habits</title>
</head>
<body>
<?php require_once '../app/views/partials/dashboardHeader.php';?>
<?php // Show notifications and clear them afterwards
    if(!empty($_SESSION['notifications'])) {
        foreach($_SESSION['notifications'] as $notification) {
            ?><p class="<?php echo $notification['type']?>"><?=$notification['message']?></p><?php
         } 
    } unset ($_SESSION['notifications']); 
?>
<div class="habitNav">
    <div class="habitNavWrapOne">
    <h1>Habits</h1>
<p>Build a better you, one habit at a time</p>
   </div>
  <div class="habitNavWrapTwo"></div>
  <button class="habitButtonAdd" onclick="showPopup()">+ Add Habit</button>
</div>
<section class="habitStats">
    <div class="habitStatsItems">
        <img src="./assets/images/drop.png" alt="">
        <h2><?php echo $habitsNumber; ?></h2>
        <p>Active habits</p>
    </div>
        <div class="habitStatsItems">
        <img src="./assets/images/drop.png" alt="">
        <h2><?php echo $habitLogCount; ?></h2>
        <p>Habits Finished</p>
    </div>
        <div class="habitStatsItems">
        <img src="./assets/images/drop.png" alt="">
        <h2><?php echo $completedToday; ?></h2>
        <p>Completed today</p>
    </div>
        <div class="habitStatsItems">
        <img src="./assets/images/drop.png" alt="">
        <h2><?php echo $weeklyPercentage; ?>%</h2>
        <p>Completed this week</p>
    </div>
</section>
<section class="habits">
    <?php 
    /* LOOP */
    foreach ($habits as $habit) {
$weekDaysI = 0;
if ($habit['icon'] == 'drop') {
$icon = './assets/images/drop.png';
} else if($habit['icon'] == 'meditate') {
$icon = './assets/images/meditate.png';
} else if ($habit['icon'] == 'working') {
$icon = './assets/images/work.png';
} else if ($habit['icon'] == 'gym') {
$icon = './assets/images/gym.png';
}
   
    ?>
    <div class="habitsItems">
        <div class="flexWrapOne">
    <img class="habitsItemsImg" src="<?php echo $icon ?>" alt="Icon">
    <div class="habitsItemsWrap">
    <h3><?php echo htmlspecialchars($habit['title']); ?></h3>
    <p><?php echo htmlspecialchars($habit['description']); ?></p>
    
    </div>
    </div>
    <div class="flexWrapTwo">
        <?php $doneThisWeek = $weeklyCountPerHabit[$habit['id']] ?? 0; ?>
        <p>🔥 <?php echo $doneThisWeek; ?> / <?php echo (int) $habit['frequency']; ?> this week<?php echo $doneThisWeek >= $habit['frequency'] ? ' ✓' : ''; ?></p>

    <div class="habitWeek">
<form class="habitDayForm" method="post">
    <?php

    foreach($time as $day) {
        $class = $habitModel->checkHabitCompleted($habit['id'], $day);
        ?>
           <div class="habitDay">
            <input type="hidden" name="habit_id" value="<?php echo $habit['id'];?>">
            <input type="hidden" name="action" value="habitCase";>
         <button type="submit" name="habit_date" value="<?php echo $day; ?>"><span class="<?php echo $class ?>"></span></button>
         
         
         <span><?php echo $weekDays[$weekDaysI]; ?></span>
   
            <?php $weekDaysI++?>
        </div>
        <?php
    }
        ?>
        
    <!--
        <div class="habitDay">
         <button type="submit" name="action" value="monday"><span class="dayCircle done"></span></button>
            <span>M</span>
        </div>

        <div class="habitDay">
            <button type="submit" name="action" value="tuesday"><span class="dayCircle done"></span></button>
            <span>T</span>
        </div>

        <div class="habitDay">
            <button type="submit" name="action" value="wensday"><span class="dayCircle done"></span></button>
            <span>W</span>
        </div>

        <div class="habitDay">
            <button type="submit" name="action" value="thursday"><span class="dayCircle"></span></button>
            <span>T</span>
        </div>

        <div class="habitDay">
            <button type="submit" name="action" value="friday"><span class="dayCircle"></span></button>
            <span>F</span>
        </div>

        <div class="habitDay">
            <button type="submit" name="action" value="saturday"><span class="dayCircle"></span></button>
            <span>S</span>
        </div>

        <div class="habitDay">
            <button type="submit" name="action" value="sunday"><span class="dayCircle"></span></button>
            <span>S</span>
        </div>
 -->
    
</form>
    </div>
    </div>
    <div class="flexWrapThree">
    <div class="habitsItemsModifyWrap">
      
      <form method="post">
        <input type="hidden" name="habit_id" value="<?php echo $habit['id'];?>">
    <button type="submit" name="action" value="edit"><img src="./assets/images/pencil.png" class="habitItemsModify" alt="Edit"></button>
</form>
      <form method="post">
        <input type="hidden" name="habit_id" value="<?php echo $habit['id'];?>">
    <button type="submit" name="action" value="delete"><img  src="./assets/images/trashCan.png" class="habitItemsModify" alt=""></button>
</form>
</div>
</div>
</div>
<?php 
/* LOOP END*/
    }
?>
</section>


<!-- Popup for adding a habit, or editing one when $selectedHabit is set -->
<div class="popup <?= $selectedHabit ? 'popupActive' : '' ?>" id="popup">
    <section class="habitsAdd">
    <form action="" method="post">
        <input type="hidden" name="habit_id" value="<?= $selectedHabit['id'] ?? '' ?>">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="<?= htmlspecialchars($selectedHabit['title'] ?? '') ?>">
        <label for="description">Description</label>
        <input type="text" name="description" id="description" value="<?= htmlspecialchars($selectedHabit['description'] ?? '') ?>">
        <label for="frequency">Times per week (1-7)</label>
        <input type="number" name="frequency"  id="frequency" value="<?= htmlspecialchars($selectedHabit['frequency'] ?? '') ?>">
<div class="habitImageField">
    <label>Choose an icon</label>

    <div class="habitImageOptions">

        <label class="habitImageOption">
            <input type="radio" name="image" value="drop" <?= ($selectedHabit['icon'] ?? '') === 'drop' ? 'checked' : '' ?>>
            <span class="habitImageCard">
                <img src="./assets/images/drop.png" alt="Water">
                <span>Water</span>
            </span>
        </label>

        <label class="habitImageOption">
            <input type="radio" name="image" value="gym" <?= ($selectedHabit['icon'] ?? '') === 'gym' ? 'checked' : '' ?>>
            <span class="habitImageCard">
                <img src="./assets/images/gym.png" alt="Gym">
                <span>Gym</span>
            </span>
        </label>

        <label class="habitImageOption">
            <input type="radio" name="image" value="working" <?= ($selectedHabit['icon'] ?? '') === 'working' ? 'checked' : '' ?>>
            <span class="habitImageCard">
                <img src="./assets/images/work.png" alt="Work">
                <span>Work</span>
            </span>
        </label>

        <label class="habitImageOption">
            <input type="radio" name="image" value="meditate" <?= ($selectedHabit['icon'] ?? '') === 'meditate' ? 'checked' : '' ?>>
            <span class="habitImageCard">
                <img src="./assets/images/meditate.png" alt="Meditate">
                <span>Meditate</span>
            </span>
        </label>

    </div>
</div>
<?php if ($selectedHabit) { ?>
<button type="submit" name="action" value="editCurrentHabit">Save habit</button>
<?php } else { ?>
<button type="submit" name="action" value="create">Add habit</button>
<?php } ?>
<button type ="submit" name="action" value="back" onclick="removePopup()">Back</button>
    </form>
</section>
</div>

<section class="habitGraph">
    <div class="habitGraphHeader">
        <div>
            <h2>Weekly Progress</h2>
            <p>Track your habit completion throughout the week.</p>
        </div>

        <select name="period" id="graphPeriod">
            <option value="week">This week</option>
            <option value="month">This month</option>
        </select>
    </div>

    <div class="habitGraphContainer">
        <canvas id="habitChart"></canvas>
    </div>
</section>
</body>
</html>

<!-- 
TO DO:
- Habit Graph
- POP UP ADD HABIT 
- ACTIVE HABITS + OTHER STATS
- STYLING
-->

<script>
const weeklyProgress = <?php echo json_encode(array_values($weeklyProgress)); ?>;
function showPopup() {
    var element = document.getElementById("popup");
    element.classList.add("popupActive");
}

function removePopup() {
    var element = document.getElementById("popup");
    element.classList.remove("popupActive");
}


const ctx = document.getElementById('habitChart');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],

        datasets: [{
            label: 'Completed habits',
            data: weeklyProgress,
            backgroundColor: '#067d18',
            borderRadius: 6,
            barThickness: 25
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

</script>