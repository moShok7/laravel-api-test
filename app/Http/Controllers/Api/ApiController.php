<?php
namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class ApiController extends BaseController
{
    protected function validateDateRange(Request $request)
    {
        $request->validate([
            'dateFrom' => 'nullable|date_format:Y-m-d H:i:s',
            'dateTo'   => 'nullable|date_format:Y-m-d H:i:s',
            'limit'    => 'nullable|integer|min:1|max:500',
            'page'     => 'nullable|integer|min:1',
        ]);
    }

    protected function getPaginationParams(Request $request)
    {
        $limit = min((int) $request->query('limit', 500), 500);
        $page = max((int) $request->query('page', 1), 1);
        return [$limit, $page];
    }

    protected function jsonPaginate($query, int $limit, int $page)
    {
        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
