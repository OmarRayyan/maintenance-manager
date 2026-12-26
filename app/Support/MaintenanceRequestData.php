<?php

namespace App\Support;

class MaintenanceRequestData
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'device_name' => 'حاسوب محمول (Laptop)',
                'category' => 'Computer & Office Equipment',
                'issue_description' => 'الشاشة لا تعمل وتصدر بطاقة الصوت طنيناً عند التشغيل.',
                'created_at' => '2026-12-20',
                'status' => 'قيد الانتظار',
                'cost' => 45,
            ],
            [
                'id' => 2,
                'device_name' => 'مكيف هواء (Air Conditioner)',
                'category' => 'Home Appliances',
                'issue_description' => 'تسريب مياه من الوحدة الداخلية وعدم تبريد الهواء بشكل كافٍ.',
                'created_at' => '2026-12-21',
                'status' => 'قيد الصيانة',
                'cost' => 80,
            ],
            [
                'id' => 3,
                'device_name' => 'هاتف ذكي (Smartphone)',
                'category' => 'Consumer Electronics',
                'issue_description' => 'كسر في الزجاج الخارجي للشاشة مع بطء في استجابة اللمس.',
                'created_at' => '2026-12-22',
                'status' => 'مكتمل',
                'cost' => 35,
            ],
            [
                'id' => 4,
                'device_name' => 'طابعة (Printer)',
                'category' => 'Computer & Office Equipment',
                'issue_description' => 'انحشار الورق المستمر وعدم التعرف على حبر الطابعة الأصلي.',
                'created_at' => '2026-12-23',
                'status' => 'قيد الانتظار',
                'cost' => 25,
            ],
            [
                'id' => 5,
                'device_name' => 'ثلاجة (Refrigerator)',
                'category' => 'Home Appliances',
                'issue_description' => 'توقف محرك التجميد (الفريزر) عن العمل كلياً.',
                'created_at' => '2026-12-24',
                'status' => 'قيد الصيانة',
                'cost' => 120,
            ],
        ];
    }
}
