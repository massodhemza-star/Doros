<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['code' => 'ACP', 'name' => 'فن - ثقافة و التراث'],
            ['code' => 'AGR', 'name' => 'الفلاحة'],
            ['code' => 'AIG', 'name' => 'الفنون و الصناعة المطبعية'],
            ['code' => 'ART', 'name' => 'الحرف التقليدية'],
            ['code' => 'BAM', 'name' => 'الخشب و التأثيث'],
            ['code' => 'BTP', 'name' => 'البناء و الأشغال العمومية'],
            ['code' => 'CIP', 'name' => 'الكيمياء الصناعية و البلاستيك'],
            ['code' => 'CML', 'name' => 'الإنشاءات المعدنية'],
            ['code' => 'CMS', 'name' => 'الإنشاءات الميكانيكية و الصناعة الحديدية'],
            ['code' => 'CPX', 'name' => 'الصناعة الجلدية'],
            ['code' => 'ELE', 'name' => 'الكهرباء - الإلكترونيك - طاقوية'],
            ['code' => 'HRT', 'name' => 'الفندقة - الإطعام و السياحة'],
            ['code' => 'IAA', 'name' => 'صناعة الأغذية الزراعية'],
            ['code' => 'INP', 'name' => 'الصناعات النفطية'],
            ['code' => 'INT', 'name' => 'إعلام آلي - الرقمنة - الإتصالات'],
            ['code' => 'MEE', 'name' => 'مهن المياه والبيئة'],
            ['code' => 'MES', 'name' => 'مهن الخدمات'],
            ['code' => 'MIC', 'name' => 'المناجم والمحاجر'],
            ['code' => 'MME', 'name' => 'ميكانيك المحركات و الآليات'],
            ['code' => 'PEC', 'name' => 'الصيد البحري وتربية المائيات'],
            ['code' => 'TAG', 'name' => 'تقنيات الادارة و التسيير'],
            ['code' => 'TAV', 'name' => 'تقنيات السمعي البصري'],
            ['code' => 'THC', 'name' => 'النسيج و الألبسة'],
        ];

        foreach ($branches as $branch) {
            Branch::firstOrCreate(
                ['code' => $branch['code']], 
                ['name' => $branch['name']]
            );
        }
    }
}