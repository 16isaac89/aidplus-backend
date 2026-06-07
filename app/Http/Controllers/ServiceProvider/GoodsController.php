<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Models\Good;
use Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class GoodsController extends Controller
{
    public function index(): View
    {
        abort_if(Gate::denies('goods_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $goods = Good::where('status', 'active')->orderBy('name')->get();

        return view('service-providers.goods', compact('goods'));
    }
}
