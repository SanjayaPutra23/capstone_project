<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\PageStatus;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\CustomOrderService;
use Illuminate\View\View;

class CustomOrderController extends Controller
{
    public function create(): View
    {
        $orderGuidePage = Page::where('slug', 'cara-pemesanan')
            ->where('status', PageStatus::PUBLISHED->value)
            ->first();

        return view('public.custom-order', [
            'orderGuidePage' => $orderGuidePage,
            'productTypes' => CustomOrderService::productTypeOptions(),
            'printingTypes' => CustomOrderService::printingTypeOptions(),
            'standardSizes' => CustomOrderService::standardSizes(),
        ]);
    }
}
