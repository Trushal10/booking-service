<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('name', "%$search%")
                ->orWhereLike('status', $search == 'active' ? 1 : ($search === 'inactive' ? 0 : null));
        }

        $categories = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/Category/Index', [
            'categories' => $categories,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Category/Create');
    }

    public function save(CategoryRequest $request)
    {
        $inputs = $request->validated();
        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'category');
        }
        if ($request->file('icon_img')) {
            $inputs['icon_img'] = CommonHelper::uploadFile($request->file('icon_img'), 'category');
        }
        Category::query()->create($inputs);

        return redirect()->route('admin.categories')->with('success', 'Category Created Successfully');
    }

    public function edit(Category $category)
    {
        return Inertia::render('Admin/Category/Create', [
            'category' => $category,
        ]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $inputs = $request->validated();

        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'category', $category->image);
        }
        if ($request->file('icon_img')) {
            $inputs['icon_img'] = CommonHelper::uploadFile($request->file('icon_img'), 'category', $category->icon_img);
        }

        $category->update($inputs);

        return redirect()->route('admin.categories')->with('success', 'Category Updated Successfully');
    }

    public function delete(Category $category)
    {
        try {
            if ($category->delete()) {
                CommonHelper::removeOldFile("public/category/$category->image");
                CommonHelper::removeOldFile("public/category/$category->icon_img");

                return redirect()->back()->with('success', 'Category Deleted Succefully');
            }
        } catch (\Exception $e) {
            $message = 'Something went wrong';
            if ($e->getCode() == 23000) {
                $message = 'Category associated with other records cannot be deleted';
            }

            return redirect()->back()->with('error', $message);
        }
    }
}
