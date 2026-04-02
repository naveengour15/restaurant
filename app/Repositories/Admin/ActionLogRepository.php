<?php
 
namespace App\Repositories\Admin;
 
use App\Repositories\Admin\ActionLogRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ActionLog;
 
class ActionLogRepository implements ActionLogRepositoryInterface
{
    public function storeActionLog(Request $request): ActionLog
    {
        DB::beginTransaction();
        try {
 
            $actionLogData = [
                'tenant_id'      => isset($request->tenant_id) ? $request->tenant_id : null,
                'table_name'      => isset($request->table_name) ? $request->table_name : null,
                'table_id'        => isset($request->table_id) ? $request->table_id : null,
                'detail'          => json_encode($request->all()),
                'action'          => isset($request->action) ? $request->action : null,
                'updated_by_id'   => isset($request->updated_by_id) ? $request->updated_by_id : null,
                'updated_by_name' => isset($request->updated_by_name) ? $request->updated_by_name : null,
                'updated_by_role_id' => isset($request->updated_by_role_id) ? $request->updated_by_role_id : null,
            ];
 
            $actionLog = ActionLog::create($actionLogData);
 
            if (!$actionLog) {
                throw new \Exception('Action log create failed');
            }
 
            DB::commit();
 
            return $actionLog;
        } catch (\Throwable $e) {
 
            DB::rollBack();
 
            Log::error('Action log create failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
 
            throw $e;
        }
    }

    public function storeFloorActionLog(Request $request): ActionLog
    {
        DB::beginTransaction();
        try {
            $actionLogData = [
                'tenant_id'      => isset($request->tenant_id) ? $request->tenant_id : null,
                'floor_name'      => isset($request->floor_name) ? $request->floor_name : null,
                'floor_id'        => isset($request->floor_id) ? $request->floor_id : null,
                'detail'          => json_encode($request->all()),
                'action'          => isset($request->action) ? $request->action : null,
                'updated_by_id'   => isset($request->updated_by_id) ? $request->updated_by_id : null,
                'updated_by_name' => isset($request->updated_by_name) ? $request->updated_by_name : null,
                'updated_by_role_id' => isset($request->updated_by_role_id) ? $request->updated_by_role_id : null,
            ];
 
            $actionLog = ActionLog::create($actionLogData);
 
            if (!$actionLog) {
                throw new \Exception('Action log create failed');
            }
 
            DB::commit();
 
            return $actionLog;
        } catch (\Throwable $e) {
 
            DB::rollBack();
 
            Log::error('Action log create failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
 
            throw $e;
        }
    }

    public function storeHomeBannerActionLog(Request $request): ActionLog
    {
        DB::beginTransaction();

        try {
            $actionLogData = [
                'tenant_id'        => $request->tenant_id ?? null,
                'home_banner_id'   => $request->home_banner_id ?? null,
                'name'             => $request->name ?? null,
                'action'           => $request->action ?? null, // e.g., 'create', 'update', 'delete'
                'detail'           => json_encode($request->all()), // store all request data
                'updated_by_id'    => $request->updated_by_id ?? null,
                'updated_by_name'  => $request->updated_by_name ?? null,
                'updated_by_role_id' => $request->updated_by_role_id ?? null,
            ];

            // Create the action log
            $actionLog = ActionLog::create($actionLogData);

            if (!$actionLog) {
                throw new \Exception('Failed to create Home Banner action log');
            }

            DB::commit();

            return $actionLog;
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Home Banner action log creation failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            throw $e;
        }
    }
<<<<<<< HEAD

        public function storeHomeSectionActionLog(Request $request): ActionLog
    {
        DB::beginTransaction();

        try {
            $actionLogData = [
                'tenant_id'        => $request->tenant_id ?? null,
                'home_section_id'  => $request->home_section_id ?? null,
                'name'             => $request->name ?? null,
                'action'           => $request->action ?? null, // e.g., 'create', 'update', 'delete'
                'detail'           => json_encode($request->all()), // store all request data
                'updated_by_id'    => $request->updated_by_id ?? null,
                'updated_by_name'  => $request->updated_by_name ?? null,
                'updated_by_role_id' => $request->updated_by_role_id ?? null,
            ];

            // Create the action log
            $actionLog = ActionLog::create($actionLogData);

            if (!$actionLog) {
                throw new \Exception('Failed to create Home Banner action log');
            }

            DB::commit();

            return $actionLog;
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Home Banner action log creation failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            throw $e;
        }
    }
=======
    /**************************** END ****************************/ 
>>>>>>> bfd04d9ece48f856ea041c7be3bcb9ab1a22c49e
}
   