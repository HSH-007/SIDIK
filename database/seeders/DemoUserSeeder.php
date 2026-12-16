<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $bkpsdmId = Opd::where('singkatan', 'BKPSDM')->value('id') ?? Opd::value('id');
        $diskominfoId = Opd::where('singkatan', 'DISKOMINFO')->value('id') ?? $bkpsdmId;

        $accounts = [
            [
                'nip'              => '198501012010011001',
                'name'             => 'Superadmin BKPSDM',
                'email'            => 'superadmin.sidik@kulonprogokab.go.id',
                'role'             => 'superadmin',
                'opd_id'           => $bkpsdmId,
                'jabatan'          => 'Pranata Komputer Ahli Madya',
                'pangkat_golongan' => 'Pembina / IV.a',
            ],
            [
                'nip'              => '198802022014021002',
                'name'             => 'Admin OPD Diskominfo',
                'email'            => 'admin.diskominfo@kulonprogokab.go.id',
                'role'             => 'admin_opd',
                'opd_id'           => $diskominfoId,
                'jabatan'          => 'Analis SDM Aparatur',
                'pangkat_golongan' => 'Penata / III.c',
            ],
            [
                'nip'              => '197803032005011003',
                'name'             => 'Kepala OPD / Pejabat TTE',
                'email'            => 'kepala.tte@kulonprogokab.go.id',
                'role'             => 'kepala_opd',
                'opd_id'           => $bkpsdmId,
                'jabatan'          => 'Kepala Bidang Pengembangan ASN',
                'pangkat_golongan' => 'Pembina Tk. I / IV.b',
            ],
            [
                'nip'              => '199504042020121004',
                'name'             => 'Pegawai ASN Uji Coba',
                'email'            => 'asn.uji@kulonprogokab.go.id',
                'role'             => 'asn',
                'opd_id'           => $diskominfoId,
                'jabatan'          => 'Penelaah Teknis Kebijakan',
                'pangkat_golongan' => 'Penata Muda Tk. I / III.b',
            ],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['nip' => $acc['nip']],
                [
                    ...$acc,
                    'password'  => Hash::make('password123'),
                    'is_active' => true,
                ]
            );
        }
    }
}