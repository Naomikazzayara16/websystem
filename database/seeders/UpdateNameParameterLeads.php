<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateNameParameterLeads extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::where('id', 16)->update([
            'parameter_master_name' => 'Leads Category',
        ]);
    }
}
