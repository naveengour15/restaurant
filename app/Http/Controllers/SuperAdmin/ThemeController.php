<?php

namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\SuperAdmin\ThemeRepositoryInterface;

class ThemeController extends Controller
{
    protected $themeRepo;

    public function __construct(ThemeRepositoryInterface $themeRepo)
    {
        $this->themeRepo = $themeRepo;
    }

    public function index(Request $request)
    {
       $themes = $this->themeRepo->index($request);
        return view('superadmin.theme.index', compact('themes'));
    }

    public function store(Request $request)
    {
        return $this->themeRepo->store($request);
    }

    public function update(Request $request, $id)
    {
        // Call repository update
        $response = $this->themeRepo->update($request, $id);
        return redirect()->route('superadmin.theme.index')->with('success', 'Theme updated successfully.');
    }

    public function edit($id)
    {
        $theme = $this->themeRepo->edit($id);

        // Return the blade view with the theme data
        return view('superadmin.theme.edit', compact('theme'));
    }

}