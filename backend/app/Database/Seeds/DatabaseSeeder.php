<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 有外鍵約束問題，執行順序不能更改
        $this->call('RegionsAndCitiesSeeder');    
        $this->call('ErrorListSeeder')
    }
}
