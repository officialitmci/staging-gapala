<?php

namespace App\Livewire\Forms;

use App\Models\Customer;
use Livewire\Attributes\Validate;
use Livewire\Component;

class NikValidation extends Component
{
    #[Validate("required|string|max:16")]
    public string $nik = "";

    public ?Customer $customer = null;

    public bool $isLoading = false;

    public string $message = "";

    public function updatedNik($value)
    {
        // Validate that NIK only contains numbers
        if (!empty($value) && !ctype_digit($value)) {
            $this->nik = preg_replace("/[^0-9]/", "", $value);
            return;
        }

        // Check if NIK has exactly 16 digits
        if (strlen($this->nik) === 16) {
            $this->searchCustomer();
        } else {
            $this->customer = null;
            $this->message = "";
        }
    }

    public function searchCustomer()
    {
        $this->isLoading = true;
        $this->message = "Mencari data nasabah...";

        // Search customer by NIK
        $customer = Customer::where("nik", $this->nik)->first();

        if ($customer) {
            $this->customer = $customer;
            $this->message = "Data nasabah ditemukan!";
            $this->dispatch("customer-found", customer: $customer->toArray());
        } else {
            $this->customer = null;
            $this->message = "Data customer tidak ditemukan!";
            $this->dispatch("customer-not-found");
        }

        $this->isLoading = false;
    }

    public function render()
    {
        return view("livewire.forms.nik-validation");
    }
}
