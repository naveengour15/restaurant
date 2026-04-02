<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use Database\Factories\CityDataProvider;
use App\Repositories\Admin\CustomerRepositoryInterface;

class CustomerController extends Controller
{
    protected $customerRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function index(Request $request)
    {
        $data = $this->customerRepository->index($request);
        return view('admin.customers.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->customerRepository->store($request);
    }

    public function search(Request $request)
    {
        return response()->json($this->customerRepository->search($request));
    }

    public function edit($id)
    {
        return response()->json($this->customerRepository->edit($id));
    }

    public function update(Request $request,$id)
    {
        return $this->customerRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->customerRepository->destroy($request,$id);
    }

    public function getStates($country_id)
    {
        $states = State::where('country_id', $country_id)
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($states);
    }

    public function getCities($state_id)
    {
        $stateId = (int) $state_id;
        if ($stateId <= 0) {
            return response()->json([]);
        }

        $cities = City::where('state_id', $stateId)
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        // Fallback: if DB is partially seeded, backfill this state's cities from provider data.
        if ($cities->isEmpty()) {
            $seedCities = array_values(array_filter(
                CityDataProvider::data(),
                static fn ($row) => (int) ($row['state_id'] ?? 0) === $stateId
            ));

            if (!empty($seedCities)) {
                $now = now();
                foreach (array_chunk($seedCities, 500) as $chunk) {
                    $payload = array_map(static function ($row) use ($now) {
                        return [
                            'id' => (int) $row['id'],
                            'state_id' => (int) $row['state_id'],
                            'name' => $row['name'],
                            'status' => 'active',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }, $chunk);

                    City::upsert($payload, ['id'], ['state_id', 'name', 'status', 'updated_at']);
                }

                $cities = City::where('state_id', $stateId)
                    ->where('status', 'active')
                    ->orderBy('name', 'asc')
                    ->get(['id', 'name']);
            }
        }

        return response()->json($cities);
    }

    public function statusUpdate(Request $request, $id)
    {
        return $this->customerRepository->statusUpdate($request, $id);
    }

    /**************************** END ****************************/
}
