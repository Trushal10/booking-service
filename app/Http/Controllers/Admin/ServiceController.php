<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query()
            ->with('category:id,name');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('name', "%$search%")
                ->orwhereLike('price', "%$search%")
                ->orWhereRelation('category', 'name', 'Like', "%$search%")
                ->orWhereLike('status', $search == 'active' ? 1 : ($search === 'inactive' ? 0 : null));
        }

        $services = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/Service/Index', [
            'services' => $services,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();

        return Inertia::render('Admin/Service/Create', [
            'categories' => $categories,
        ]);
    }

    public function save(ServiceRequest $request)
    {
        $inputs = $request->validated();
        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'service');
        }
        service::query()->create($inputs);

        return redirect()->route('admin.services')->with('success', 'Service Created Successfully');
    }

    public function edit(service $service)
    {
        $categories = Category::where('status', 1)->get();

        return Inertia::render('Admin/Service/Create', [
            'service' => $service,
            'categories' => $categories,
        ]);
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $inputs = $request->validated();

        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'service', $service->image);
        }

        $service->update($inputs);

        return redirect()->route('admin.services')->with('success', 'Service Updated Successfully');
    }

    public function delete(Service $service)
    {
        try {
            if ($service->delete()) {
                CommonHelper::removeOldFile("public/service/$service->image");

                return redirect()->back()->with('success', 'Service Deleted Succefully');
            }
        } catch (\Exception $e) {
            $message = 'Something went wrong';
            if ($e->getCode() == 23000) {
                $message = 'Service associated with other records cannot be deleted';
            }

            return redirect()->back()->with('error', $message);
        }
    }
}
