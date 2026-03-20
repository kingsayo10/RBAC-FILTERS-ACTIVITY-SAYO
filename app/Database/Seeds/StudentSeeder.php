<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'   => 'JKing Charles D. Sayo',
                'email'  => '423000883@ntc.edu.ph',
                'course' => 'Information Technology',
            ],
            [
                'name'   => 'Ralph Olacute',
                'email'  => '42345000@ntc.edu.ph',
                'course' => 'Information Technology',
            ],
            [
                'name'   => 'Yoyong Ocaya',
                'email'  => '4232560000@ntc.edu.ph',
                'course' => 'Information Technology',
            ],
        ];

        // Using Query Builder to insert data
    }
}