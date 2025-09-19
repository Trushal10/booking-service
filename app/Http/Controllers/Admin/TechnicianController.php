<?php

namespace App\Http\Controllers\Admin;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\TechnicianRequest;
use App\Models\Service;
use App\Models\TechnicianService;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TechnicianController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', 'technician');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('name', "%$search%")
                ->orwhereLike('email', "%$search%")
                ->orwhereLike('city', "%$search%")
                ->orwhereLike('phone', "%$search%")
                ->orWhereLike('status', $search == 'active' ? 1 : ($search === 'inactive' ? 0 : null));
        }

        $technicians = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/Technician/Index', [
            'technicians' => $technicians,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        $services = Service::where('status', 1)->get();
        $serviceOptions = [];
        foreach ($services as $key => $service) {
            $serviceOptions[$key]['label'] = $service->name;
            $serviceOptions[$key]['id'] = $service->id;
        }

        return Inertia::render('Admin/Technician/Create', [
            'services' => $serviceOptions,
        ]);
    }

    public function save(TechnicianRequest $request)
    {
        $inputs = $request->validated();
        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'technician');
        }
        $technicianService = [];
        foreach ($request->service_id as $serviceId) {
            $technicianService[] = [
                'service_id' => $serviceId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $technician = User::query()->create($inputs);
        $technician->technicianService()->createMany($technicianService);

        return redirect()->route('admin.technicians')->with('success', 'Technician Created Successfully');
    }

    public function edit(User $technician)
    {
        $services = Service::where('status', 1)->get();

        $selectedServices = $technician->technicianService()->pluck('service_id')->toArray();

        $serviceOptions = [];
        foreach ($services as $key => $service) {
            $serviceOptions[$key]['label'] = $service->name;
            $serviceOptions[$key]['id'] = $service->id;
        }

        $technician['service_id'] = $selectedServices;

        return Inertia::render('Admin/Technician/Create', [
            'services' => $serviceOptions,
            'technician' => $technician,
        ]);
    }

    public function update(TechnicianRequest $request, User $technician)
    {
        $inputs = $request->validated();
        $technicianService = $inputs['service_id'];
        unset($inputs['service_id']);
        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'technician', $technician->image);
        }
        $technician->update($inputs);
        TechnicianService::query()->where('technician_id', $technician->id)->delete();

        $technicianService = [];
        foreach ($request->service_id as $serviceId) {
            $technicianService[] = [
                'service_id' => $serviceId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $technician->technicianService()->createMany($technicianService);

        return redirect()->route('admin.technicians')->with('success', 'Technician Updated Successfully');
    }

    public function delete(User $technician)
    {
        try {
            if ($technician->delete()) {
                CommonHelper::removeOldFile("public/technician/$technician->image");
                TechnicianService::query()->where('technician_id', $technician->id)->delete();

                return redirect()->back()->with('success', 'Technician Deleted Succefully');
            }
        } catch (\Exception $e) {
            $message = 'Something went wrong';
            if ($e->getCode() == 23000) {
                $message = 'Technician associated with other records cannot be deleted';
            }

            return redirect()->back()->with('error', $message);
        }
    }
}
