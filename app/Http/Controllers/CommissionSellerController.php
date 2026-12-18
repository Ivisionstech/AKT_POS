<?php
namespace App\Http\Controllers;

use App\CommissionSeller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CommissionSellerController extends Controller
{
    public function index()
    {
        $business_id = request()->session()->get('user.business_id');

        if (request()->ajax()) {
            $query = CommissionSeller::where('business_id', $business_id);

            return DataTables::of($query)
                ->editColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="label label-success">Active</span>'
                        : '<span class="label label-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $edit = '<a href="' . action([CommissionSellerController::class, 'edit'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-primary"><i class="fas fa-edit"></i></a>';
                    $del  = '<button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-error delete_seller" data-href="' . action([CommissionSellerController::class, 'destroy'], [$row->id]) . '"><i class="fas fa-trash"></i></button>';
                    return $edit . ' ' . $del;
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('commission.sellers.index');
    }

    public function create()
    {
        return view('commission.sellers.create');
    }

    public function store(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        CommissionSeller::create([
            'business_id' => $business_id,
            'user_id'     => $request->input('user_id'),
            'name'        => $request->input('name'),
            'phone'       => $request->input('phone'),
            'email'       => $request->input('email'),
            'is_active'   => $request->input('is_active', 1),
            'note'        => $request->input('note'),
        ]);

        return redirect()->action([CommissionSellerController::class, 'index'])
            ->with('status', ['success' => 1, 'msg' => 'Agent added successfully.']);
    }

    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $seller = CommissionSeller::where('business_id', $business_id)->findOrFail($id);
        return view('commission.sellers.edit', compact('seller'));
    }

    public function update(Request $request, $id)
    {
        $business_id = $request->session()->get('user.business_id');
        $seller = CommissionSeller::where('business_id', $business_id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $seller->update([
            'name'      => $request->input('name'),
            'phone'     => $request->input('phone'),
            'email'     => $request->input('email'),
            'is_active' => $request->input('is_active', 1),
            'note'      => $request->input('note'),
        ]);

        return redirect()->action([CommissionSellerController::class, 'index'])
            ->with('status', ['success' => 1, 'msg' => 'Agent updated successfully.']);
    }

    public function destroy($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $seller = CommissionSeller::where('business_id', $business_id)->findOrFail($id);
        $seller->products()->delete();
        $seller->delete();

        return ['success' => true, 'msg' => 'Agent deleted.'];
    }
}