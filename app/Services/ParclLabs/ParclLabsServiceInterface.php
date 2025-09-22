<?php

namespace App\Services\ParclLabs;

interface ParclLabsServiceInterface
{
    public function search();

    public function housingEventPrices($parcl_id);

    public function housingEventCounts($parcl_id);
}