<?php

namespace Database\Seeders;

use App\Models\Athlete;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AthleteSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Athlete::create([ 'name' => 'Ana Swimmer', 'age' => 18, 'club' => 'Blue Dolphins', 'events' => '100m Freestyle,200m Freestyle' ]);
        Athlete::create([ 'name' => 'Budi Fast', 'age' => 21, 'club' => 'Red Sharks', 'events' => '50m Freestyle' ]);
        Athlete::create([ 'name' => 'Citra Stroke', 'age' => 17, 'club' => 'Green Waves', 'events' => '200m Butterfly' ]);
    }
}
