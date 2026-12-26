<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Establishment;

class EstablishmentsList extends Component
{
    public $search = '';
    public $city = '';

    public function render()
    {
        $query = Establishment::with('programs');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }
        if ($this->city) {
            $query->where('city', $this->city);
        }

        $establishments = $query->get();
        $cities = Establishment::distinct()->pluck('city')->filter();

        return view('livewire.student.establishments-list', compact('establishments', 'cities'));
    }
}
