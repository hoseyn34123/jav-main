<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecificationRequest;
use App\Models\Language;
use App\Models\Specification;
use App\Models\Text;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecificationController extends Controller
{
    public function index(Request $request)
    {
        $list = Specification::whereNull("parent_id")->orderBy("sort")->orderBy("id","desc")->get();
        return view('admin.specification.index', compact('list'));
    }

    public function add()
    {
        return view('admin.specification.add',);
    }

    public function create(SpecificationRequest $request)
    {
        $item = Specification::create(array());

        foreach ($request->title ?? [] as $lang_en_name => $content) {
            $lang = Language::where("en_name", $lang_en_name)->first();
            if ($lang) {
                $item->setTextFieldForLanguage(['title' => $content], $lang->id);
            }
        }

        return redirect()->route('admin.specification.index')
            ->with('success', 'مشخصات مورد نظر با موفقیت افزوده شد');
    }

    public function edit($id)
    {
        $data = Specification::findOrFail($id);
        return view('admin.specification.edit', compact('data'));
    }

    public function update($id, SpecificationRequest $request)
    {
        $data = Specification::findOrFail($id);
        $data->update(array());

        foreach ($request->title ?? [] as $lang_en_name => $content) {
            $lang = Language::where("en_name", $lang_en_name)->first();
            if ($lang) {
                $data->setTextFieldForLanguage(['title' => $content], $lang->id);
            }
        }

        return redirect()->route('admin.specification.index')
            ->with('success', 'مشخصات مورد نظر با موفقیت ویرایش شد');
    }

    public function delete($id)
    {
        $item = Specification::findOrFail($id);
        Specification::whereIn("id", $item->children())->delete();

        return redirect()->back()->with('success', 'مشخصات مورد نظر با موفقیت حذف شد');
    }

    public function valuesPage($specification_id)
    {
        $specification = Specification::findOrFail($specification_id);
        return view('admin.specification.values', compact('specification'));
    }

    public function valuesList(Request $request)
    {
        $specId = $request->get('specification_id');
        if (!$specId) {
            return response()->json([]);
        }

        $search = $request->get('search');
        $query = Specification::where("parent_id", $specId);

        if ($search) {
            $ids = Text::where('field_name', 'title')
                ->where('content', 'like', "%$search%")
                ->where('morphable_type', Specification::class)
                ->pluck('morphable_id');
            $query->whereIn('id', $ids);
        }

        $list = $query->orderBy("sort")->orderBy("id","desc")->get()->map(function ($item) {
            $titles = [];
            foreach (Language::all() as $lang) {
                $titles[$lang->en_name] = $item->getTextByLanguage('title', $lang->id);
            }
            return [
                'id' => $item->id,
                'sort' => $item->sort,
                'titles' => $titles,
            ];
        });

        return response()->json($list);
    }

    public function valuesCreate(Request $request)
    {
        $request->validate([
            'specification_id' => 'required|integer|exists:specifications,id',
            'titles' => 'required|array',
        ]);

        if (!collect($request->titles)->filter()->count()) {
            return response()->json(['errors' => ['titles' => ['حداقل یک عنوان باید وارد شود']]], 422);
        }

        $item = Specification::create(['parent_id' => $request->specification_id]);

        foreach ($request->titles ?? [] as $lang_en_name => $content) {
            $lang = Language::where("en_name", $lang_en_name)->first();
            if ($lang) {
                $item->setTextFieldForLanguage(['title' => $content], $lang->id);
            }
        }

        return response()->json(['success' => true]);
    }

    public function valuesUpdate(Request $request, $id)
    {
        $data = Specification::findOrFail($id);

        foreach ($request->titles ?? [] as $lang_en_name => $content) {
            $lang = Language::where("en_name", $lang_en_name)->first();
            if ($lang) {
                $data->setTextFieldForLanguage(['title' => $content], $lang->id);
            }
        }

        return response()->json(['success' => true]);
    }

    public function valuesDelete($id)
    {
        $item = Specification::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true]);
    }

    public function sort(Request $request)
    {
        foreach ($request->all()['specificationIds'] ?? [] as $sort => $id) {
            $item = Specification::find($id);
            if ($item) {
                $item->update(['sort' => $sort]);
            }
        }
    }
}
