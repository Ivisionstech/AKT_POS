<?php
namespace App\Http\Controllers;

use App\CommissionProduct;
use App\CommissionProductImage;
use App\CommissionProductVideo;
use App\Product;
use App\Variation;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CommissionProductController extends Controller
{
    /* ───────────── INDEX ───────────── */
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

            if ($search) $query->where('products.name', 'like', "%{$search}%");
            if ($status !== null && $status !== '') $query->where('commission_products.is_active', $status);

            $items = $query->orderByDesc('commission_products.id')->limit($perPage)->get()->map(function ($row) {
                // Prefer first uploaded image; fallback to product.image
                $thumb = null;
                if ($row->images->count() > 0) {
                    $thumb = asset($row->images->first()->image_path);
                } elseif (!empty($row->product_image)) {
                    $thumb = asset('uploads/img/' . $row->product_image);
                }
                return [
                    'id'                 => $row->id,
                    'product_name'       => $row->product_name,
                    'commission_amount'  => $row->commission_amount,
                    'price'              => $row->price,
                    'is_active'          => (bool) $row->is_active,
                    'videos_count'       => $row->videos()->count(),
                    'images_count'       => $row->images()->count(),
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
                ->select('commission_products.*', 'products.name as product_name');

            if (request()->input('filter_status') !== null && request()->input('filter_status') !== '') {
                $query->where('commission_products.is_active', request()->input('filter_status'));
            }

            return DataTables::of($query)
                ->filter(function ($query) {
                    if ($s = request()->input('search_term')) {
                        $query->where('products.name', 'like', "%{$s}%");
                    }
                })
                ->editColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="label label-success">Active</span>'
                        : '<span class="label label-danger">Inactive</span>';
                })
                ->editColumn('commission_amount', function ($row) {
                    return number_format($row->commission_amount, 2);
                })
                ->editColumn('price', function ($row) {
                    return $row->price ? number_format($row->price, 2) : '—';
                })
                ->addColumn('videos_count', function ($row) {
                    return $row->videos()->count();
                })
                ->addColumn('images_count', function ($row) {
                    return $row->images()->count();
                })
                ->addColumn('action', function ($row) {
                    $view   = '<a href="' . action([CommissionProductController::class, 'show'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline" title="View"><i class="fas fa-eye"></i></a>';
                    $videos = '<a href="' . action([CommissionProductController::class, 'videos'], [$row->id]) . '" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-info"><i class="fas fa-video"></i> Media</a>';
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

    /* ───────────── CREATE ───────────── */
    public function create()
    {
        $business_id = request()->session()->get('user.business_id');
        $products = $this->productListWithPrice($business_id);
        return view('commission.products.create', compact('products'));
    }

    /* ───────────── STORE ───────────── */
    public function store(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');

        $request->validate([
            'product_id'         => 'required|integer',
            'commission_amount'  => 'required|numeric|min:0',
            'price'              => 'nullable|numeric|min:0',
            'images'             => 'nullable|array|max:5',
            'images.*'           => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'video_file'         => 'nullable|file|mimes:mp4,webm,mov,avi,mkv|max:51200',
            'video_url'          => 'nullable|url',
        ]);

        $cp = CommissionProduct::create([
            'business_id'        => $business_id,
            'product_id'         => $request->input('product_id'),
            'commission_amount'  => $request->input('commission_amount', 0),
            'price'              => $request->input('price'),
            'description'        => $request->input('description'),
            'is_active'          => $request->input('is_active', 1),
        ]);

        $this->saveImages($cp, $request);
        $this->saveVideo($cp, $request);

        return redirect()->action([CommissionProductController::class, 'index'])
            ->with('status', ['success' => 1, 'msg' => 'Commission product added.']);
    }

    /* ───────────── SHOW ───────────── */
    public function show($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $product = Product::find($cp->product_id);
        $videos  = $cp->videos()->orderByDesc('id')->get();
        $images  = $cp->images()->orderBy('id', 'asc')->get();

        $productImage = null;
        if ($images->count() > 0) {
            $productImage = asset($images->first()->image_path);
        } elseif ($product && !empty($product->image)) {
            $productImage = asset('uploads/img/' . $product->image);
        } else {
            $media = \App\Media::where('model_type', \App\Product::class)
                ->where('model_id', $product->id ?? 0)->first();
            if ($media && !empty($media->file_name)) {
                $productImage = asset('uploads/media/' . $media->file_name);
            }
        }

        return view('commission.products.show', compact('cp', 'product', 'videos', 'images', 'productImage'));
    }

    /* ───────────── EDIT ───────────── */
    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $products = $this->productListWithPrice($business_id);
        return view('commission.products.edit', compact('cp', 'products'));
    }

    /* ───────────── UPDATE ───────────── */
    public function update(Request $request, $id)
    {
        $business_id = $request->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);

        $request->validate([
            'product_id'         => 'required|integer',
            'commission_amount'  => 'required|numeric|min:0',
            'price'              => 'nullable|numeric|min:0',
            'images'             => 'nullable|array|max:5',
            'images.*'           => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'video_file'         => 'nullable|file|mimes:mp4,webm,mov,avi,mkv|max:51200',
            'video_url'          => 'nullable|url',
        ]);

        $cp->update([
            'product_id'         => $request->input('product_id'),
            'commission_amount'  => $request->input('commission_amount', 0),
            'price'              => $request->input('price'),
            'description'        => $request->input('description'),
            'is_active'          => $request->input('is_active', 1),
        ]);

        $this->saveImages($cp, $request);
        $this->saveVideo($cp, $request);

        return redirect()->action([CommissionProductController::class, 'index'])
            ->with('status', ['success' => 1, 'msg' => 'Commission product updated.']);
    }

    /* ───────────── DESTROY ───────────── */
    public function destroy($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $cp->videos()->delete();
        foreach ($cp->images as $img) {
            $full = public_path($img->image_path);
            if (file_exists($full)) @unlink($full);
        }
        $cp->images()->delete();
        $cp->delete();
        return ['success' => true, 'msg' => 'Product removed.'];
    }

    /* ───────────── MEDIA MANAGER ───────────── */
    public function videos($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $cp = CommissionProduct::where('business_id', $business_id)->findOrFail($id);
        $videos = $cp->videos()->orderByDesc('id')->get();
        $images = $cp->images()->orderBy('id', 'asc')->get();
        return view('commission.products.videos', compact('cp', 'videos', 'images'));
    }

    /* ───────────── STORE VIDEO ───────────── */
    public function storeVideo(Request $request, $id)
    {
        $cp = CommissionProduct::findOrFail($id);
        $this->saveVideo($cp, $request);
        return redirect()->action([CommissionProductController::class, 'videos'], [$id])
            ->with('status', ['success' => 1, 'msg' => 'Video added.']);
    }

    /* ───────────── DELETE VIDEO ───────────── */
    public function deleteVideo($video_id)
    {
        $video = CommissionProductVideo::findOrFail($video_id);
        $cp_id = $video->commission_product_id;
        $video->delete();
        return redirect()->action([CommissionProductController::class, 'videos'], [$cp_id])
            ->with('status', ['success' => 1, 'msg' => 'Video deleted.']);
    }

    /* ───────────── STORE IMAGES (from Video Manager) ───────────── */
    public function storeImages(Request $request, $id)
    {
        $cp = CommissionProduct::findOrFail($id);

        $request->validate([
            'images'   => 'required|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $this->saveImages($cp, $request);

        return redirect()->action([CommissionProductController::class, 'videos'], [$id])
            ->with('status', ['success' => 1, 'msg' => 'Images added.']);
    }

    /* ───────────── DELETE IMAGE ───────────── */
    public function deleteImage($image_id)
    {
        $img = CommissionProductImage::findOrFail($image_id);
        $cp_id = $img->commission_product_id;
        $full = public_path($img->image_path);
        if (file_exists($full)) @unlink($full);
        $img->delete();

        return redirect()->action([CommissionProductController::class, 'videos'], [$cp_id])
            ->with('status', ['success' => 1, 'msg' => 'Image deleted.']);
    }

    /* ───────────── AJAX PRICE ───────────── */
    public function getProductPrice($product_id)
    {
        $business_id = request()->session()->get('user.business_id');
        $product = Product::where('business_id', $business_id)->find($product_id);
        if (!$product) return response()->json(['price' => 0]);

        $variation = Variation::where('product_id', $product_id)->orderBy('id', 'asc')->first();
        $price = $variation ? $variation->default_sell_price : 0;

        return response()->json([
            'price'      => number_format((float) $price, 2, '.', ''),
            'product_id' => $product->id,
            'name'       => $product->name,
        ]);
    }

    /* ───────────── HELPERS ───────────── */
    private function productListWithPrice($business_id)
    {
        return Product::where('business_id', $business_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(function ($p) {
                $variation = Variation::where('product_id', $p->id)->orderBy('id', 'asc')->first();
                return [
                    'id'    => $p->id,
                    'name'  => $p->name,
                    'price' => $variation ? (float) $variation->default_sell_price : 0.0,
                ];
            })
            ->toArray();
    }

    private function saveImages($cp, Request $request)
    {
        if (!$request->hasFile('images')) return;

        $uploadDir = public_path('uploads/commission_products');
        if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($request->file('images') as $file) {
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);

            $cp->images()->create([
                'image_path' => 'uploads/commission_products/' . $filename,
            ]);
        }
    }

    private function saveVideo($cp, Request $request)
    {
        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $uploadDir = public_path('uploads/commission_videos');
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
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