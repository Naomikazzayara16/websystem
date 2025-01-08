<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParameterMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('parameter_details')->truncate();
        DB::table('parameter_masters')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        // ParameterMaster::create([
        //     'guid' => '0a1bce23-7248-4c04-92bc-6dd1e8ab7b7d',
        //     'parameter_master_name' => 'Jenis Pegawai'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '1d18e428-629d-4a9c-af51-60a0b8d8f05a',
        //     'parameter_master_name' => 'Agama'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '4946c041-559e-4021-a41a-e841a02f5129',
        //     'parameter_master_name' => 'Jenis Alamat'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '4a8838fb-95cb-49ec-a629-4a2c25e09948',
        //     'parameter_master_name' => 'Jenjang Pendidikan'
        // ]);

        // ParameterMaster::create([
        //     'guid' => 'bf3fe541-cea9-41c4-8bdc-82f4127e61ab',
        //     'parameter_master_name' => 'Jenis Pelatihan'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '09b0508c-bfbe-49e1-9728-af0b58c08852',
        //     'parameter_master_name' => 'Nama Pelatihan'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '197a62de-dd4f-4d0c-a1d0-ea9f963673e3',
        //     'parameter_master_name' => 'Bidang Kegiatan Seminar'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '837442fc-a01a-489c-8bbe-fe2dcdc3116f',
        //     'parameter_master_name' => 'Bidang Kegiatan Kursus'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '4cf32824-2e1a-4d34-8b74-fe80411bec06',
        //     'parameter_master_name' => 'Instansi Penyelenggara'
        // ]);

        // ParameterMaster::create([
        //     'guid' => '16bbdcbb-ad64-4ccd-8913-4fc42260afa0',
        //     'parameter_master_name' => 'Jenis Jabatan'
        // ]);

        ParameterMaster::create([
            'guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de',
            'id' => 1,
            'parameter_master_name' => 'Leave Type'
        ]);
        ParameterMaster::create([
            'guid' => 'f12cf2b8-27be-4589-bb34-017602bb3f8b',
            'id' => 2,
            'parameter_master_name' => 'Leave Status Approval'
        ]);
        ParameterMaster::create([
            'guid' => 'd6c8f944-6f51-4697-98d0-74439030f163',
            'id' => 3,
            'parameter_master_name' => 'Project Level'
        ]);
        ParameterMaster::create([
            'guid' => 'ec6ad057-9697-44bc-9777-fdc07d080c01',
            'id' => 4,
            'parameter_master_name' => 'Project Status'
        ]);
        ParameterMaster::create([
            'guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5',
            'id' => 5,
            'parameter_master_name' => 'Project Checkpoint'
        ]);
        ParameterMaster::create([
            'guid' => '46967c8b-053c-4c82-89e7-f235781739d8',
            'id' => 6,
            'parameter_master_name' => 'Project TOP'
        ]);
        ParameterMaster::create([
            'guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e',
            'id' => 7,
            'parameter_master_name' => 'Project Job Employee'
        ]);
        ParameterMaster::create([
            'guid' => '5930fa48-0991-4fff-badc-555eb411b0eb',
            'id' => 8,
            'parameter_master_name' => 'Server Type'
        ]);
        ParameterMaster::create([
            'guid' => '41cfd51c-6691-40ba-9fcd-81bfcb1f7b7b',
            'id' => 9,
            'parameter_master_name' => 'Reimburse Approval'
        ]);
        ParameterMaster::create([
            'guid' => 'a769e9df-fb15-4314-b052-245522a72d12',
            'id' => 10,
            'parameter_master_name' => 'Reimburse Status'
        ]);
        ParameterMaster::create([
            'guid' => 'a769eaxz-fb15-4314-b052-245522a72d12',
            'id' => 11,
            'parameter_master_name' => 'Report Project Status Progress'
        ]);
        ParameterMaster::create([
            'guid' => 'a76a5cxz-fb15-4314-b052-245522a72d12',
            'id' => 12,
            'parameter_master_name' => 'Report Project Status Intensity'
        ]);
    }
}
