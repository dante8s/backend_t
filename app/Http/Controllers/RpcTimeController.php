<?php

namespace App\Http\Controllers;

use App\Services\TimeService;

class RpcTimeController extends Controller
{
    private $timeService;

    public function __construct(TimeService $timeService)
    {
        $this->timeService = $timeService;
    }

    public function getTime()
    {
        return response(
            "Actual time: " . $this->timeService->getCurrentTime(),
            200
        )->header('Content-Type', 'text/plain');
    }
}
