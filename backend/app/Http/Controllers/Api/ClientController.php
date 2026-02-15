<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $showDeleted = (int)$request->query('show_deleted', 0);

        $q = Client::query();
        if (!$showDeleted) {
            $q->where('is_deleted', 0);
        }

        return $q->orderBy('client_name')->get();
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_deleted'] = 0;

        $row = Client::create($data);
        return response()->json($row);
    }

    public function update(Request $request, $id)
    {
        /** @var Client $row */
        $row = Client::findOrFail($id);

        $data = $this->validated($request);
        $row->fill($data)->save();

        return response()->json($row);
    }

    // soft delete
    public function destroy($id)
    {
        /** @var Client $row */
        $row = Client::findOrFail($id);
        $row->is_deleted = 1;
        $row->save();

        return response()->json(['ok' => true]);
    }

    // restore
    public function restore($id)
    {
        /** @var Client $row */
        $row = Client::findOrFail($id);
        $row->is_deleted = 0;
        $row->save();

        return response()->json(['ok' => true]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_name' => ['required', 'string', 'max:50'],

            // Sun=0..Sat=6
            'billing_week_startdate' => ['nullable', 'integer', 'min:0', 'max:6'],
            'days_to_pay' => ['nullable', 'integer', 'min:0', 'max:150'],
            'quickpay_cost_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],

            'bizdev_contact_id' => ['nullable', 'integer', 'min:1'],
            'billing_contact_id' => ['nullable', 'integer', 'min:1'],

            'id_drive' => ['nullable', 'string', 'max:40'],
            'usdot_number' => ['nullable', 'string', 'max:10'],
            'mailing_address' => ['nullable', 'string'],
            'billing_emails' => ['nullable', 'string', 'max:255'],

            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);
    }
}
