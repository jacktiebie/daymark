
<?php

class Auth
{
    // Store the PDO database connection
    private PDO $pdo;

    // Constructor
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Add a notification to the session
    private function addNotification(string $type, string $message): void
    {
        $_SESSION['notifications'][] = [
            'type' => $type,
            'message' => $message
        ];
    }

    // Register a new user
    public function register(string $firstName, string $lastName, string $email, string $password)
    {
        // Clean the input data
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        $email = trim($email);

        // Validate the input data
        $this->validatePassword($password);
        $this->validateEmail($email);

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Create the user
        $this->createUser($firstName, $lastName, $email, $hashedPassword);
    }

    // Validate password: minimum 6 characters, one number and one special character
    private function validatePassword(string $password)
    {
        if (!preg_match("/^(?=.*\d)(?=.*[^a-zA-Z0-9]).{6,}$/", $password)) {
            $this->addNotification('warning', 'Password is not strong enough');
            header('Location: http://localhost:8000/register.php');
            exit();
        }
    }

    // Check if the email already exists
    private function validateEmail(string $email)
    {
        $sql = "SELECT email FROM users WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);

        $emailDuplicate = $stmt->fetch();

        if ($emailDuplicate) {
            $this->addNotification('warning', 'Email is already in use');
            header('Location: http://localhost:8000/register.php');
            exit();
        }
    }

    // Save the new user to the database
    private function createUser($firstName, $lastName, $email, $hashedPassword)
    {
        $sql = "INSERT INTO users (first_name, last_name, email, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$firstName, $lastName, $email, $hashedPassword]);

        $this->addNotification('success', 'Your account has been created!');

        header('Location: http://localhost:8000/index.php');
        exit();
    }

    // Log in an existing user
    public function loginUsers(string $email, string $password)
    {
        // Find the user by email
        $sql = "SELECT password, user_id, first_name
                FROM users
                WHERE email = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check whether the user exists and the password is correct
        if (!$result || !password_verify($password, $result['password'])) {
            $this->addNotification('error', 'Email or password is incorrect');

            header('Location: http://localhost:8000/index.php');
            exit();
        }

        // Regenerate the session ID after successful login
        session_regenerate_id(true);

        // Store user information in the session
        $_SESSION['user_id'] = $result['user_id'];
        $_SESSION['first_name'] = $result['first_name'];

        header('Location: http://localhost:8000/dashboard.php');
        exit();
    }

    // Log out the current user
    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['first_name']);

        $this->addNotification('success', 'You have been logged out!');

        header('Location: http://localhost:8000/index.php');
        exit();
    }
}
