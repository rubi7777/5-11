<?php
// 口座クラス
class Account {
    private $accountNumber;
    private $balance;
    private $type;

    public function __construct($accountNumber, $type) {
        $this->accountNumber = $accountNumber;
        $this->type = $type;
        $this->balance = 0; // 初期残高は0円
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
        }
    }

    public function getBalance() {
        return $this->balance;
    }

    public function getAccountNumber() {
        return $this->accountNumber;
    }

    public function getType() {
        return $this->type;
    }
}

// 顧客クラス
class Customer {
    private $name;
    private $account;

    public function __construct($name, $account) {
        $this->name = $name;
        $this->account = $account;
    }

    public function getAccountDetails() {
        return [
            '名前' => $this->name,
            '口座番号' => $this->account->getAccountNumber(),
            '口座種類' => $this->account->getType(),
            '残高' => $this->account->getBalance()
        ];
    }

    public function getName() {
        return $this->name;
    }
}

// 銀行クラス
class Bank {
    private $customers = [];

    public function addCustomer($customer) {
        $this->customers[] = $customer;
    }

    public function getCustomerInfo($name) {
        foreach ($this->customers as $customer) {
            if ($customer->getName() === $name) {
                return $customer->getAccountDetails();
            }
        }
        return "顧客が見つかりません。";
    }
}

// 動作テスト
$account1 = new Account("123456", "普通預金");
$account1->deposit(10000);
$account1->withdraw(2000);

$customer1 = new Customer("田中太郎", $account1);

$bank = new Bank();
$bank->addCustomer($customer1);

// 顧客情報の取得と表示
$info = $bank->getCustomerInfo("田中太郎");
print_r($info);

