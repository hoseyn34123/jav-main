<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Library\MakeTree;
use App\Models\BaseProduct;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductComment;
use App\Models\SizeModel;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function show($id, $title = null)
    {
        $pro = Product::findOrFail($id);
        $base_product = $pro->base_product;
        $images = [];
        $products = Product::where("base_product_id", $pro->base_product->id)->select("id", 'price', 'discounted_price','color_id', 'size_id','title')->get();

        $sizes = $pro->base_product->size_model->size;
        $colors = Color::whereIn('id', $pro->base_product->products()->pluck('color_id'))->get();
        foreach ($pro->base_product->images ?? [] as $key => $image) {
            $images[$image->color_id][] = $image->src;
        }
        return view("site.product.show", compact('pro', 'base_product', 'images', 'products', 'sizes', 'colors'));
    }
    public function list()
    {
        $categories = ProductCategory::orderBy('id','desc')->get()->toArray();
        if (!empty($categories)) {
            MakeTree::getData($categories);
            $categories = MakeTree::GenerateArray();
        }
        // دریافت لیست مدل‌های سایز
        $sizeModels = SizeModel::all(); // یا می‌توانید از یک کوئری خاص استفاده کنید
        $colors = Color::all(); // یا می‌توانید از یک کوئری خاص استفاده کنید

        return view("site.product.list",compact('sizeModels','categories','colors'));
    }
    public function category($url)
    {
        $cat = ProductCategory::where("url",$url)->firstOrFail();
        $categories = ProductCategory::orderBy('id','desc')->get()->toArray();
        if (!empty($categories)) {
            MakeTree::getData($categories);
            $categories = MakeTree::GenerateArray();
        }
        // دریافت لیست مدل‌های سایز
        $sizeModels = SizeModel::all(); // یا می‌توانید از یک کوئری خاص استفاده کنید
        $colors = Color::all(); // یا می‌توانید از یک کوئری خاص استفاده کنید

        return view("site.product.category",compact('cat','sizeModels','categories','colors'));
    }
    public function api_search(Request $request)
    {
        $query = Product::query();

        if ($request->has('title') && !empty($request->title)) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->has('categoryIds') && !empty($request->categoryIds)) {
            $query->whereHas('base_product.category', function ($q) use ($request) {
                $q->whereIn('id', $request->categoryIds);
            });
        }
        if ($request->has('sizeIds') && !empty($request->sizeIds)) {
            $query->whereIn('size_id',$request->sizeIds);
        }
        if ($request->has('colorIds') && !empty($request->colorIds)) {
            $query->whereIn('color_id',$request->colorIds);
        }
        if ($request->has('hasStock') && !empty($request->hasStock)) {
            $query->InStock();
        }

        $sortField = @(explode('|', $request->input('sort','created_at|desc')))[0];
        $sortOrder = @(explode('|', $request->input('sort','created_at|desc')))[1];

        switch ($request->input('sort')) {
            case 'created_at|desc':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'price|asc':
                $query->orderByRaw('COALESCE(discounted_price, price) ASC');
                break;
            case 'price|desc':
                $query->orderByRaw('COALESCE(discounted_price, price) DESC');
                break;
            case 'discount|desc':
                $query->orderByRaw('((price - COALESCE(discounted_price, price)) / price) DESC');
                break;
            default:
            $query->orderBy($sortField, $sortOrder);
                break;
        }

        $products = $query->with(['base_product.category', 'base_product.size_model'])->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => $products,
            'message' => 'Products retrieved successfully'
        ], 200);
    }
    public function comments(BaseProduct $baseProduct)
    {
        // فقط کامنت‌های تایید شده (approved)
        $comments = $baseProduct->comments()->where('status', 'approved')->with(['user:id,name'])->latest()->paginate(5);

        return response()->json($comments);
    }
    // ذخیره کامنت جدید
    public function commentAdd(Request $request, BaseProduct $baseProduct)
    {
        $request->validate([
            'comment' => 'required|string',
            'rate' => 'nullable|min:1|max:5',
            'recommended' => 'nullable|boolean',
        ]);

        $comment = new ProductComment();
        $comment->comment = $request->comment;
        $comment->rate = $request->rate;
        $comment->recommended = $request->recommended;
        $comment->status = 'pending'; // اول همه کامنت‌ها pending هستند
        $comment->base_product_id = $baseProduct->id;
        $comment->user_id = \Auth::id(); // حتما باید لاگین باشه

        $comment->save();

        return response()->json(['message' => 'نظر شما با موفقیت ثبت شد و پس از تایید نمایش داده می‌شود.']);
    }
}
