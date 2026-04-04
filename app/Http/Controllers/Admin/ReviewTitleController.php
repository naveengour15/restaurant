<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\ReviewTitleRepositoryInterface;

class ReviewTitleController extends Controller
{
    protected $reviewTitleRepository;

    public function __construct(ReviewTitleRepositoryInterface $reviewTitleRepository)
    {
        // $this->middleware('check.permission:Review Titles,view')->only(['index']);   
        $this->reviewTitleRepository = $reviewTitleRepository;
    }

    public function index(Request $request)
    {
        $data = $this->reviewTitleRepository->index($request);
        return view('admin.review-titles.index', compact('data'));
    }

    public function store(Request $request)
    {
        $response = $this->reviewTitleRepository->store($request);

        if ($request->ajax()) {
            return response()->json($response);
        }

        // For non-AJAX requests, redirect with flash message
        if ($response['status'] === 'success') {
            return redirect()->route('admin.review-titles.index')->with('success', $response['msg']);
        } else {
            return redirect()->back()->with('error', $response['msg'])->withInput();
        }
    }

    public function edit($id)
    {
        $response = $this->reviewTitleRepository->edit($id);

        return response()->json($response);
    }

    public function update(Request $request,$id)
    {
        $response = $this->reviewTitleRepository->update($request,$id);

        if ($request->ajax()) {
            return response()->json($response);
        }

        // For non-AJAX requests, redirect with flash message
        if ($response['status'] === 'success') {
            return redirect()->route('admin.review-titles.index')->with('success', $response['msg']);
        } else {
            return redirect()->back()->with('error', $response['msg'])->withInput();
        }
    }

    public function destroy(Request $request,$id)
    {
        $response = $this->reviewTitleRepository->destroy($request,$id);

        if ($request->ajax()) {
            return response()->json($response);
        }

        // For non-AJAX requests, redirect with flash message
        if ($response['status'] === 'success') {
            return redirect()->route('admin.review-titles.index')->with('success', $response['msg']);
        } else {
            return redirect()->back()->with('error', $response['msg']);
        }
    }

    public function statusUpdate(Request $request, $id)
    {
        $details = $this->reviewTitleRepository->toggleStatus($id);

        if (!$details) {
            return back()->with('error', 'Review Title not found');
        }

        return back()->with('success', 'Status updated successfully');
    }
        
    /**************************** END ****************************/
}
