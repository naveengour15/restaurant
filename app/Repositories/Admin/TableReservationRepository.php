<?php

namespace App\Repositories\Admin;
use App\Models\CrCustomer;
use App\Models\CrTable;
use App\Models\CrTableReservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TableReservationRepository implements TableReservationRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        $statusOptions = ['Booked', 'Cancelled', 'Completed'];

        $query = CrTableReservation::with(['customer', 'table', 'tenant'])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        if ($request->filled('status') && in_array($request->status, $statusOptions)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('notes', 'like', '%' . $search . '%')
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('mobile_number', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('table', function ($tableQuery) use ($search) {
                        $tableQuery->where('table_name', 'like', '%' . $search . '%');
                    });
            });
        }

        $sort = $request->get('sort', 'newest');

        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'reserve-asc') {
            $query->orderBy('reserve_datetime', 'asc');
        } elseif ($sort === 'reserve-desc') {
            $query->orderBy('reserve_datetime', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $sortLabels = [
            'newest' => 'Newest',
            'oldest' => 'Oldest',
            'reserve-desc' => 'Reservation Latest',
            'reserve-asc' => 'Reservation Oldest',
        ];

        $data = [
            'filters' => [
                'search' => $request->search,
                'status' => $request->status,
                'sort' => $sort,
            ],
            'sort_label' => $sortLabels[$sort] ?? 'Newest',
            'status_options' => $statusOptions,
            'list' => $query->get(),
            'customers' => CrCustomer::where('tenant_id', $tenantId)
                ->whereNull('deleted_at')
                ->orderBy('name', 'asc')
                ->get(['id', 'name', 'mobile_number']),
            'tables' => CrTable::where('tenant_id', $tenantId)
                ->whereNull('deleted_at')
                ->orderBy('table_name', 'asc')
                ->get(['id', 'table_name', 'table_capacity']),
        ];

        return $data;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:cr_customers,id',
            'table_id' => 'required|exists:cr_tables,id',
            'reserve_datetime' => 'required|date|after_or_equal:now',
            'no_of_guests' => 'required|integer|min:1',
            'advance_amount' => 'nullable|numeric',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        try {
            $reserveDatetime = Carbon::parse($request->reserve_datetime);

            // Extra safety: block past datetime
            if ($reserveDatetime->isPast()) {
                return [
                    'status' => 'error',
                    'msg' => 'You cannot select a past date & time for reservation.'
                ];
            }

        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'msg' => 'Reserve Date & Time is not valid.'
            ];
        }

        // 1-Hour Booking Validation
        $bookingExists = CrTableReservation::whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->where('table_id', $request->table_id)
            ->whereNotIn('status', ['Cancelled', 'Completed'])
            ->whereBetween('reserve_datetime', [
                $reserveDatetime->copy()->subHour(),
                $reserveDatetime->copy()->addHour()
            ])
            ->exists();

        if ($bookingExists) {
            return [
                'status' => 'error',
                'msg' => 'This table is already booked within 1 hour of the selected time. Please choose another time.'
            ];
        }

        // Format datetime
        $reserveDatetimeFormatted = $reserveDatetime->format('Y-m-d H:i:s');

        // Create Reservation
        $reservation = CrTableReservation::create([
            'tenant_id' => $tenantId,
            'customer_id' => $request->customer_id,
            'table_id' => $request->table_id,
            'reserve_datetime' => $reserveDatetimeFormatted,
            'no_of_guests' => $request->no_of_guests,
            'advance_amount' => $request->advance_amount,
            'status' => "Booked",
            'notes' => $request->notes,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        // Action Log
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_table_reservations',
            'table_id' => $reservation->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Table reservation saved successfully'
        ];
    }

    public function edit($id)
    {
        $reservation = CrTableReservation::with(['customer', 'table'])->find($id);

        if (!$reservation) {
            return [
                'status' => 'error',
                'msg' => 'Reservation not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => [
                'id' => $reservation->id,
                'customer_id' => $reservation->customer_id,
                'table_id' => $reservation->table_id,
                'reserve_datetime' => $reservation->reserve_datetime?->format('Y-m-d\TH:i'),
                'no_of_guests' => $reservation->no_of_guests,
                'advance_amount' => $reservation->advance_amount,
                'status' => $reservation->status,
                'notes' => $reservation->notes,
            ],
        ];
    }


    public function update(Request $request, $id)
    {
        $statusOptions = ['Booked', 'Cancelled', 'Completed'];

        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:cr_customers,id',
            'table_id' => 'required|exists:cr_tables,id',
            'reserve_datetime' => 'required|date',
            'no_of_guests' => 'required|integer|min:1',
            'advance_amount' => 'nullable|numeric',
            'status' => 'required|in:' . implode(',', $statusOptions),
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $reservation = CrTableReservation::find($id);

        if (!$reservation) {
            return [
                'status' => 'error',
                'msg' => 'Reservation not found'
            ];
        }

        try {
            $reserveDatetime = Carbon::parse($request->reserve_datetime);
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'msg' => 'Reserve Date & Time is not valid.'
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

     
        $bookingExists = CrTableReservation::whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->where('table_id', $request->table_id)
            ->where('id', '!=', $id) 
            ->where('status','Booked')
            ->whereBetween('reserve_datetime', [
                $reserveDatetime->copy()->subHour(),
                $reserveDatetime->copy()->addHour()
            ])
            ->first();

        if ($bookingExists) {
            return [
                'status' => 'error',
                'msg' => 'This table is already booked within 1 hour of the selected time. Please choose another time.'
            ];
        }

       

        // Format datetime
        $reserveDatetimeFormatted = $reserveDatetime->format('Y-m-d H:i:s');

        // Update Reservation
        $reservation->update([
            'tenant_id' => $tenantId,
            'customer_id' => $request->customer_id,
            'table_id' => $request->table_id,
            'reserve_datetime' => $reserveDatetimeFormatted,
            'no_of_guests' => $request->no_of_guests,
            'advance_amount' => $request->advance_amount,
            'status' => $request->status,
            'notes' => $request->notes,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        // Action Log
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_table_reservations',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Table reservation updated successfully'
        ];
    }

    public function destroy(Request $request, $id)
    {
        $reservation = CrTableReservation::find($id);

        if (!$reservation) {
            return [
                'status' => 'error',
                'msg' => 'Reservation not found'
            ];
        }

        $reservation->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_table_reservations',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Table reservation deleted successfully'
        ];
    }

    /**************************** END ****************************/ 
}
