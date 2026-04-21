<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateContactSettingRequest;
use App\Models\ContactSetting;
use Inertia\Inertia;
use Inertia\Response;

class ContactSettingController extends Controller
{
    public function edit(): Response
    {
        $contact = ContactSetting::query()->firstOrCreate(
            ['id' => 1],
            ['address' => ['ar' => '', 'en' => ''], 'email' => config('government.contact.email')]
        );

        return Inertia::render('Admin/Contact/Form', [
            'item' => [
                'address' => $contact->address,
                'phone' => $contact->phone,
                'email' => $contact->email,
                'map_url' => $contact->map_url,
                'secondary_map_url' => $contact->secondary_map_url,
                'social_links' => $contact->social_links ?? [],
            ],
        ]);
    }

    public function update(UpdateContactSettingRequest $request)
    {
        ContactSetting::query()->updateOrCreate(
            ['id' => 1],
            $request->safe()->all()
        );

        return redirect()->route('admin.contact.edit')->with('success', 'Contact settings updated successfully.');
    }
}
