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

class OrderReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

     public function collection()
{
    // dd($this->request->all());die;
    $authUser = Auth::user();
    $tenantId = optional($authUser->tenant)->id;

    // Start query (do NOT call get yet)
    $query = PosOrder::with(['transactions', 'orderItems'])
                ->where('tenant_id', $tenantId);

    // Apply filters
    if ($this->request->filled('start_date') && $this->request->filled('end_date')) {
        $start = Carbon::createFromFormat('Y-m-d', $this->request->input('start_date'))->startOfDay();
        $end   = Carbon::createFromFormat('Y-m-d', $this->request->input('end_date'))->endOfDay();
        $query->whereBetween('order_date', [$start, $end]);
    }

    if ($this->request->filled('customer')) {
        $query->where('customer_name', $this->request->input('customer'));
    }

    if ($this->request->filled('payment_method')) {
        $paymentMethod = $this->request->input('payment_method');
        $query->whereHas('transactions', function ($q) use ($paymentMethod) {
            $q->where('payment_method', $paymentMethod);
        });
    }

    if ($this->request->filled('status')) {
        $query->where('status', $this->request->input('status'));
    }

    // Execute query after filters
    $orders = $query->get();

    // Map to Excel format
    return $orders->map(function ($order, $key) { // $key is the zero-based index
    $discount = $order->transactions->sum('discount');
    $amount = $discount > 0 ? $order->subtotal : $order->total;

    return [
        'S.No'           => $key + 1, // Serial number starting from 1
        'Order ID'       => $order->id,
        'Date'           => Carbon::parse($order->order_date)->format('Y-m-d'),
        'Customer'       => $order->customer_name,
        'Token No'       => $order->token_no,
        'Type'           => $order->order_type,
        'Menus'          => $order->orderItems->count(),
        'Payment Method' => $order->transactions->first()?->payment_method ?? '',
        'Amount'         => $amount,
        'Status'         => $order->status,
    ];
});
}

    public function headings(): array
    {
        return [
            'S.No',
            'Order ID',
            'Date',
            'Customer',
            'Token No',
            'Type',
            'Menus',
            'Payment Method',
            'Amount',
            'Status',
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

            'A' => 10, // S.No
            'B' => 15, // Order ID
            'C' => 15, // Date
            'D' => 25, // Customer
            'E' => 15, // Token No
            'F' => 15, // Type
            'G' => 10, // Menus
            'H' => 15, // Payment Method
            'I' => 15, // Amount
            'J' => 15, // Status
        ];
    }
}
