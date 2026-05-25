<?php
class User {
    private $db;
    private $table_name = "users";

    public function __construct($database_connection) {
        $this->db = $database_connection;
    }

    /**
     * Rejestracja nowego użytkownika
     */
    public function register($firstName, $lastName, $email, $password, $phone) {
        if ($this->emailExists($email)) {
            return ["success" => false, "message" => "Ten adres e-mail jest już zarejestrowany."];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table_name . " 
                  (first_name, last_name, email, password, phone, role) 
                  VALUES (:first_name, :last_name, :email, :password, :phone, 'client')";

        $stmt = $this->db->prepare($query);

        $stmt->bindValue(':first_name', htmlspecialchars(strip_tags($firstName)));
        $stmt->bindValue(':last_name', htmlspecialchars(strip_tags($lastName)));
        $stmt->bindValue(':email', filter_var($email, FILTER_VALIDATE_EMAIL));
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':phone', htmlspecialchars(strip_tags($phone)));

        if ($stmt->execute()) {
            return ["success" => true, "message" => "Rejestracja przebiegła pomyślnie."];
        }

        return ["success" => false, "message" => "Wystąpił błąd podczas rejestracji."];
    }

    /**
     * Logowanie użytkownika i uruchomienie sesji
     */
    public function login($email, $password) {
        $query = "SELECT id, first_name, last_name, password, role FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            
            if (password_verify($password, $row['password'])) {
                
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['first_name'] . ' ' . $row['last_name'];
                $_SESSION['user_role'] = $row['role'];

                return ["success" => true, "role" => $row['role']];
            }
        }

        return ["success" => false, "message" => "Niepoprawny e-mail lub hasło."];
    }

    private function emailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}