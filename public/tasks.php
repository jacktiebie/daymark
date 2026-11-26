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
        <h2>?</h2>
        <p>Lorem Ipsum</p>
    </div>
        <div class="habitStatsItems">
        <img src="./assets/images/drop.png" alt="">
        <h2>?</h2>
        <p>Lorem Ipsum</p>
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
        <p>🔥 <?php echo $habit['frequency']; ?> Expected Frequency</p>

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
      
    <a href=""><img src="./assets/images/pencil.png" class="habitItemsModify" alt=""></a>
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


<div class="popup" id="popup">
    <section class="habitsAdd">
    <form action="" method="post">
        <input type="hidden" name="userID">
        <label for="title">Title</label>
        <input type="text" name="title" id="title">
        <label for="description">Description</label>
        <input type="text" name="description" id="description">
        <label for="frequency">Times per week (1-7)</label>
        <input type="number" name="frequency"  id="frequency">
<div class="habitImageField">
    <label>Choose an icon</label>

    <div class="habitImageOptions">

        <label class="habitImageOption">
            <input type="radio" name="image" value="drop">
            <span class="habitImageCard">
                <img src="./assets/images/drop.png" alt="Water">
                <span>Water</span>
            </span>
        </label>

        <label class="habitImageOption">
            <input type="radio" name="image" value="gym">
            <span class="habitImageCard">
                <img src="./assets/images/gym.png" alt="Gym">
                <span>Gym</span>
            </span>
        </label>

        <label class="habitImageOption">
            <input type="radio" name="image" value="working">
            <span class="habitImageCard">
                <img src="./assets/images/work.png" alt="Work">
                <span>Work</span>
            </span>
        </label>

        <label class="habitImageOption">
            <input type="radio" name="image" value="meditate">
            <span class="habitImageCard">
                <img src="./assets/images/meditate.png" alt="Meditate">
                <span>Meditate</span>
            </span>
        </label>

    </div>
</div>
<button type="submit" name="action" value="create">Add habit</button>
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
- EDIT HABIT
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