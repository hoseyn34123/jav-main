<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Library\MakeTree;
use App\Models\Language;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Models\Specification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        $list = $query->orderBy("id", "desc")->paginate(10)->appends(request()->query());
        return view('admin.product.index', compact('list'));
    }

    public function add($lang_url)
    {
        $lang = Language::where("en_name", $lang_url)->firstOrFail();
        $product_categories = ProductCategory::orderBy("id", "desc")->get()->toArray();
        if (!empty($product_categories)) {
            MakeTree::getData($product_categories);
            $product_categories = MakeTree::GenerateArray(array('separator' => ' -- '), 0, 'default_title');
        }
        return view('admin.product.add', compact("lang", 'product_categories'));
    }

    public function create($lang_url, ProductRequest $request)
    {
        $lang = Language::where("en_name", $lang_url)->firstOrFail();
        $input = $request->only('url', 'category_id');
        $input['status'] = $request->has('status') ? 'published' : 'draft';
        $item = Product::create($input);
        $item->setTextFieldForLanguage($request->only([
            "title", "title_seo", "description", "description_seo"
        ]), $lang->id);
        return redirect()->route('admin.product.index')
            ->with('success', 'محصول مورد نظر با موفقیت افزوده شد');
    }

    public function edit($lang_url, $id)
    {
        $lang = Language::where("en_name", $lang_url)->firstOrFail();
        $data = Product::findOrFail($id);
        $product_categories = ProductCategory::orderBy("id", "desc")->get()->toArray();
        if (!empty($product_categories)) {
            MakeTree::getData($product_categories);
            $product_categories = MakeTree::GenerateArray(array('separator' => ' -- '), 0, 'default_title');
        }
        return view('admin.product.edit', compact('data', 'lang', 'product_categories'));
    }

    public function update($lang_url, $id, ProductRequest $request)
    {
        $lang = Language::where("en_name", $lang_url)->firstOrFail();
        $data = Product::findOrFail($id);
        $input = $request->only('url', 'category_id');
        $input['status'] = $request->has('status') ? 'published' : 'draft';
        $data->update($input);
        $data->setTextFieldForLanguage($request->only([
            "title", "title_seo", "description", "description_seo"
        ]), $lang->id);
        return redirect()->route('admin.product.index')
            ->with('success', 'محصول مورد نظر با موفقیت ویرایش شد');
    }

    public function delete($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'محصول مورد نظر با موفقیت حذف شد');
    }

    public function variantsPage($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('admin.product.variants', compact('product'));
    }

    public function apiVariantsList($product_id)
    {
        $defaultLang = Language::where("default", 1)->first();
        $list = ProductVariant::where("product_id", $product_id)
            ->orderBy("sort")->orderBy("id", "desc")->get()->map(function ($variant) use ($defaultLang) {
                $specs = $variant->specifications()->get()->map(function ($spec) use ($defaultLang) {
                    $group = Specification::find($spec->parent_id);
                    return [
                        'id' => $spec->id,
                        'title' => $spec->getTextByLanguage('title', $defaultLang->id),
                        'group_title' => $group ? $group->getTextByLanguage('title', $defaultLang->id) : '',
                    ];
                });
                return [
                    'id' => $variant->id,
                    'sku' => $variant->sku,
                    'price' => $variant->price,
                    'stock_count' => $variant->stock_count,
                    'sort' => $variant->sort,
                    'status' => $variant->status,
                    'specifications' => $specs,
                    'spec_ids' => $specs->pluck('id'),
                ];
            });
        return response()->json($list);
    }

    public function apiVariantSpecs($product_id)
    {
        $defaultLang = Language::where("default", 1)->first();
        $product = Product::findOrFail($product_id);
        $groups = $product->specGroups()->get();
        $result = [];
        foreach ($groups as $group) {
            $valueIds = DB::table('product_spec_options')
                ->where('product_id', $product_id)
                ->where('specification_id', $group->id)
                ->pluck('option_specification_id');
            $values = Specification::whereIn('id', $valueIds)->get()->map(function ($spec) use ($defaultLang) {
                return [
                    'id' => $spec->id,
                    'title' => $spec->getTextByLanguage('title', $defaultLang->id),
                ];
            });
            $result[] = [
                'group_id' => $group->id,
                'group_title' => $group->getTextByLanguage('title', $defaultLang->id),
                'values' => $values,
            ];
        }
        return response()->json($result);
    }

    public function apiVariantsCreate($product_id, Request $request)
    {
        $request->validate([
            'price' => 'required|numeric|min:0',
            'stock_count' => 'nullable|integer|min:0',
            'sku' => 'nullable|string|max:255',
            'specification_ids' => 'nullable|array',
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product_id,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock_count' => $request->stock_count ?? 0,
            'sort' => 0,
            'status' => 'active',
        ]);
        if ($request->specification_ids) {
            $variant->specifications()->sync($request->specification_ids);
        }
        return response()->json(['success' => true]);
    }

    public function apiVariantsUpdate($id, Request $request)
    {
        $variant = ProductVariant::findOrFail($id);
        $request->validate([
            'price' => 'required|numeric|min:0',
            'stock_count' => 'nullable|integer|min:0',
            'sku' => 'nullable|string|max:255',
            'specification_ids' => 'nullable|array',
        ]);
        $variant->update([
            'sku' => $request->sku,
            'price' => $request->price,
            'stock_count' => $request->stock_count ?? 0,
        ]);
        if ($request->specification_ids !== null) {
            $variant->specifications()->sync($request->specification_ids);
        }
        return response()->json(['success' => true]);
    }

    public function apiVariantsDelete($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $variant->specifications()->detach();
        $variant->delete();
        return response()->json(['success' => true]);
    }
}
