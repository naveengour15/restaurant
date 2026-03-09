<?php
 
namespace App\Repositories\Admin;
 
use App\Repositories\Admin\ActionLogRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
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


   
}