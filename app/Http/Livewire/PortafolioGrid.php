<?php

namespace App\Http\Livewire;

use Livewire\Component;

class PortafolioGrid extends Component
{
    public $categoria = '';

    public function render()
    {
        $portafolios = \App\Models\portafolio::when($this->categoria, function($q){
            $q->where('categoria', $this->categoria);
        })->get();

        return view('livewire.proyectos-grid', compact('proyectos'));
    }
}

