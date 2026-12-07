<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function getAll($request)
    {
        $query = Subscription::with('subscriber');

        // фільтр по підписнику, якщо передали
        if ($request->has('subscriber_id')) {
            $query->where('subscriber_id', $request->subscriber_id);
        }

        return $query
            ->orderBy($request->get('sort_by', 'created_at'), $request->get('sort_dir', 'desc'))
            ->paginate($request->get('per_page', 15));
    }

    public function create($data)
    {
        return Subscription::create($data);
    }

    public function update($subscription, $data)
    {
        $subscription->update($data);
        return $subscription;
    }

    public function delete($subscription)
    {
        $subscription->delete();
    }
}