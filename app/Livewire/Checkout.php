<?php

namespace App\Livewire;

use Livewire\Component;

class Checkout extends Component
{
    public int $qty = 1;
    public int $price = 150000; // harga per item

    public function increment()
    {
        $this->qty++;
    }

    public function decrement()
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    public function getTotalProperty()
    {
        return $this->qty * $this->price;
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}