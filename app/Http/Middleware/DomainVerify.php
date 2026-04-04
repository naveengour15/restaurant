<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Crypt;

class DomainVerify
{
    public function handle(Request $request, Closure $next): Response
    {
        $qrmenu = $generalmenu = $tableId = $tenantId = $slug = null;

        // $data = [
        //     'slug' => 'sparshpalaza',
        //     'menu' => 'qrmenu', 
        //     'table_id' => 1
        // ];
 
        // $data = [
        //             'slug' => 'sparshpalaza',
        //             'menu' =>  'generalmenu' ,
        //         ];
 
        // $encrypted = Crypt::encryptString(json_encode($data));
        // $url = url('/?data=' . urlencode($encrypted));
        // print_R($url);die;

        /** =============================
         * 1. HANDLE ENCRYPTED DATA
         * ============================= */
        if ($request->has('data')) {
            try {
                $decrypted = json_decode(
                    Crypt::decryptString($request->query('data')),
                    true
                );

                $slug    = $decrypted['slug'] ?? null;
                $menu    = $decrypted['menu'] ?? null;
                $tableId = $decrypted['table_id'] ?? null;

                if ($menu === 'qrmenu') {
                    $qrmenu = $menu;
                } elseif ($menu === 'generalmenu') {
                    $generalmenu = $menu;
                }
            } catch (\Exception $e) {
                abort(400, 'Invalid encrypted data');
            }
        } else {
            $tenantId = $request->input('tenant_id');
            $slug     = $request->input('tenant');
            $tableId  = $request->input('table_id');
        }

        /** =============================
         * 2. RESOLVE TENANT
         * ============================= */
        $tenant = $this->resolveTenant($tenantId, $slug, $request);

        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $tenantId = $tenant->id;

        /** =============================
         * 3. MENU HANDLING
         * ============================= */
        if ($request->has('qrmenu')) {
            $qrmenu = $tenant->qr_theme;
        }

        if ($request->has('generalmenu')) {
            $generalmenu = $tenant->menu_theme;
        }

        /** =============================
         * 4. STORE IN SESSION
         * ============================= */
        session()->put([
            'tenant_id'   => $tenantId,
            'table_id'    => $tableId,
            'qrmenu'      => $qrmenu,
            'generalmenu' => $generalmenu,
        ]);

        /** =============================
         * 5. FALLBACK FROM SESSION
         * ============================= */
        $tenantId   = $tenantId ?? session('tenant_id');
        $tableId    = $tableId ?? session('table_id');
        $qrmenu     = $qrmenu ?? session('qrmenu');
        $generalmenu = $generalmenu ?? session('generalmenu');

        /** =============================
         * 6. MERGE INTO REQUEST
         * ============================= */
        $request->merge([
            'tenant'      => $tenant,
            'tenant_id'   => $tenantId,
            'table_id'    => $tableId,
            'qrmenu'      => $qrmenu,
            'generalmenu' => $generalmenu,
        ]);

        $request->attributes->set('tenant', $tenant);

        /** =============================
         * 7. STORE STATUS CHECK
         * ============================= */
        if ($tenant->store_status === 'inactive') {
            return response()->view('expire_plan');
        }

        return $next($request);
    }

    /**
     * Resolve tenant from multiple sources
     */
    private function resolveTenant($tenantId, $slug, Request $request)
    {
        if (!empty($tenantId)) {
            return $this->getTenant('id', $tenantId);
        }

        if (!empty($slug)) {
            return $this->getTenant('slug', $slug);
        }

        // Resolve via subdomain
        $host = $request->getHost();
        $subdomain = explode('.', $host)[0];

        return Tenant::where(function ($query) use ($subdomain) {
                $query->where('sub_domain', $subdomain)
                      ->orWhere('domain', $subdomain);
            })
            ->where('status', 'active')
            ->where('store_status', 'active')
            ->first();
    }

    /**
     * Common tenant query
     */
    private function getTenant($column, $value)
    {
        return Tenant::where($column, $value)
            ->where('status', 'active')
            ->where('store_status', 'active')
            ->first();
    }
}