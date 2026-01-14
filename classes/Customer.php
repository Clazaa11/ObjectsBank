<!-- Mendoza, Clarence V. | CYB - 201 | January 14, 2025 -->

<!-- Step 2 -->
<?php
class Customer {
    public string $forename;
    public string $surname;
    public string $email;
    public string $password;
    public array $accounts; 

    // Step 3-4
    public function __construct(string $forename, string $surname, string $email, string $password, array $accounts){
        $this->forename = $forename;
        $this->surname = $surname;
        $this->email = $email;
        $this->password = $password;
        $this->accounts = $accounts;
    }
    
    // Step 5
    public function getFullName() {
        return $this->forename . " " . $this->surname;
    }

    public function authenticate(string $email, string $password){
        return $this->email === $email && $this->password === $password;
    }
}
?>