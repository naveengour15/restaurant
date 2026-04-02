<?php

namespace App\Repositories\QrTheme;

use App\Models\CrRolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use App\Models\CrCategory;
use App\Models\CrItem;
use App\Models\CrHomeSection;
use App\Models\CrTable;
use App\Models\CrCustomer;
use App\Models\PosOrder;

class QrRepository implements QrRepositoryInterface
{
    
    public function index(Request $request)
    {
        $tenantId = $request->tenant->id;

        $data['categories'] = CrCategory::withCount(['items as items_count' => function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId)->whereNull('deleted_at');
            }])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('category_name', 'asc')
            ->get();

            //  echo "<pre>";
            //  print_r($data);
            //    die;

        $search = trim((string) $request->get('q', ''));
        // $foodTypes = $request->input('food_type', []);
        // if (!is_array($foodTypes)) {
        //     $foodTypes = [$foodTypes];
        // }

        $foodType = $request->input('food_type');

        // default Veg if not coming
        if (empty($foodType)) {
            $foodType = 'Veg';
        }

        $itemsQuery = CrItem::with('category','variations')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active');

        // CATEGORY FILTER
        if ($request->filled('category') && $request->category != 'all') {
            $itemsQuery->where('category_id', $request->category);
        }

        if ($search !== '') {
            $itemsQuery->where('item_name', 'like', '%' . $search . '%');
        }

        // if (!empty($foodTypes)) {
        //     $itemsQuery->whereIn('food_type', $foodTypes);
        // }

        $itemsQuery->where('food_type', $foodType);

        $suggestedQuery = CrItem::with('category','variations')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active');

        $data['items'] = $itemsQuery->orderBy('item_name', 'asc')->get();

        $data['suggested'] = (clone $suggestedQuery)->orderBy('price', 'desc')->get();

        $data['customers'] = CrCustomer::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'mobile_number']);

        $data['tables'] = CrTable::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Available')
            ->orderBy('table_name', 'asc')
            ->get();


        $data['food_types'] = CrItem::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->select('food_type', DB::raw('COUNT(*) as total'))
            ->groupBy('food_type')
            ->orderBy('food_type')
            ->get();

        $data['recent_orders'] = PosOrder::with('customer')
            ->where('tenant_id', $tenantId)
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

        $data['filters'] = [
            'q' => $search,
            'food_type' => $foodType,
        ];



        // ************home section dyanamic***********
        // ✅ Home Sections (Dynamic)
        $sections = CrHomeSection::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderBy('order_number', 'asc')
            ->get();

        $data['home_sections'] = [];

        foreach ($sections as $section) {

            $sectionItemsQuery = CrItem::with('category','variations')
                ->where('tenant_id', $tenantId)
                ->whereNull('deleted_at')
                ->where('status', 'Active')
                ->where('home_section_id', $section->id);

            // ✅ SAME FILTER APPLY (important)
            if ($request->filled('category') && $request->category != 'all') {
                $sectionItemsQuery->where('category_id', $request->category);
            }

            if ($search !== '') {
                $sectionItemsQuery->where('item_name', 'like', '%' . $search . '%');
            }

            $sectionItemsQuery->where('food_type', $foodType);

            $sectionItems = $sectionItemsQuery->get();

            // ✅ only push if data exist
            if ($sectionItems->count() > 0) {
                $data['home_sections'][] = [
                    'id' => $section->id,
                    'title' => $section->title,
                    'items' => $sectionItems
                ];
            }
        }

      
        return $data;
    }
    
}
