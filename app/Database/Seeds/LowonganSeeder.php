<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use PHPUnit\Metadata\Version\Requirement;

class LowonganSeeder extends Seeder
{
    private const ROWS = [
        [
            'judul' => 'Store Keeper, Chef and Demi Chef',
            'nama_instansi' => 'Hariston Hotel & Suites',
            'keterangan' => 'Requirements :
1. Minimum 2 (two) years experience in the same position within hospitality industry
2. Team player with outstanding attitude and good appearance
3. Attractive development opportunities are offered for those who are qualified"
        ]
    ];

    public function run()
    {
        $this->db->table('lowongan')->insertbatch(self::ROWS);
    }
}
