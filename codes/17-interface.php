<?php

interface PaymentInterface
{
    public function pay(float $amount): void;
}

class BkashPayment implements PaymentInterface
{
    public function pay(float $amount): void
    {
        echo "Paid $amount BDT using bKash.\n";
    }
}

class NagadPayment implements PaymentInterface
{
    public function pay(float $amount): void
    {
        echo "Paid $amount BDT using Nagad.\n";
    }
}

class CardPayment implements PaymentInterface
{
    public function pay(float $amount): void
    {
        echo "Paid $amount BDT using Card.\n";
    }
}

// Create objects
$bkash = new BkashPayment();
$nagad = new NagadPayment();
$card = new CardPayment();

// Call methods
$bkash->pay(1500);
$nagad->pay(2500);
$card->pay(5000);