
<?php

class Habits
{
    private PDO $pdo;

    // Store the PDO connection inside this class
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Create a new habit
    public function createHabit(string $title, string $description, $frequency, $userid, $iconChoice)
    {
        // Remove unnecessary spaces from the input data
        $title = trim($title);
        $description = trim($description);
        $frequency = trim($frequency);

        // Store the current date and time
        $created_at = date("Y-m-d H:i:s");

        // Validate the habit data
        $this->validateHabit($title, $description, $frequency);

        // Save the habit to the database
        $this->uploadHabit($userid, $title, $description, $frequency, $iconChoice, $created_at);
    }

    // Add a notification to the session
    private function addNotification(string $type, string $message): void
    {
        $_SESSION['notifications'][] = [
            'type' => $type,
            'message' => $message
        ];
    }

    // Validate the habit input
    public function validateHabit($title, $description, $frequency)
    {
        // Check if the frequency is too high
        if ($frequency > 7) {
            $this->addNotification('warning', 'Frequency is too high (max 7 per week)');
            header("Location: habits.php");
            exit();
        }

        // Check if the frequency is too low
        if ($frequency < 1) {
            $this->addNotification('warning', 'Frequency is too low (min 1 per week)');
            header("Location: habits.php");
            exit();
        }
    }

    // Insert a new habit into the database
    public function uploadHabit($userid, $title, $description, $frequency, $iconChoice, $created_at)
    {
        $sql = "INSERT INTO habits (user_id, title, description, frequency, icon, created_at)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userid, $title, $description, $frequency, $iconChoice, $created_at]);

        // Show a success notification
        $this->addNotification('success', 'Habit created successfully');
    }

    // Edit an existing habit (only if it belongs to the user)
    public function editHabit($habit_id, string $title, string $description, $frequency, $iconChoice, $userid)
    {
        // Only allow the owner of the habit to edit it
        if (!$this->isOwner($habit_id, $userid)) {
            $this->addNotification('error', 'Habit not found');
            return;
        }

        // Remove unnecessary spaces from the input data
        $title = trim($title);
        $description = trim($description);
        $frequency = trim($frequency);

        // Validate the habit data
        $this->validateHabit($title, $description, $frequency);

        // Store the current date and time
        $updated_at = date("Y-m-d H:i:s");

        $sql = "UPDATE habits
                SET title = ?,
                    description = ?,
                    frequency = ?,
                    icon = ?,
                    updated_at = ?
                WHERE id = ? AND user_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$title, $description, $frequency, $iconChoice, $updated_at, $habit_id, $userid]);

        // Show a success notification
        $this->addNotification('success', 'Habit updated successfully');
    }

    // Get all habits that belong to the current user
    public function getHabits($userid)
    {
        $sql = "SELECT id, title, description, frequency, icon
                FROM habits
                WHERE user_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userid]);

        // Retrieve all habits as an associative array
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Check if a habit belongs to the given user
    public function isOwner($habit_id, $userid): bool
    {
        $sql = "SELECT id FROM habits WHERE id = ? AND user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$habit_id, $userid]);

        return $stmt->fetch() !== false;
    }

    // Delete a habit from the database (only if it belongs to the user)
    public function deleteHabit($habit_id, $userid)
    {
        $sql = "DELETE FROM habits WHERE id = ? AND user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$habit_id, $userid]);

        // rowCount() is 0 when the habit does not exist or belongs to someone else
        if ($stmt->rowCount() === 0) {
            $this->addNotification('error', 'Habit not found');
            return;
        }

        // Show a success notification
        $this->addNotification('success', 'Habit deleted successfully');
    }

    // Check if a habit log already exists for a specific date
    public function findHabit($habit_id, $habit_date)
    {
        $sql = "SELECT log_date
                FROM habit_logs
                WHERE habit_id = ? AND log_date = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$habit_id, $habit_date]);

        // Return the habit log if it exists, otherwise return false
        return $stmt->fetch();
    }

    // Toggle a habit between completed and not completed
    public function habitCompleted($habit_id, $habit_date, $userid)
    {
        // Only allow the owner of the habit to (un)complete it
        if (!$this->isOwner($habit_id, $userid)) {
            $this->addNotification('error', 'Habit not found');
            return;
        }

        // Check if a log already exists
        $log = $this->findHabit($habit_id, $habit_date);

        // If the habit is not completed yet, create a new habit log
        if ($log === false) {
            $sql = "INSERT INTO habit_logs (habit_id, log_date) VALUES (?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$habit_id, $habit_date]);

            $this->addNotification('success', 'Habit checked off');

        // If the habit is already completed, remove the habit log
        } else {
            $sql = "DELETE FROM habit_logs WHERE habit_id = ? AND log_date = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$habit_id, $habit_date]);

            $this->addNotification('success', 'Habit unchecked');
        }
    }

    // Check if a habit is completed and return the correct CSS class
    public function checkHabitCompleted($habit_id, $habit_date)
    {
        // Search for an existing habit log
        $completedHabit = $this->findHabit($habit_id, $habit_date);

        // Return the default class if the habit is not completed
        if ($completedHabit === false) {
            return "dayCircle";
        }

        // Return the completed class if the habit is completed
        return "dayCircle done";
    }

    // Get the total number of completed habits for the current user
    public function getCompletedHabitCount($userid)
    {
        $sql = "SELECT COUNT(*)
                FROM habit_logs
                JOIN habits ON habit_logs.habit_id = habits.id
                WHERE habits.user_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userid]);

        // Return the number of completed habit logs
        return $stmt->fetchColumn();
    }

function getWeeklyHabitProgress($userid) {
    $sql = "SELECT habit_logs.habit_id, habit_logs.log_date
            FROM habit_logs
            JOIN habits ON habit_logs.habit_id = habits.id
            WHERE habits.user_id = ?
            AND habit_logs.log_date >= ?
            AND habit_logs.log_date <= ?";

    $stmt = $this->pdo->prepare($sql);

    $monday = date('Y-m-d', strtotime('monday this week'));
    $sunday = date('Y-m-d', strtotime('sunday this week'));

    $stmt->execute([$userid, $monday, $sunday]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}

?>
