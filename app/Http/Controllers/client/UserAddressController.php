<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Http\Requests\client\UserAddressRequest;
use App\Models\UserAddress;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserAddressController extends Controller
{
    public function create($modal = 'no'): View
    {
        if ($modal == 'yes') {
            return view('client.address_create_frm');
        }

        return redirect()->back();
    }

    public function save(UserAddressRequest $request)
    {
        $inputs = $request->validated();
        $inputs['user_id'] = Auth::guard('web')->user()->id;
        $address = UserAddress::query()->create($inputs);
        if (! empty($address)) {
            return response()->json(['success' => true, 'message' => 'Address saved successfully'], 200);
        }

        return response()->json(['error' => true, 'message' => 'Failed to save address'], 400);
    }

    public function edit(UserAddress $address, $modal = 'no')
    {
        if ($modal == 'yes') {
            return view('client.address_create_frm', compact('address'));
        }

        return redirect()->back();
    }

    public function update($id, UserAddressRequest $request)
    {
        $inputs = $request->validated();
        $address = UserAddress::query()->where('id', $id)->first();
        if (! empty($address)) {
            $address->update($inputs);

            return response()->json(['success' => true, 'message' => 'Address updated successfully'], 200);
        }

        return response()->json(['error' => true, 'message' => 'Failed to update address'], 400);
    }

    public function delete($id)
    {
        $address = UserAddress::query()->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Address deleted successfully'], 200);
    }
}
