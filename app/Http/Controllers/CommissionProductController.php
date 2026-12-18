<?php
namespace App\Http\Controllers;

use App\CommissionProduct;
use App\CommissionProductVideo;
use App\Product;
use App\Variation;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CommissionProductController extends Controller
{
    /**
     * List (Row DataTable or Grid JSON)
     */
    public function index()
    {
        $business_id = request()->session()->get('user.business_id');

        // ── GRID MODE ──
        if (request()->input('grid') == 1) {
            $perPage = (int) request()->input('per_page', 25);
            $search  = request()->input('search_term');
            $status  = request()->input('filter_status');

            $query = CommissionProduct::where('commission_products.business_id', $business_id)
                ->leftJoin('products', 'products.id', '=', 'commission_products.product_id')
                ->select(
                    'commission_products.*',
                    'products.name as product_name',
                    'products.image as product_image'
                );

            if ($search) {
                $query->where('products.name', 'like', "%{$search}%");
            }
            if ($status !== null && $status !== '') {
                $query->where('commission_products.is_active', $status);
            }

            $items = $query->orderByDesc('commission_products.id')
                ->limit($perPage)
                ->get()
                ->map(function ($row) {
                    $thumb = null;
                    if (!empty($row->product_image)) {
                        $thumb = asset('uploads/img/' . $row->product_image);
                    }
                    return [
                        'id'                 => $row->id,
                        'product_name'       => $row->product_name,
                        'commission_percent' => $row->commission_percent,
                        'price'              => $row->price,
                        'is_active'          => (bool) $row->is_active,
                        'videos_count'       => $row->videos()->count(),
                        'thumb_url'          => $thumb,
                        'view_url'           => action([CommissionProductController::class, 'show'], [$row->id]),
                        'edit_url'           => action([CommissionProductController::class, 'edit'], [$row->id]),
                        'videos_url'         => action([CommissionProductController::class, 'videos'], [$row->id]),
                        'delete_url'         => action([CommissionProductController::class, 'destroy'], [$row->id]),
                    ];
                });

            return response()->json(['data' => $items]);
        }

        // ── ROW MODE ──
        if (request()->ajax()) {
            $query = CommissionProduct::where('commission_products.business_id', $business_id)
                ->leftJoin('products', 'products.id', '=', 'commission_products.product_id')
                ->select(
                    'commission_products.*',
                    'products.name as product_name'
                );

            if (request()->input('filter_status') !== null && request()->input('filter_status') !== '') {
                $query->where('commission_products.is_active', request()->input('filter_status'));
            }

            return DataTables::of($query)
                ->filter(function ($query) {
                    if ($search = request()->input('search_term')) {
                        $query->where('products.name', 'like', "%{$search}%");
                    }
                })
                ->editColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="label label-success">Active</span>'
                        : '<span class="label label-danger">Inactive</span>';
                })
                ->editColumn('commission_percent', function ($row) {
                    return number_format($row->commission_percent, 2) . ' %';
                })
                ->editColumn('price', function ($row) {
                    return $row->price ? number_format($row->price, 2) : '—';
                })
                ->addColumn('videos_count', function ($row) {
                    return $row->videos()->count();
                })
                ->addColumn('action', function ($row) {
                    $view   = '<a href="' . action([CommissionProductController::class, 'show'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline" title="View"><i class="fas fa-eye"></i></a>';
                    $videos = '<a href="' . action([CommissionProductController::class, 'videos'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-info"><i class="fas fa-video"></i> Videos</a>';
                    $edit   = '<a href="' . action([CommissionProductController::class, 'edit'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-primary"><i class="fas fa-edit"></i></a>';
                    $del    = '<button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-error delete_product" data-href="' . action([CommissionProductController::class, 'destroy'], [$row->id]) . '"><i class="fas fa-trash"></i></button>';
                    return $view . ' ' . $videos . ' ' . $edit . ' ' . $del;
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        $products = $this->productListWithPrice($business_id);

        return view('commission.products.index', compact('products'));
    }

    /**
     * Create form
     */
    public function create()
    {
        $business_id = request()->session()->get('user.business_id');
        $products = $this->productListWithPrice($business_id);

        return view('commission.products.create', compact('products'));
    }

    /**
     * Store new commission product
     */
    public function store(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');

        $request->validate([
            'product_id'         => 'required|integer',
            'commission_percent' => 'required|numeric|min:0|max:100',
            'video_file'         => 'nullable|file|mimes:mp4,webm,mov,avi,mkv|max:51200',
            'video_url'          => 'nullable|url',
        ]);

        $cp = CommissionProduct::create([
            'business_id'        => $business_id,
            'product_id'         => $request->input('product_id'),
            'commission_percent' => $request->input('commission_percent', 0),
            'price'              => $request->input('price'),
            'description'        => $request->input('description'),
            'is_active'          => $request->input('is_active', 1),
        ]);

        $this->saveVideo($cp, $request);

        return redirect()->action([CommissionProductController::class, 'index'])
            ->with('status', ['success' => 1, 'msg' => 'Commission product added.']);
    }

    /**
     * Show product details page (image, videos, details)
     */
    public function show($id)
    {
        $business_id = request()->session()->get('user.business_id');

        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $product = Product::find($cp->product_id);
        $videos = $cp->videos()->orderByDesc('id')->get();

        $productImage = null;
        if ($product && !empty($product->image)) {
            $productImage = asset('uploads/img/' . $product->image);
        } elseif ($product) {
            $media = \App\Media::where('model_type', \App\Product::class)
                ->where('model_id', $product->id)
                ->first();
            if ($media && !empty($media->file_name)) {
                $productImage = asset('uploads/media/' . $media->file_name);
            }
        }

        return view('commission.products.show', compact('cp', 'product', 'videos', 'productImage'));
    }

    /**
     * Edit form
     */
    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $products = $this->productListWithPrice($business_id);

        return view('commission.products.edit', compact('cp', 'products'));
    }

    /**
     * Update commission product
     */
    public function update(Request $request, $id)
    {
        $business_id = $request->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);

        $request->validate([
            'product_id'         => 'required|integer',
            'commission_percent' => 'required|numeric|min:0|max:100',
            'video_file'         => 'nullable|file|mimes:mp4,webm,mov,avi,mkv|max:51200',
            'video_url'          => 'nullable|url',
        ]);

        $cp->update([
            'product_id'         => $request->input('product_id'),
            'commission_percent' => $request->input('commission_percent', 0),
            'price'              => $request->input('price'),
            'description'        => $request->input('description'),
            'is_active'          => $request->input('is_active', 1),
        ]);

        $this->saveVideo($cp, $request);

        return redirect()->action([CommissionProductController::class, 'index'])
            ->with('status', ['success' => 1, 'msg' => 'Commission product updated.']);
    }

    /**
     * Delete
     */
    public function destroy($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $cp->videos()->delete();
        $cp->delete();

        return ['success' => true, 'msg' => 'Product removed.'];
    }

    /**
     * Videos management page for a product
     */
    public function videos($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $videos = $cp->videos()->get();

        return view('commission.products.videos', compact('cp', 'videos'));
    }

    /**
     * Store video for a product (URL or file)
     */
    public function storeVideo(Request $request, $id)
    {
        $cp = CommissionProduct::findOrFail($id);
        $this->saveVideo($cp, $request);

        return redirect()->action([CommissionProductController::class, 'videos'], [$id])
            ->with('status', ['success' => 1, 'msg' => 'Video added.']);
    }

    /**
     * Delete one video
     */
    public function deleteVideo($video_id)
    {
        $video = CommissionProductVideo::findOrFail($video_id);
        $cp_id = $video->commission_product_id;
        $video->delete();

        return redirect()->action([CommissionProductController::class, 'videos'], [$cp_id])
            ->with('status', ['success' => 1, 'msg' => 'Video deleted.']);
    }

    /**
     * AJAX: fetch price for a product
     */
    public function getProductPrice($product_id)
    {
        $business_id = request()->session()->get('user.business_id');

        $product = Product::where('business_id', $business_id)->find($product_id);
        if (!$product) {
            return response()->json(['price' => 0]);
        }

        $variation = Variation::where('product_id', $product_id)
            ->orderBy('id', 'asc')
            ->first();

        $price = $variation ? $variation->default_sell_price : 0;

        return response()->json([
            'price'      => number_format((float) $price, 2, '.', ''),
            'product_id' => $product->id,
            'name'       => $product->name,
        ]);
    }

    /**
     * Build product list with price for Select2
     */
    private function productListWithPrice($business_id)
    {
        return Product::where('business_id', $business_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(function ($p) {
                $variation = Variation::where('product_id', $p->id)
                    ->orderBy('id', 'asc')
                    ->first();

                return [
                    'id'    => $p->id,
                    'name'  => $p->name,
                    'price' => $variation ? (float) $variation->default_sell_price : 0.0,
                ];
            })
            ->toArray();
    }

    /**
     * Shared helper: save uploaded video file or URL
     */
    private function saveVideo($cp, Request $request)
    {
        if ($request->hasFile('video_file')) {
            $file      = $request->file('video_file');
            $filename  = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $uploadDir = public_path('uploads/commission_videos');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $file->move($uploadDir, $filename);

            $cp->videos()->create([
                'video_file' => 'uploads/commission_videos/' . $filename,
                'video_url'  => $request->input('video_url'),
                'title'      => $request->input('video_title') ?? 'Product Video',
            ]);
        } elseif ($request->input('video_url')) {
            $cp->videos()->create([
                'video_url' => $request->input('video_url'),
                'title'     => $request->input('video_title') ?? 'Product Video',
            ]);
        }
    }
}