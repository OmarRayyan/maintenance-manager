<?php

namespace App\Http\Controllers;

use App\Support\MaintenanceRequestData;

class PageController
{
    public function home()
    {
        return view('pages.landing');
    }

    public function dashboard()
    {
        $requests = MaintenanceRequestData::all();

        $stats = [
            'total' => count($requests),
            'pending' => count(array_filter($requests, fn($item) => $item['status'] === 'قيد الانتظار')),
            'in_progress' => count(array_filter($requests, fn($item) => $item['status'] === 'قيد الصيانة')),
            'completed' => count(array_filter($requests, fn($item) => $item['status'] === 'مكتمل')),
        ];

        return view('pages.home', compact('stats'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
