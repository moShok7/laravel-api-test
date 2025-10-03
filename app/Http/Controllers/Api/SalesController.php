<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
class SalesController extends ApiController
{
     public function index(Request $request)
    {
        $this->validateDateRange($request);
        [$limit, $page] = $this->getPaginationParams($request);

        $query = Order::query();

        if ($request->dateFrom) {
            $query->where('created_at', '>=', $request->dateFrom);
        }
        if ($request->dateTo) {
            $query->where('created_at', '<=', $request->dateTo);
        }

        return $this->jsonPaginate($query->orderBy('created_at', 'asc'), $limit, $page);
    }
}
