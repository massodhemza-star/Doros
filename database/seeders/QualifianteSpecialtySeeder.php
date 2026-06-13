<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialty;
use App\Models\Branch;

class QualifianteSpecialtySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialties = [
            // الفلاحة (AGR)
            ['branch_code' => 'AGR', 'code' => 'AGR01Q', 'name' => 'إنتاج الخضر'],
            ['branch_code' => 'AGR', 'code' => 'AGR02Q', 'name' => 'إنتاج الفواكه'],
            ['branch_code' => 'AGR', 'code' => 'AGR03Q', 'name' => 'إنتاج النباتات'],
            ['branch_code' => 'AGR', 'code' => 'AGR04Q', 'name' => 'العناية بالحدائق والمنتزهات'],
            ['branch_code' => 'AGR', 'code' => 'AGR05Q', 'name' => 'قطع و تطعيم أشجار الفاكهة'],
            ['branch_code' => 'AGR', 'code' => 'AGR06Q', 'name' => 'عامل المزرعة'],
            ['branch_code' => 'AGR', 'code' => 'AGR07Q', 'name' => 'تشذيب أشجار الزينة'],
            ['branch_code' => 'AGR', 'code' => 'AGR08Q', 'name' => 'إنشاء مشتله الأشجار'],
            ['branch_code' => 'AGR', 'code' => 'AGR09Q', 'name' => 'إنشاء و تشغيل البستان'],
            ['branch_code' => 'AGR', 'code' => 'AGR10Q', 'name' => 'زراعة النخيل'],
            ['branch_code' => 'AGR', 'code' => 'AGR11Q', 'name' => 'بائع الزهور'],
            ['branch_code' => 'AGR', 'code' => 'AGR12Q', 'name' => 'قيادة خلايا النحل'],
            ['branch_code' => 'AGR', 'code' => 'AGR13Q', 'name' => 'تربية ملكات النحل'],
            ['branch_code' => 'AGR', 'code' => 'AGR14Q', 'name' => 'مربي المواشي'],
            ['branch_code' => 'AGR', 'code' => 'AGR15Q', 'name' => 'مربي الحيوانات الصغيرة'],
            ['branch_code' => 'AGR', 'code' => 'AGR16Q', 'name' => 'مربي الدجاج اللحام'],
            ['branch_code' => 'AGR', 'code' => 'AGR17Q', 'name' => 'مربي الدجاج البيوض'],
            ['branch_code' => 'AGR', 'code' => 'AGR18Q', 'name' => 'مربي الديك الرومي'],
            ['branch_code' => 'AGR', 'code' => 'AGR19Q', 'name' => 'إنشاء وصيانة تربية الأرانب'],
            ['branch_code' => 'AGR', 'code' => 'AGR20Q', 'name' => 'حصاد النباتات الطبية والعطرية والبهارات'],
            ['branch_code' => 'AGR', 'code' => 'AGR21Q', 'name' => 'فرز و تجفيف النباتات الطبية والعطرية والأعشاب'],
            ['branch_code' => 'AGR', 'code' => 'AGR22Q', 'name' => 'تعبئة، تلفيف و تخزين النباتات الطبية والعطرية والأعشاب'],
            ['branch_code' => 'AGR', 'code' => 'AGR23Q', 'name' => 'استخلاص زيوت النباتات الطبية والعطرية والأعشاب'],
            ['branch_code' => 'AGR', 'code' => 'AGR24Q', 'name' => 'صيانة العشب الرياضي'],
            ['branch_code' => 'AGR', 'code' => 'AGR25Q', 'name' => 'تغذية الماشية'],
            ['branch_code' => 'AGR', 'code' => 'AGR26Q', 'name' => 'زراعة الفطر'],
            ['branch_code' => 'AGR', 'code' => 'AGR27Q', 'name' => 'مربي الحيوانات المجترة'],
            ['branch_code' => 'AGR', 'code' => 'AGR28Q', 'name' => 'مربي الحيوانات الصغيرة'],

            // الفنون و الصناعة المطبعية (AIG)
            ['branch_code' => 'AIG', 'code' => 'AIG01Q', 'name' => 'مشغل آلة التجميع'],
            ['branch_code' => 'AIG', 'code' => 'AIG02Q', 'name' => 'مشغل آلة الطي'],
            ['branch_code' => 'AIG', 'code' => 'AIG03Q', 'name' => 'مشغل على آلة تضمين وغرز في الفنون المطبعية'],
            ['branch_code' => 'AIG', 'code' => 'AIG04Q', 'name' => 'عامل على آلة قطع الورق'],
            ['branch_code' => 'AIG', 'code' => 'AIG05Q', 'name' => 'مساعد مشغل آلة الطبع فليسكو'],
            ['branch_code' => 'AIG', 'code' => 'AIG06Q', 'name' => 'مساعد مشغل آلة الطبع هيليو'],
            ['branch_code' => 'AIG', 'code' => 'AIG07Q', 'name' => 'مساعد مشغل آلة الطبع أوفست'],
            ['branch_code' => 'AIG', 'code' => 'AIG08Q', 'name' => 'ملفف الهوامش'],
            ['branch_code' => 'AIG', 'code' => 'AIG09Q', 'name' => 'مساعد مشغل آلة الطبع الحريري'],
            ['branch_code' => 'AIG', 'code' => 'AIG10Q', 'name' => 'التجليد و الطلي'],
            ['branch_code' => 'AIG', 'code' => 'AIG11Q', 'name' => 'مشغل الآلة الرقمية'],
            ['branch_code' => 'AIG', 'code' => 'AIG12Q', 'name' => 'تلقين الأفوغرافيا مستوى 1 و 2'],

            // الحرف التقليدية (ART)
            ['branch_code' => 'ART', 'code' => 'ART01Q', 'name' => 'تصميم السيراميك'],
            ['branch_code' => 'ART', 'code' => 'ART02Q', 'name' => 'الرسم على القماش و الحرير'],
            ['branch_code' => 'ART', 'code' => 'ART03Q', 'name' => 'الزخرفة على الخشب'],
            ['branch_code' => 'ART', 'code' => 'ART04Q', 'name' => 'الزخرفة بالعجينة الكيمياوية'],
            ['branch_code' => 'ART', 'code' => 'ART05Q', 'name' => 'الحياكة'],
            ['branch_code' => 'ART', 'code' => 'ART06Q', 'name' => 'صناعة التحف الفنية الرملية'],
            ['branch_code' => 'ART', 'code' => 'ART07Q', 'name' => 'الفخار/ خيار: التحويل'],
            ['branch_code' => 'ART', 'code' => 'ART08Q', 'name' => 'الفخار/ خيار: القولبة'],
            ['branch_code' => 'ART', 'code' => 'ART09Q', 'name' => 'الفخار/ خيار: الزخرفة'],
            ['branch_code' => 'ART', 'code' => 'ART10Q', 'name' => 'القولبة بالسيراميك'],
            ['branch_code' => 'ART', 'code' => 'ART11Q', 'name' => 'إنجاز أعمال الطرز اليدوي'],
            ['branch_code' => 'ART', 'code' => 'ART12Q', 'name' => 'إنجاز أعمال الطرز على الآلة'],
            ['branch_code' => 'ART', 'code' => 'ART13Q', 'name' => 'إنجاز أعمال الفتلة'],
            ['branch_code' => 'ART', 'code' => 'ART14Q', 'name' => 'إنجاز أعمال الطرز بالمجبود'],
            ['branch_code' => 'ART', 'code' => 'ART15Q', 'name' => 'إنجاز الأعمال بالخرز'],
            ['branch_code' => 'ART', 'code' => 'ART16Q', 'name' => 'الشبكة'],
            ['branch_code' => 'ART', 'code' => 'ART17Q', 'name' => 'الشعرة'],
            ['branch_code' => 'ART', 'code' => 'ART18Q', 'name' => 'المسلول'],
            ['branch_code' => 'ART', 'code' => 'ART19Q', 'name' => 'السوتاج'],
            ['branch_code' => 'ART', 'code' => 'ART20Q', 'name' => 'الشورى'],
            ['branch_code' => 'ART', 'code' => 'ART21Q', 'name' => 'المكرامي'],
            ['branch_code' => 'ART', 'code' => 'ART22Q', 'name' => 'الزخرفة البربرية'],
            ['branch_code' => 'ART', 'code' => 'ART23Q', 'name' => 'صناعة السجاد التقليدي'],
            ['branch_code' => 'ART', 'code' => 'ART24Q', 'name' => 'التضفير بالخيزران'],
            ['branch_code' => 'ART', 'code' => 'ART25Q', 'name' => 'إنجاز أعمال الطرز الصيني'],
            ['branch_code' => 'ART', 'code' => 'ART26Q', 'name' => 'الطرز البربري'],
            ['branch_code' => 'ART', 'code' => 'ART27Q', 'name' => 'إنجاز البرنس'],

            // الخشب و التأثيث (BAM)
            ['branch_code' => 'BAM', 'code' => 'BAM01Q', 'name' => 'مشطب و ملمع الخشب'],
            ['branch_code' => 'BAM', 'code' => 'BAM02Q', 'name' => 'تركيب ووضع نجارة البناء'],
            ['branch_code' => 'BAM', 'code' => 'BAM03Q', 'name' => 'ترميم الأثاث'],

            // البناء و الأشغال العمومية (BTP)
            ['branch_code' => 'BTP', 'code' => 'BTP01Q', 'name' => 'واضع و مثبت المساكة'],
            ['branch_code' => 'BTP', 'code' => 'BTP02Q', 'name' => 'مساعد بناء'],
            ['branch_code' => 'BTP', 'code' => 'BTP03Q', 'name' => 'مساعد التركيب الصحي'],
            ['branch_code' => 'BTP', 'code' => 'BTP04Q', 'name' => 'عون تنفيذ في أشغال الطرقات'],
            ['branch_code' => 'BTP', 'code' => 'BTP05Q', 'name' => 'دهان البنايات'],
            ['branch_code' => 'BTP', 'code' => 'BTP06Q', 'name' => 'مركب الزجاج'],
            ['branch_code' => 'BTP', 'code' => 'BTP07Q', 'name' => 'إنجاز الخرسانة'],
            ['branch_code' => 'BTP', 'code' => 'BTP08Q', 'name' => 'إنجاز التسليح'],
            ['branch_code' => 'BTP', 'code' => 'BTP09Q', 'name' => 'إعداد أشغال إخلاء مياه الأمطار و الأغماد'],
            ['branch_code' => 'BTP', 'code' => 'BTP10Q', 'name' => 'مثبت البلاط'],
            ['branch_code' => 'BTP', 'code' => 'BTP11Q', 'name' => 'خزفي'],
            ['branch_code' => 'BTP', 'code' => 'BTP12Q', 'name' => 'فسيفسائي'],
            ['branch_code' => 'BTP', 'code' => 'BTP13Q', 'name' => 'نحات الحجر'],
            ['branch_code' => 'BTP', 'code' => 'BTP14Q', 'name' => 'وضع و تركيب الحجر والرخام'],
            ['branch_code' => 'BTP', 'code' => 'BTP15Q', 'name' => 'رش الخرسانة وغيرها من الطلاءات'],
            ['branch_code' => 'BTP', 'code' => 'BTP16Q', 'name' => 'تطبيق طلاء الإيبوكسي على الأرضيات وأغطية الجدران (Epoxy)'],
            ['branch_code' => 'BTP', 'code' => 'BTP17Q', 'name' => 'تركيب لوحات الألومنيوم Alucoband'],
            ['branch_code' => 'BTP', 'code' => 'BTP18Q', 'name' => 'تركيب الأسقف بلوحات الألومنيوم BA13'],
            ['branch_code' => 'BTP', 'code' => 'BTP19Q', 'name' => 'وضع السجادات و تلبيس الأرضيات'],
            ['branch_code' => 'BTP', 'code' => 'BTP20Q', 'name' => 'تلبيس الجدران والسقوف ببولي كلوريد الفينيل (PVC)'],
            ['branch_code' => 'BTP', 'code' => 'BTP21Q', 'name' => 'تركيب وضع لوحات الحائط 3D مع دهانات كورال'],

            // الكيمياء الصناعية و البلاستيك (CIP)
            ['branch_code' => 'CIP', 'code' => 'CIP01Q', 'name' => 'عون الوقاية و الأمن'],

            // الإنشاءات المعدنية (CML)
            ['branch_code' => 'CML', 'code' => 'CML01Q', 'name' => 'عون الفرز و التنظيف في الإنشاءات المعدنية'],
            ['branch_code' => 'CML', 'code' => 'CML03Q', 'name' => 'التلحيم TIG و بالقوس الكهربائي'],
            ['branch_code' => 'CML', 'code' => 'CML04Q', 'name' => 'التلحيم MIG و MAG و الشبه التلقائي'],
            ['branch_code' => 'CML', 'code' => 'CML05Q', 'name' => 'التلحيم بالقوس الكهربائي مع القطب المغلفة'],
            ['branch_code' => 'CML', 'code' => 'CML06Q', 'name' => 'مصلح هياكل المركبات'],
            ['branch_code' => 'CML', 'code' => 'CML07Q', 'name' => 'تطبيق رذاذ الطلاء الصناعي'],

            // الصناعة الجلدية (CPX)
            ['branch_code' => 'CPX', 'code' => 'CPX01Q', 'name' => 'إصلاح المقاعد و الوسائد'],
            ['branch_code' => 'CPX', 'code' => 'CPX02Q', 'name' => 'حفظ و تخزين الجلود'],
            ['branch_code' => 'CPX', 'code' => 'CPX03Q', 'name' => 'تضميد و تشطيب الجلود'],
            ['branch_code' => 'CPX', 'code' => 'CPX04Q', 'name' => 'دباغة الجلود'],
            ['branch_code' => 'CPX', 'code' => 'CPX05Q', 'name' => 'إنجاز أدوات التأثيث'],
            ['branch_code' => 'CPX', 'code' => 'CPX06Q', 'name' => 'إعداد مخاليط في الدباغة'],
            ['branch_code' => 'CPX', 'code' => 'CPX07Q', 'name' => 'مشغل على آلة الدباغة'],
            ['branch_code' => 'CPX', 'code' => 'CPX08Q', 'name' => 'خياط متعدد المهام في المواد اللينة'],
            ['branch_code' => 'CPX', 'code' => 'CPX09Q', 'name' => 'علاج وتحويل الجلود الخام'],

            // الكهرباء – الإلكترونيك – طاقوية (ELE)
            ['branch_code' => 'ELE', 'code' => 'ELE01Q', 'name' => 'مساعد الكهرباء المعماري'],
            ['branch_code' => 'ELE', 'code' => 'ELE02Q', 'name' => 'تركيب الأسلاك الكهربائية'],
            ['branch_code' => 'ELE', 'code' => 'ELE04Q', 'name' => 'تصليح آلات القهوة'],

            // الفندقة - الإطعام و السياحة (HRT)
            ['branch_code' => 'HRT', 'code' => 'HRT01Q', 'name' => 'صانع البيتزا'],
            ['branch_code' => 'HRT', 'code' => 'HRT02Q', 'name' => 'صناعة الحلويات الغربية'],
            ['branch_code' => 'HRT', 'code' => 'HRT03Q', 'name' => 'صناعة الحلويات الشرقية'],
            ['branch_code' => 'HRT', 'code' => 'HRT04Q', 'name' => 'صناعة الحلويات التقليدية'],
            ['branch_code' => 'HRT', 'code' => 'HRT05Q', 'name' => 'صنع أنواع مختلفة من الخبز (الخبز العادي، الريفي، السميد و الخبز الكامل)'],
            ['branch_code' => 'HRT', 'code' => 'HRT06Q', 'name' => 'صنع معجنات، البريوش والكرواسان'],
            ['branch_code' => 'HRT', 'code' => 'HRT07Q', 'name' => 'إعداد الأطباق التقليدية'],
            ['branch_code' => 'HRT', 'code' => 'HRT08Q', 'name' => 'صنع الحلويات (les entremets)'],
            ['branch_code' => 'HRT', 'code' => 'HRT09Q', 'name' => 'الآيس كريم و مثلجات'],
            ['branch_code' => 'HRT', 'code' => 'HRT10Q', 'name' => 'الشوكولاتة'],
            ['branch_code' => 'HRT', 'code' => 'HRT11Q', 'name' => 'الشواء'],
            ['branch_code' => 'HRT', 'code' => 'HRT12Q', 'name' => 'خدمة القاعات'],

            // صناعة الأغذية الزراعية (IAA)
            ['branch_code' => 'IAA', 'code' => 'IAA01Q', 'name' => 'صنع الجبن'],
            ['branch_code' => 'IAA', 'code' => 'IAA02Q', 'name' => 'استخراج زيت الزيتون'],

            // الصناعات النفطية (INP)
            ['branch_code' => 'INP', 'code' => 'INP01Q', 'name' => 'عون معالجة المساحات (عامل المسابر)'],
            ['branch_code' => 'INP', 'code' => 'INP02Q', 'name' => 'ناقل في الصناعات النفطية'],
            ['branch_code' => 'INP', 'code' => 'INP03Q', 'name' => 'مشغل التجارب الهيدروستاتية'],
            ['branch_code' => 'INP', 'code' => 'INP04Q', 'name' => 'المشابك في خط الأنابيب'],
            ['branch_code' => 'INP', 'code' => 'INP05Q', 'name' => 'العزل الصناعي'],
            ['branch_code' => 'INP', 'code' => 'INP06Q', 'name' => 'تلحيم أنابيب البترول'],

            // المعلوماتية – الرقمنة – الاتصالات (INT)
            ['branch_code' => 'INT', 'code' => 'INT01Q', 'name' => 'تلقين الإعلام الآلي (Word - Excel - Power Point)'],
            ['branch_code' => 'INT', 'code' => 'INT02Q', 'name' => 'الإعلام الآلي / معلومات الباري (موجه للمكفوفين)'],
            ['branch_code' => 'INT', 'code' => 'INT03Q', 'name' => 'إنشاء و صيانة شبكة محلية'],
            ['branch_code' => 'INT', 'code' => 'INT04Q', 'name' => 'إنشاء مواقع الواب WEB الثابت و المتنقل'],
            ['branch_code' => 'INT', 'code' => 'INT05Q', 'name' => 'الناشر Publisher'],
            ['branch_code' => 'INT', 'code' => 'INT06Q', 'name' => 'أكساس ACCESS'],

            // مهن المياه و البيئة (MEE)
            ['branch_code' => 'MEE', 'code' => 'MEE02Q', 'name' => 'فرز النفايات'],
            ['branch_code' => 'MEE', 'code' => 'MEE03Q', 'name' => 'الصيانة والصرف الصحي'],
            ['branch_code' => 'MEE', 'code' => 'MEE04Q', 'name' => 'استعادة النفايات وإعادة تدويرها'],

            // مهن الخدمات (MES)
            ['branch_code' => 'MES', 'code' => 'MES01Q', 'name' => 'قص و تجفيف الشعر'],
            ['branch_code' => 'MES', 'code' => 'MES02Q', 'name' => 'صبغ الشعر، إزالة الصبغة و تجعيد الشعر'],
            ['branch_code' => 'MES', 'code' => 'MES03Q', 'name' => 'حلق الذقن وقص اللحية و الشوارب'],
            ['branch_code' => 'MES', 'code' => 'MES04Q', 'name' => 'الزخرفة بالأزهار'],
            ['branch_code' => 'MES', 'code' => 'MES05Q', 'name' => 'الأظافر – مانيكير و باديكير'],

            // ميكانيك المحركات و الآليات (MME)
            ['branch_code' => 'MME', 'code' => 'MME01Q', 'name' => 'تنظيف و تلميع السيارات'],
            ['branch_code' => 'MME', 'code' => 'MME02Q', 'name' => 'الفلكنة (vulcanisateur)'],
            ['branch_code' => 'MME', 'code' => 'MME03Q', 'name' => 'سائق أستكار STACKER'],
            ['branch_code' => 'MME', 'code' => 'MME04Q', 'name' => 'سائق مجرفة الهيدروليكية'],
            ['branch_code' => 'MME', 'code' => 'MME05Q', 'name' => 'سائق آلة الشحن (Rétro chargeur)'],
            ['branch_code' => 'MME', 'code' => 'MME06Q', 'name' => 'سائق ممهدات الطرق (Niveleuse)'],
            ['branch_code' => 'MME', 'code' => 'MME07Q', 'name' => 'سائق رافعة أثقال (Chariot élévateur)'],
            ['branch_code' => 'MME', 'code' => 'MME08Q', 'name' => 'سائق الرافعة ذاتية الدفع (Grue automotrice)'],
            ['branch_code' => 'MME', 'code' => 'MME09Q', 'name' => 'سائق الجرافة البلدوزر (Bulldozer)'],
            ['branch_code' => 'MME', 'code' => 'MME10Q', 'name' => 'سائق آلات الشحن'],
            ['branch_code' => 'MME', 'code' => 'MME11Q', 'name' => 'تصليح المبرد للسيارات'],

            // تقنيات الإدارة و التسيير (TAG)
            ['branch_code' => 'TAG', 'code' => 'TAG02Q', 'name' => 'جمع رسوم المرور'],
            ['branch_code' => 'TAG', 'code' => 'TAG03Q', 'name' => 'معالجة النصوص'],

            // تقنيات السمعي البصري (TAV)
            ['branch_code' => 'TAV', 'code' => 'TAV01Q', 'name' => 'تلقين الصورة'],
            ['branch_code' => 'TAV', 'code' => 'TAV02Q', 'name' => 'فوتوشوب Photoshop'],

            // النسيج و الألبسة (THC)
            ['branch_code' => 'THC', 'code' => 'THC01Q', 'name' => 'الغرز على الآلات الصناعية'],
            ['branch_code' => 'THC', 'code' => 'THC02Q', 'name' => 'كي الملابس'],
            ['branch_code' => 'THC', 'code' => 'THC03Q', 'name' => 'التشطيبات صناعات الملابس'],
            ['branch_code' => 'THC', 'code' => 'THC04Q', 'name' => 'خياطة و تجميع الملابس'],
            ['branch_code' => 'THC', 'code' => 'THC05Q', 'name' => 'رسم و قطع الفراش'],
            ['branch_code' => 'THC', 'code' => 'THC06Q', 'name' => 'إنجاز النماذج في صناعة الألبسة'],
        ];

        // سحب جميع الشعب لتجنب تكرار الاستعلامات
        $branches = Branch::all()->keyBy('code');

        foreach ($specialties as $specialty) {
            $branch = $branches->get($specialty['branch_code']);

            if ($branch) {
                Specialty::firstOrCreate(
                    // البحث باستخدام الكود الأصلي
                    ['code' => $specialty['code']], 
                    [
                        'name' => $specialty['name'],
                        'branch_id' => $branch->id,
                        // ربط التخصص بنمط التكوين التأهيلي (الرقم 4)
                        'training_mode_id' => 4 
                    ]
                );
            }
        }
    }
}