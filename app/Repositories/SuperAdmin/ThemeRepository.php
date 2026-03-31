<?php

namespace App\Repositories\SuperAdmin;
use Illuminate\Support\Facades\Auth;
use App\Models\Theme;
use Illuminate\Http\Request;


class ThemeRepository implements ThemeRepositoryInterface
{

    public function index(Request $request)
    {
        // echo"<pre>"; print_r($request->all()); die;
        return Theme::orderBy('created_at', 'desc')->get();
    }

    public function store(Request $request)
    {
        // echo"<pre>"; print_r($request->theme_type); die;
        $data = $request->validate([
            'name' => 'required|unique:themes,name',
            'theme_type' => 'required|in:qrmenu,webapp,generalmenu',
            'status' => 'in:active,inactive',
        ]);
        

        $data = [];
        $data['name'] = $request->name;
        $data['theme_type'] = $request->theme_type;
        $data['status'] = $request->status;
       

        $data['updated_by_id'] = auth()->id();
        $data['updated_by_name'] = auth()->user()->name ?? null;
        $data['updated_by_role_id'] = auth()->user()->role_id ?? null;
 
         $theme = Theme::create($data);

        return response()->json([
            'message' => 'Theme created successfully',
            'data' => $theme
        ]);
    }

    public function update(Request $request, int $id)
    {
        $theme = Theme::findOrFail($id);

        $data = $request->validate([
            'name' => "required|unique:themes,name,$id",
            'theme_type' => 'required|in:qrmenu,webapp,generalmenu',
            'status' => 'in:active,inactive',
        ]);

        $data['updated_by_id'] = auth()->id();
        $data['updated_by_name'] = auth()->user()->name ?? null;
        $data['updated_by_role_id'] = auth()->user()->role_id ?? null;


        $theme->update($data);

        // Instead of returning JSON, just return the updated model or true
        return $theme;
    }

    public function edit($id)
    {
        return Theme::findOrFail($id);
    }
}