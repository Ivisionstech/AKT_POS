<?php

namespace App\Http\Controllers;

use App\Commission;
use App\Contact;
use App\Transaction;
use App\User;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CommissionController extends Controller
{
    protected $transactionUtil;

    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    /**
     * Display a listing of the commissions.
     */
    public function index()
    {
        if (!auth()->user()->can('commission.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        // Fixed: use username instead of accessor full_name to prevent SQL error
        $users = User::where('business_id', $business_id)
                     ->pluck('username', 'id');

        $contacts = Contact::where('business_id', $business_id)
                           ->pluck('name', 'id');

        if (request()->ajax()) {
            $query = Commission::where('commissions.business_id', $business_id)
                ->leftJoin('users', 'users.id', '=', 'commissions.user_id')
                ->leftJoin('contacts', 'contacts.id', '=', 'commissions.contact_id')
                ->leftJoin('transactions', 'transactions.id', '=', 'commissions.transaction_id')
                ->select(
                    'commissions.id',
                    'commissions.amount',
                    'commissions.commission_type',
                    'commissions.commission_value',
                    'commissions.note',
                    'commissions.created_at',
                    'users.username as user_name',
                    'contacts.name as contact_name',
                    'transactions.invoice_no'
                );

            return Datatables::of($query)
                ->editColumn('amount', function ($row) {
                    return $this->transactionUtil->num_f($row->amount, true);
                })
                ->editColumn('commission_value', function ($row) {
                    return $row->commission_type === 'percent'
                        ? $row->commission_value . '%'
                        : $this->transactionUtil->num_f($row->commission_value, true);
                })
                ->editColumn('created_at', '{{ @format_datetime($created_at) }}')
                ->addColumn('action', function ($row) {
                    $html = '<button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-error delete_commission" data-href="' . action([CommissionController::class, 'destroy'], [$row->id]) . '"><i class="fas fa-trash"></i></button>';
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('commission.index', compact('users', 'contacts'));
    }

    /**
     * Show the form for creating a new commission.
     */
    public function create()
    {
        if (!auth()->user()->can('commission.create')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $users = User::where('business_id', $business_id)->pluck('username', 'id');
        $contacts = Contact::where('business_id', $business_id)->pluck('name', 'id');

        return view('commission.create', compact('users', 'contacts'));
    }

    /**
     * Store a newly created commission.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('commission.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = $request->session()->get('user.business_id');

            Commission::create([
                'business_id'      => $business_id,
                'user_id'          => $request->input('user_id'),
                'contact_id'       => $request->input('contact_id'),
                'transaction_id'   => $request->input('transaction_id'),
                'amount'           => $this->transactionUtil->num_uf($request->input('amount', 0)),
                'commission_type'  => $request->input('commission_type', 'percent'),
                'commission_value' => $this->transactionUtil->num_uf($request->input('commission_value', 0)),
                'note'             => $request->input('note'),
            ]);

            return [
                'success' => true,
                'msg'     => __('messages.added_success'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            return [
                'success' => false,
                'msg'     => __('messages.something_went_wrong'),
            ];
        }
    }

    /**
     * Display the specified commission.
     */
    public function show($id)
    {
        if (!auth()->user()->can('commission.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $commission = Commission::where('business_id', $business_id)->findOrFail($id);

        return view('commission.show', compact('commission'));
    }

    /**
     * Show the form for editing the specified commission.
     */
    public function edit($id)
    {
        if (!auth()->user()->can('commission.update')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $commission = Commission::where('business_id', $business_id)->findOrFail($id);

        $users = User::where('business_id', $business_id)->pluck('username', 'id');
        $contacts = Contact::where('business_id', $business_id)->pluck('name', 'id');

        return view('commission.edit', compact('commission', 'users', 'contacts'));
    }

    /**
     * Update the specified commission.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('commission.update')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = $request->session()->get('user.business_id');
            $commission = Commission::where('business_id', $business_id)->findOrFail($id);

            $commission->update([
                'user_id'          => $request->input('user_id'),
                'contact_id'       => $request->input('contact_id'),
                'transaction_id'   => $request->input('transaction_id'),
                'amount'           => $this->transactionUtil->num_uf($request->input('amount', 0)),
                'commission_type'  => $request->input('commission_type', 'percent'),
                'commission_value' => $this->transactionUtil->num_uf($request->input('commission_value', 0)),
                'note'             => $request->input('note'),
            ]);

            return [
                'success' => true,
                'msg'     => __('messages.updated_success'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            return [
                'success' => false,
                'msg'     => __('messages.something_went_wrong'),
            ];
        }
    }

    /**
     * Remove the specified commission.
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('commission.delete')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = request()->session()->get('user.business_id');
            $commission = Commission::where('business_id', $business_id)->findOrFail($id);
            $commission->delete();

            return [
                'success' => true,
                'msg'     => __('messages.deleted_success'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            return [
                'success' => false,
                'msg'     => __('messages.something_went_wrong'),
            ];
        }
    }
}