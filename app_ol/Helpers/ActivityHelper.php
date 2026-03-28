<?php

namespace App\Helpers;

use Carbon\Carbon;
use App\Models\EcomActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityHelper
{
    public static function log($status='pending', $error=null)
    {
        $method = request()->method();
        $pageUrl = url()->current();
        $fullUrl = request()->fullUrl();
        $detail = null;
        $create = 0;
        if($fullUrl != $pageUrl) {
            $params = request()->query();
            unset($params['tenant']);
            $detail[] = $params;
            $create = 1;
        }
        
        return self::addLog($status, $create, $pageUrl, $method, $detail, $error);
    }


    public static function addLogFromAjax($status='pending',$request='', $error=null)
    {
        $create = 0;
        $detail = $pageUrl = $method = null;

        if(request()->data) {
            $params = request()->data;
            $pageUrl = $params['page_url'];   
            unset($params['page_url']);         
            $method = $params['method'];
            unset($params['method']);
            $detail[] = $params;
            $create = 1;
        }
        
        // CALL AS STATIC
        return self::addLog($status, $create, $pageUrl, $method, $detail, $error);
    }
     
    public static function addLog($status, $create, $pageUrl, $method, $detail, $error=null)
    {     
        $tenantId =  isset(request()->tenant) ? request()->tenant->id : null;
        $ipAddress = getHostByName(getHostName());
        $today = Carbon::today();
        $customer = Auth::guard('customer')->user();
        $customerId = ($customer) ? $customer->id : null;
        // Find existing log entry for today + same user/ip + same route
        $existing = '';
        $backStatus = 'error';
        if($create == 0) {
            $existing = EcomActivityLog::where('tenant_id', $tenantId)
                ->whereDate('created_at', $today)
                ->where('route', $pageUrl)
                ->where(function ($query) use ($ipAddress, $customerId) {
                    $query->where('ip_address', $ipAddress)
                        ->orWhere('customer_id', $customerId);
                })
                ->first();
        }
        
        if ($existing) {

            // increment counter
            $existing->increment('count');

            // update only time + details, not date
            $log = $existing->update([
                'method'        => $method,
                'detail'        => json_encode($detail),
                'error_message' => $error,
                'status'        => $status,
                'updated_at'    => now(),  // update time only
            ]);
            
            if($log) {
                $backStatus = 'success';
            }

        } else {

            // Create new daily log entry
            $log = EcomActivityLog::create([
                'tenant_id'     => $tenantId,
                'customer_id'   => $customerId,
                'route'         => $pageUrl,
                'method'        => $method,
                'ip_address'    => $ipAddress,
                'user_agent'    => request()->userAgent(),
                'detail'        => json_encode($detail),
                'error_message' => $error,
                'status'        => $status,
                'count'         => 1,
            ]);
            
            if($log) {
                $backStatus = 'success';
            }
        }
        return $backStatus;
    }

}
        
