<?php

namespace Database\Seeders;

use App\Models\Official;
use Illuminate\Database\Seeder;

class OfficialSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            ['position' => 'Dekan Fakultas', 'name' => 'Dr. Dewi Rosiana, M.Psi., Psikolog', 'email' => 'dewi.rosiana@unisba.ac.id'],
            ['position' => 'Wakil Dekan Belmawa', 'name' => 'Dr. Oki Mardiawan, M.Psi., Psikolog', 'email' => 'okimardiawan@unisba.ac.id'],
            ['position' => 'Wakil dekan PSDUK', 'name' => 'Dr. Indri Utami Sumaryanti, M.Psi., Psikolog', 'email' => 'indri.utami@unisba.ac.id'],
            ['position' => 'Wakil dekan bidang alkerma', 'name' => 'Dinda Dwarawanti, S.Psi., M.Psi., Psikolog', 'email' => 'dinda.dwarawati@unisba.ac.id'],
        ];

        foreach ($officials as $official) {
            Official::create($official);
        }
    }
}
