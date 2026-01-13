<?php

namespace App\Repositories;

use App\Interfaces\CityRepositoryInterface;
use App\Models\City;

class CityRepository implements CityRepositoryInterface
{
    public function getAllCities(?int $limit = null)
    {
        $query = City::query();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }
}
