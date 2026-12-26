<?php

namespace App\Http\Controllers;

use App\Support\MaintenanceRequestData;


class MaintenanceRequestController
{
    // دالة خاصة لاسترجاع بيانات طلبات الصيانة
    private function getRequests()
    {
        return MaintenanceRequestData::all();
    }

    // عرض قائمة طلبات الصيانة
    public function index()
    {
        $requests = $this->getRequests();
        return view('requests.index', compact('requests'));
    }

    // عرض تفاصيل طلب صيانة محدد
    public function show(int $id)
    {
        $requests = $this->getRequests();
        $request = collect($requests)->firstWhere('id', (int)$id);

        if (!$request) {
            abort(404);
        }

        return view('requests.show', compact('request'));
    }
}
