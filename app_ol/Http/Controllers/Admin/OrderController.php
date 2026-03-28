<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\OrderRepositoryInterface;


class OrderController extends Controller
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function index(Request $request)
    {
        $data = $this->orderRepository->index($request);
        return view('admin.orders.index', compact('data'));
    }

    public function storeOrder(Request $request)
    {
        return $this->orderRepository->storeOrder($request);
    }

    public function show(Request $request, int $order)
    {
        return $this->orderRepository->showOrder($request, $order);
    }

    public function complete(Request $request, int $order)
    {
        return $this->orderRepository->completeOrder($request, $order);
    }

    public function updateStatus(Request $request, int $order)
    {
        return $this->orderRepository->updateStatus($request, $order);
    }
   
}
