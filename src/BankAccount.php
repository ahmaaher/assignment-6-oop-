<?php

namespace src;

use InvalidArgumentException;

class BankAccount {

    public function __construct(private $accountNumber, private $balance){

    }

    public function deposit(float $amount) {
        if($amount <= 0){
            throw new InvalidArgumentException("The deposit must be higher than 0.");
        }else{
            $this->balance += $amount;
        }
    }

    public function withdraw(float $amount){
        if($amount <= 0 || $amount > $this->balance){
            throw new InvalidArgumentException("The withdrawal amount must be more than 0 and less than $this->balance.");
        }else{
            $this->balance -= $amount;
        }
    }

    public function getBalance(){
        return $this->balance;
    }

}