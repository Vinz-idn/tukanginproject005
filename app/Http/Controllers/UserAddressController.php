<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserAddressRequest;
use App\Http\Requests\UpdateUserAddressRequest;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;

class UserAddressController extends Controller
{
    public function store(StoreUserAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (($validated['is_primary'] ?? false) || ! $user->addresses()->exists()) {
            $user->addresses()->update(['is_primary' => false]);
            $validated['is_primary'] = true;
        }

        $user->addresses()->create($validated);

        return redirect()->route('profile.edit')->with('status', 'Alamat berhasil ditambahkan.');
    }

    public function update(UpdateUserAddressRequest $request, UserAddress $userAddress): RedirectResponse
    {
        abort_unless($userAddress->user_id === $request->user()->id, 404);

        $validated = $request->validated();

        if ($validated['is_primary'] ?? false) {
            $request->user()->addresses()->update(['is_primary' => false]);
        }

        $userAddress->update($validated);

        return redirect()->route('profile.edit')->with('status', 'Alamat berhasil diperbarui.');
    }

    public function destroy(UserAddress $userAddress): RedirectResponse
    {
        abort_unless($userAddress->user_id === request()->user()->id, 404);

        $wasPrimary = $userAddress->is_primary;
        $user = request()->user();

        $userAddress->delete();

        if ($wasPrimary) {
            $user->addresses()->latest('id')->first()?->update(['is_primary' => true]);
        }

        return redirect()->route('profile.edit')->with('status', 'Alamat berhasil dihapus.');
    }
}
