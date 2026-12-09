<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('account.profile', [
            'user' => $user,
            'orderCount' => Order::where('email', $user->email)->count(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'address' => ['nullable', 'string', 'max:400'],
            'city' => ['nullable', 'string', 'max:80'],
            'postcode' => ['nullable', 'digits:4'],
            'avatar' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
            'postcode.digits' => 'A Bangladeshi postcode is 4 digits.',
            'avatar.max' => 'Keep the photo under 2 MB.',
            'avatar.image' => 'That file is not an image.',
            'avatar.mimes' => 'Use a JPG, PNG or WebP image.',
            'current_password.current_password' => 'That does not match your current password.',
        ]);

        $previousEmail = $user->email;
        $emailChanged = strcasecmp($data['email'], $previousEmail) !== 0;
        $removeAvatar = $request->boolean('remove_avatar');
        $newAvatar = $request->hasFile('avatar') ? $request->file('avatar')->store('avatars', 'public') : null;
        $oldAvatar = $user->avatar;

        try {
            DB::transaction(function () use ($user, $data, $emailChanged, $previousEmail, $newAvatar, $removeAvatar) {
                $user->name = $data['name'];
                $user->email = strtolower($data['email']);
                $user->phone = ($data['phone'] ?? null) ?: null;
                $user->address = ($data['address'] ?? null) ?: null;
                $user->city = ($data['city'] ?? null) ?: null;
                $user->postcode = ($data['postcode'] ?? null) ?: null;

                if ($newAvatar) {
                    $user->avatar = $newAvatar;
                } elseif ($removeAvatar) {
                    $user->avatar = null;
                }

                if (! empty($data['password'])) {
                    $user->password = bcrypt($data['password']);
                }

                $user->save();

                // orders are matched by email, so carry the history across a rename
                if ($emailChanged) {
                    Order::where('email', $previousEmail)->update(['email' => $user->email]);
                }
            });
        } catch (\Throwable $e) {
            // do not leave an orphan file behind if the row did not save
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }
            throw $e;
        }

        // the old photo is only removed once the new one is committed
        if ($oldAvatar && $oldAvatar !== $user->fresh()->avatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('account.profile')
            ->with('profile_saved', true);
    }
}
