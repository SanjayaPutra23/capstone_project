<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Enums\CustomOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\RespondQuotationRequest;
use App\Http\Requests\Customer\ReviseCustomOrderRequest;
use App\Http\Requests\Customer\StoreCustomOrderRequest;
use App\Models\CustomOrder;
use App\Models\Quotation;
use App\Models\User;
use App\Services\CustomOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomOrderController extends Controller
{
    public function __construct(
        private readonly CustomOrderService $customOrderService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', CustomOrder::class);

        /** @var User $user */
        $user = $request->user();
        $status = $request->query('status');

        $customOrders = CustomOrder::with(['files', 'latestQuotation', 'productions'])
            ->where('user_id', $user->id)
            ->when(
                is_string($status) && in_array($status, CustomOrderStatus::values(), true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.custom-orders.index', compact('customOrders', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('create', CustomOrder::class);

        return view('customer.custom-orders.create', [
            'productTypes' => CustomOrderService::productTypeOptions(),
            'printingTypes' => CustomOrderService::printingTypeOptions(),
            'standardSizes' => CustomOrderService::standardSizes(),
        ]);
    }

    public function store(StoreCustomOrderRequest $request): RedirectResponse
    {
        Gate::authorize('create', CustomOrder::class);

        /** @var User $user */
        $user = $request->user();

        $customOrder = $this->customOrderService->submitCustomOrder(
            $user,
            $request->validated(),
            $request->file('design_files', [])
        );

        return redirect()->route('customer.custom-orders.show', $customOrder)
            ->with(
                'success',
                'Pengajuan pesanan custom '.$customOrder->order_code.' beserta berkas desain berhasil dikirim dan sedang menunggu peninjauan Admin.'
            );
    }

    public function show(CustomOrder $customOrder): View
    {
        Gate::authorize('view', $customOrder);

        $customOrder->load([
            'files',
            'quotations' => fn ($query) => $query->latest('id'),
            'latestQuotation',
            'productions.latestQualityControl',
            'productions.logs' => fn ($query) => $query->latest('id'),
        ]);

        return view('customer.custom-orders.show', [
            'customOrder' => $customOrder,
            'productTypes' => CustomOrderService::productTypeOptions(),
            'printingTypes' => CustomOrderService::printingTypeOptions(),
            'standardSizes' => CustomOrderService::standardSizes(),
        ]);
    }

    public function revise(ReviseCustomOrderRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        Gate::authorize('revise', $customOrder);

        $updated = $this->customOrderService->reviseCustomOrder(
            $customOrder,
            $request->validated(),
            $request->file('design_files', [])
        );

        return redirect()->route('customer.custom-orders.show', $updated)
            ->with(
                'success',
                'Revisi spesifikasi & berkas desain untuk '.$updated->order_code.' berhasil dikirim kembali untuk peninjauan Admin.'
            );
    }

    public function respondQuotation(RespondQuotationRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        Gate::authorize('respondQuotation', $customOrder);

        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        if ($validated['decision'] === 'approve') {
            $approved = $this->customOrderService->approveQuotation($customOrder, $user);

            return redirect()->route('customer.custom-orders.show', $approved)
                ->with(
                    'success',
                    'Penawaran harga disetujui! Pesanan custom '.$approved->order_code.' telah lolos verifikasi dan masuk ke antrean produksi workshop.'
                );
        }

        $cancelled = $this->customOrderService->rejectQuotation(
            $customOrder,
            $user,
            $validated['customer_note'] ?? null
        );

        return redirect()->route('customer.custom-orders.show', $cancelled)
            ->with(
                'success',
                'Penawaran harga untuk pesanan '.$cancelled->order_code.' telah ditolak dan pengajuan dibatalkan.'
            );
    }

    public function quotations(Request $request): View
    {
        Gate::authorize('viewAny', CustomOrder::class);

        /** @var User $user */
        $user = $request->user();

        $quotations = Quotation::with('customOrder')
            ->whereHas('customOrder', fn ($query) => $query->where('user_id', $user->id))
            ->latest('id')
            ->paginate(12);

        return view('customer.custom-orders.quotations', compact('quotations'));
    }
}
