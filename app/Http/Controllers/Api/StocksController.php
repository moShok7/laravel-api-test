<?php
namespace App\Http\Controllers\Api;

use App\Models\Stock;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StocksController extends ApiController
{
    public function index(Request $request)
    {
        [$limit, $page] = $this->getPaginationParams($request);

        $today = Carbon::today();
        $query = Stock::whereDate('created_at', $today);

        return $this->jsonPaginate($query->orderBy('created_at'), $limit, $page);
    }
}
