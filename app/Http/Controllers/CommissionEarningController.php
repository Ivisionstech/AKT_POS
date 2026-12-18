<?php
namespace App\Http\Controllers;

use App\CommissionEarning;
use App\CommissionSeller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use DB;

class CommissionEarningController extends Controller
{
    /**
     * Overview page — list all agents with totals
     */
    public function index()
    {
        $business_id = request()->session()->get('user.business_id');

        if (request()->ajax()) {
            $query = CommissionSeller::where('commission_sellers.business_id', $business_id)
                ->leftJoin('commission_earnings as ce', function ($join) {
                    $join->on('ce.seller_id', '=', 'commission_sellers.id')
                         ->where('ce.status', '!=', 'cancelled');
                })
                ->select(
                    'commission_sellers.id',
                    'commission_sellers.name',
                    'commission_sellers.phone',
                    'commission_sellers.email',
                    'commission_sellers.commission_percent',
                    'commission_sellers.is_active',
                    DB::raw('COALESCE(SUM(ce.qty), 0) as total_qty'),
                    DB::raw('COALESCE(SUM(ce.sale_amount), 0) as total_sale'),
                    DB::raw('COALESCE(SUM(ce.commission_amount), 0) as total_commission'),
                    DB::raw("COALESCE(SUM(CASE WHEN ce.status='paid' THEN ce.commission_amount ELSE 0 END), 0) as paid"),
                    DB::raw("COALESCE(SUM(CASE WHEN ce.status='pending' THEN ce.commission_amount ELSE 0 END), 0) as pending")
                )
                ->groupBy(
                    'commission_sellers.id',
                    'commission_sellers.name',
                    'commission_sellers.phone',
                    'commission_sellers.email',
                    'commission_sellers.commission_percent',
                    'commission_sellers.is_active'
                );

            return DataTables::of($query)
                ->editColumn('commission_percent', function ($row) {
                    return number_format($row->commission_percent, 2) . ' %';
                })
                ->editColumn('total_sale', function ($row) {
                    return number_format($row->total_sale, 2);
                })
                ->editColumn('total_commission', function ($row) {
                    return number_format($row->total_commission, 2);
                })
                ->editColumn('paid', function ($row) {
                    return number_format($row->paid, 2);
                })
                ->editColumn('pending', function ($row) {
                    return number_format($row->pending, 2);
                })
                ->editColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="badge badge-blue">Active</span>'
                        : '<span class="badge badge-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . action([CommissionEarningController::class, 'showSeller'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-primary"><i class="fa fa-eye"></i> View Sales</a>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('commission.earnings.index');
    }

    /**
     * Per-seller detail — all sales + earnings for one agent
     */
    public function showSeller($seller_id)
    {
        $business_id = request()->session()->get('user.business_id');
        $seller = CommissionSeller::where('business_id', $business_id)->findOrFail($seller_id);

        if (request()->ajax()) {
            $query = CommissionEarning::where('commission_earnings.business_id', $business_id)
                ->where('commission_earnings.seller_id', $seller_id)
                ->leftJoin('products', 'products.id', '=', 'commission_earnings.product_id')
                ->leftJoin('variations', 'variations.id', '=', 'commission_earnings.variation_id')
                ->leftJoin('transactions', 'transactions.id', '=', 'commission_earnings.transaction_id')
                ->select(
                    'commission_earnings.*',
                    'products.name as product_name',
                    'variations.name as variation_name',
                    'transactions.invoice_no',
                    'transactions.transaction_date'
                )
                ->orderByDesc('commission_earnings.id');

            return DataTables::of($query)
                ->editColumn('transaction_date', function ($row) {
                    return $row->transaction_date ? date('Y-m-d', strtotime($row->transaction_date)) : '—';
                })
                ->editColumn('qty', function ($row) {
                    return number_format($row->qty, 2);
                })
                ->editColumn('unit_price', function ($row) {
                    return number_format($row->unit_price, 2);
                })
                ->editColumn('sale_amount', function ($row) {
                    return number_format($row->sale_amount, 2);
                })
                ->editColumn('commission_percent', function ($row) {
                    return number_format($row->commission_percent, 2) . ' %';
                })
                ->editColumn('commission_amount', function ($row) {
                    return number_format($row->commission_amount, 2);
                })
                ->editColumn('status', function ($row) {
                    if ($row->status === 'paid') {
                        return '<span class="badge badge-success">Paid</span>';
                    }
                    return '<span class="badge badge-warning">Pending</span>';
                })
                ->addColumn('toggle_paid', function ($row) {
                    if ($row->status === 'pending') {
                        return '<button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-primary mark_paid" data-href="' . action([CommissionEarningController::class, 'markPaid'], [$row->id]) . '"><i class="fa fa-check"></i> Mark Paid</button>';
                    }
                    return '<button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline mark_pending" data-href="' . action([CommissionEarningController::class, 'markPending'], [$row->id]) . '"><i class="fa fa-undo"></i> Mark Pending</button>';
                })
                ->rawColumns(['status', 'toggle_paid'])
                ->make(true);
        }

        $summary = CommissionEarning::where('business_id', $business_id)
            ->where('seller_id', $seller_id)
            ->select(
                DB::raw('COALESCE(SUM(qty),0) as total_qty'),
                DB::raw('COALESCE(SUM(sale_amount),0) as total_sale'),
                DB::raw('COALESCE(SUM(commission_amount),0) as total_commission'),
                DB::raw("COALESCE(SUM(CASE WHEN status='paid' THEN commission_amount ELSE 0 END),0) as paid"),
                DB::raw("COALESCE(SUM(CASE WHEN status='pending' THEN commission_amount ELSE 0 END),0) as pending")
            )->first();

        return view('commission.earnings.seller', compact('seller', 'summary'));
    }

    /**
     * Mark a single earning as paid
     */
    public function markPaid($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $earning = CommissionEarning::where('business_id', $business_id)->findOrFail($id);
        $earning->status = 'paid';
        $earning->paid_at = now();
        $earning->save();

        return ['success' => true, 'msg' => 'Marked as Paid'];
    }

    /**
     * Mark a single earning as pending
     */
    public function markPending($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $earning = CommissionEarning::where('business_id', $business_id)->findOrFail($id);
        $earning->status = 'pending';
        $earning->paid_at = null;
        $earning->save();

        return ['success' => true, 'msg' => 'Marked as Pending'];
    }

    /**
     * Mark ALL pending earnings of a seller as paid
     */
    public function markAllPaid($seller_id)
    {
        $business_id = request()->session()->get('user.business_id');
        CommissionEarning::where('business_id', $business_id)
            ->where('seller_id', $seller_id)
            ->where('status', 'pending')
            ->update(['status' => 'paid', 'paid_at' => now()]);

        return redirect()->action([CommissionEarningController::class, 'showSeller'], [$seller_id])
            ->with('status', ['success' => 1, 'msg' => 'All pending earnings marked as paid.']);
    }
}