<?php

namespace App\Exports;

use App\Models\PosOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CustomerReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

   public function collection()
{
    $authUser = Auth::user();
    $tenantId = optional($authUser->tenant)->id;

    $query = PosOrder::with(['orderItems', 'transactions', 'customer'])
        ->where('tenant_id', $tenantId);

    
    if ($this->request->filled('start_date') && $this->request->filled('end_date')) {
        $start = Carbon::createFromFormat('Y-m-d', $this->request->input('start_date'))->startOfDay();
        $end   = Carbon::createFromFormat('Y-m-d', $this->request->input('end_date'))->endOfDay();
        $query->whereBetween('order_date', [$start, $end]);
    }

    if ($this->request->filled('customer')) {
        $query->where('customer_name', $this->request->input('customer'));
    }

    $orders = $query->get();

   
    $grouped = $orders->groupBy(function ($order) {
        return optional($order->customer)->id ?? 'unknown';
    });

    $report = collect();

    foreach ($grouped as $customerId => $orderList) {

        $customerName = $orderList->first()->customer_name ?? '-';

        $report->push([
            'Customer ID'   => $customerId,
            'Customer'      => $customerName,
            'Order Dates'   => $orderList->pluck('order_date')
                ->map(fn($d) => Carbon::parse($d)->format('d-m-Y'))
                ->unique()
                ->join(', '),
            'Total Orders'  => $orderList->count(),

            'Items Sold'    => $orderList->sum(function ($order) {
                return $order->orderItems->sum('item_qty');
            }),

            'Grand Total'   => $orderList->sum(function ($order) {
                return $order->total - $order->transactions->sum('discount');
            }),

        ]);
    }

   
    return $report->values()->map(function ($row, $key) {
        return array_merge(['S.No' => $key + 1], $row);
    });
}
    public function headings(): array
{
    return [
        'S.No',
        'Customer ID',
        'Customer',
        'Order Dates',
        'Total Orders',
        'Items Sold',
        'Grand Total',
        
    ];
}

    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], 
        ];
    }

    public function columnWidths(): array
    {
        return [

            'A' => 10, 
            'B' => 15, 
            'C' => 15, 
            'D' => 15, 
            'E' => 10, 
            'F' => 10, 
            'G' => 10, 
        ];
    }
}
