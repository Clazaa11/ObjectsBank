<!-- Mendoza, Clarence V. | CYB - 201 | January 14, 2025 -->

<!-- Step 1 -->
<?php
class Account {
    public int $number;
    public string $type;
    public float $balance;

    public function __construct(int $number, string $type, float $balance) {
        $this->number = $number;
        $this->type = $type;
        $this->balance = $balance;
    }

    public function deposit (float $amount): float {
        $this->balance += $amount;
        return $this->balance;
    }

    public function withdraw (float $amount): float {
        $this->balance -= $amount;
        return $this->balance;
    }

    public function getBalance() {
        return $this->balance;
    }
}

?>