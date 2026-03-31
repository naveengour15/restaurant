<?php
 
namespace App\Repositories\Admin;
 
use App\Models\ActionLog;
use Illuminate\Http\Request;
 
interface ActionLogRepositoryInterface
{
    public function storeActionLog(Request $request): ActionLog;
    public function storeFloorActionLog(Request $request): ActionLog;
    public function storeHomeBannerActionLog(Request $request): ActionLog;
}
 