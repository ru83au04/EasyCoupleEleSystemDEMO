<?php

namespace App\Database\Seeds;

use App\Models\CityModel;
use App\Models\RegionModel;
use CodeIgniter\Database\Seeder;

class RegionsAndCitiesSeeder extends Seeder
{
    private $fileName = 'db_regions.csv';
    
    public function run()
    {
        // 使用到的 model
        $cityModel = model(CityModel::class);
        $regionModel = model(RegionModel::class);


        $fileSrv = service('fileSrv');
        $content = $fileSrv->transformCSV($this->fileName);
        if (empty($content)) {
            throw new \Exception("File not found or empty: " . $this->fileName);
        }
        $cities = [];
        $regions = [];
        $check = [];

        foreach($content as $row) {
            $county = trim($row['County']);
            $town = trim($row['Town']);
            $combined = $county . "-" . $town;
            if($town !== "" && (!in_array($town, $check) || !in_array($combined, $regions))){
                array_push($regions, $combined);
                array_push($check, $town);
            }
            if(!in_array($county, $check)){
                array_push($cities, ['name' => $county]);
                array_push($check, $county);
            }
        }

        $cityModel->insertBatch($cities);
        $regionsData = [];
        foreach($regions as $region) {
            $pair = explode('-', $region);
            $city = $cityModel
                ->where('name', current($pair))
                ->first();
            next($pair);
            if ($city) {
                array_push($regionsData, [
                    'name' => current($pair),
                    'city_id' => $city['id']
                ]);
            }else{
                throw new \Exception("City not found for region: " . current($pair));
            }
        }
        $regionModel->insertBatch($regionsData);
    }
}
