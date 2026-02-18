<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\AlamatUser;
use App\Models\Penjualan;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('account.profile');
    }

    public function orders()
    {
        $orders = Penjualan::with('details')->where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('account.order-list', compact('orders'));
    }

    public function orderDetails($id)
    {
        $order = Penjualan::with(['details.productVariant.product', 'details.productVariant.variantImage', 'address', 'payment'])->where('user_id', Auth::id())->findOrFail($id);
        return view('account.order-details', compact('order'));
    }

    public function completeOrder($id)
    {
        $order = Penjualan::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status == 'shipped') {
            $order->status = 'completed';
            $order->save();
            return redirect()->back()->with('success', 'Pesanan telah diselesaikan.');
        }

        return redirect()->back()->with('error', 'Pesanan tidak dapat diselesaikan saat ini.');
    }

    public function alamat()
    {
        $addresses = AlamatUser::where('user_id', Auth::id())->get();
        return view('account.address.address', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'address_line' => 'required|string',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        // If it's the first address, make it primary
        if (AlamatUser::where('user_id', Auth::id())->count() == 0) {
            $data['is_primary'] = true;
        }

        AlamatUser::create($data);

        return redirect()->back()->with('success', 'Address added successfully.');
    }

    public function updateAddress(Request $request, $id)
    {
        $address = AlamatUser::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'address_line' => 'required|string',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
        ]);

        $address->update($request->all());

        return redirect()->back()->with('success', 'Address updated successfully.');
    }

    public function deleteAddress($id)
    {
        $address = AlamatUser::where('user_id', Auth::id())->findOrFail($id);
        $address->delete();

        return redirect()->back()->with('success', 'Address deleted successfully.');
    }

    public function setPrimaryAddress($id)
    {
        $address = AlamatUser::where('user_id', Auth::id())->findOrFail($id);

        // Unset other primary addresses
        AlamatUser::where('user_id', Auth::id())->update(['is_primary' => false]);

        $address->update(['is_primary' => true]);

        return redirect()->back()->with('success', 'Primary address updated successfully.');
    }

    public function setting()
    {
        return view('account.settings');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
}
