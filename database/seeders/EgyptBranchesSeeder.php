<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class EgyptBranchesSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['name' => 'الفرع الرئيسي - مدينة نصر', 'location' => 'عباس العقاد, مدينة نصر, القاهرة', 'is_active' => true],
            ['name' => 'فرع المهندسين', 'location' => 'شارع جامعة الدول العربية, المهندسين, الجيزة', 'is_active' => true],
            ['name' => 'فرع الإسكندرية (سموحة)', 'location' => 'دوران سموحة, الإسكندرية', 'is_active' => true],
            ['name' => 'فرع التجمع الخامس', 'location' => 'شارع التسعين الجنوبي, التجمع الخامس, القاهرة', 'is_active' => true],
            ['name' => 'فرع المعادي', 'location' => 'شارع 9, المعادي, القاهرة', 'is_active' => true],
            ['name' => 'فرع زايد', 'location' => 'مول العرب, 6 أكتوبر, الجيزة', 'is_active' => true],
            ['name' => 'فرع المنصورة', 'location' => 'شارع المشاية السفلية, المنصورة, الدقهلية', 'is_active' => false],
            ['name' => 'فرع طنطا', 'location' => 'شارع البحر, طنطا, الغربية', 'is_active' => true],
            ['name' => 'فرع شرم الشيخ', 'location' => 'خليج نعمة, شرم الشيخ, جنوب سيناء', 'is_active' => true],
            ['name' => 'فرع أسيوط', 'location' => 'شارع الجمهورية, أسيوط', 'is_active' => false],
            ['name' => 'فرع بورسعيد', 'location' => 'طرح البحر, بورسعيد', 'is_active' => true],
            ['name' => 'فرع الإسماعيلية', 'location' => 'شارع السلطان حسين, الإسماعيلية', 'is_active' => true],
            ['name' => 'فرع العبور', 'location' => 'جولف سيتي مول, مدينة العبور', 'is_active' => true],
            ['name' => 'فرع مصر الجديدة', 'location' => 'شارع الكوربة, مصر الجديدة, القاهرة', 'is_active' => true],
            ['name' => 'فرع دمنهور', 'location' => 'شارع عبد السلام الشاذلي, دمنهور', 'is_active' => false],
            ['name' => 'فرع بنها', 'location' => 'شارع فريد ندا, بنها, القليوبية', 'is_active' => true],
        ];

        foreach ($branches as $b) {
            Branch::updateOrCreate(['name' => $b['name']], $b);
        }
    }
}
