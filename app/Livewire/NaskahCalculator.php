<?php

namespace App\Livewire;

use Livewire\Component;

class NaskahCalculator extends Component
{
    public int $jumlahHalaman = 100;
    public string $jenisKertas = 'bookpaper';
    public bool $coverSoft = true;
    public bool $fullColor = false;
    public int $jumlahEksemplar = 10;

    public function render()
    {
        $biayaDasar = $this->jumlahHalaman * ($this->fullColor ? 150 : 75);
        $biayaCetak = $biayaDasar * $this->jumlahEksemplar;
        $biayaCover = $this->coverSoft ? 5000 : 15000;
        $total = $biayaCetak + ($biayaCover * $this->jumlahEksemplar);

        return view('livewire.naskah-calculator', [
            'estimasiBiaya' => $total,
        ]);
    }
}
