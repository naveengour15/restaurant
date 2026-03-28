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

class SalesReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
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

        $query = PosOrder::with([
            'itemsDetails.category.main_category',
            'transactions',
            'orderItems.item.category.main_category'
        ])->where('tenant_id', $tenantId);

        
        if ($this->request->filled('start_date') && $this->request->filled('end_date')) {
            $start = Carbon::createFromFormat('Y-m-d', $this->request->input('start_date'))->startOfDay();
            $end   = Carbon::createFromFormat('Y-m-d', $this->request->input('end_date'))->endOfDay();
            $query->whereBetween('order_date', [$start, $end]);
        }

        if ($this->request->filled('category')) {
            $category = $this->request->input('category');

            $query->whereHas('itemsDetails.category', function ($q) use ($category) {
                $q->where('category_name', $category);
            });
        }

        $orders = $query->get();

        $categoryOrderCounts = $orders->groupBy(function ($order) {
            return $order->itemsDetails
                ->pluck('category.category_name')
                ->first();
        })->map->count();

       
        return $orders->map(function ($order, $key) use ($categoryOrderCounts) {

            // Main Categories
            $mainCategories = $order->orderItems
                ->map(function ($item) {
                    return optional($item->item->category->main_category)->name;
                })
                ->filter()
                ->unique()
                ->implode(', ');

            // Categories (item names)
            $categories = $order->orderItems
                ->pluck('item_name')
                ->filter()
                ->unique()
                ->implode(', ');

            // Items sold
            $itemsSold = $order->orderItems->sum('item_qty');

            // Grand total (after discount)
            $grandTotal = $order->total - $order->transactions->sum('discount');

            // Total orders for category
            $categoryName = $order->itemsDetails
                ->pluck('category.category_name')
                ->first();

            $totalOrdersForCategory = $categoryOrderCounts[$categoryName] ?? 0;

            return [
                'S.No'          => $key + 1,
                'Date'          => Carbon::parse($order->created_at)->format('d-m-Y'),
                'Main Category' => $mainCategories,
                'Category'      => $categories,
                'Items Sold'    => $itemsSold,
                'Total Orders'  => $totalOrdersForCategory,
                'Grand Total'   => $grandTotal,
                'Status'        => $order->status,
            ];
        });
    }

        public function headings(): array
    {
        return [
            'S.No',
            'Date',
            'Main Category',
            'Category',
            'Items Sold',
            'Total Orders',
            'Grand Total',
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

            'A' => 10, 
            'B' => 10, 
            'C' => 10, 
            'D' => 10, 
            'E' => 10, 
            'F' => 10, 
            'G' => 10,
            'H' => 15, 
            'I' => 15, 
           
        ];
    }
}

