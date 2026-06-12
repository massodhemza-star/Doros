<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialty;
use App\Models\Branch; //  هذا هو السطر الذي يحل المشكلة

class QualifianteSpecialtySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialties = [
            // الفلاحة (AGR)
            ['branch_code' => 'AGR', 'code' => 'Q01AGR', 'name' => 'إنتاج الخضر'],
            ['branch_code' => 'AGR', 'code' => 'Q02AGR', 'name' => 'إنتاج الفواكه'],
            ['branch_code' => 'AGR', 'code' => 'Q03AGR', 'name' => 'إنتاج النباتات'],
            ['branch_code' => 'AGR', 'code' => 'Q04AGR', 'name' => 'العناية بالحدائق والمنتزهات'],
            ['branch_code' => 'AGR', 'code' => 'Q05AGR', 'name' => 'قطع و تطعيم أشجار الفاكهة'],
            ['branch_code' => 'AGR', 'code' => 'Q06AGR', 'name' => 'عامل المزرعة'],
            ['branch_code' => 'AGR', 'code' => 'Q07AGR', 'name' => 'تشذيب أشجار الزينة'],
            ['branch_code' => 'AGR', 'code' => 'Q08AGR', 'name' => 'إنشاء مشتله الأشجار'],
            ['branch_code' => 'AGR', 'code' => 'Q09AGR', 'name' => 'إنشاء و تشغيل البستان'],
            ['branch_code' => 'AGR', 'code' => 'Q10AGR', 'name' => 'زراعة النخيل'],
            ['branch_code' => 'AGR', 'code' => 'Q11AGR', 'name' => 'بائع الزهور'],
            ['branch_code' => 'AGR', 'code' => 'Q12AGR', 'name' => 'قيادة خلايا النحل'],
            ['branch_code' => 'AGR', 'code' => 'Q13AGR', 'name' => 'تربية ملكات النحل'],
            ['branch_code' => 'AGR', 'code' => 'Q14AGR', 'name' => 'مربي المواشي'],
            ['branch_code' => 'AGR', 'code' => 'Q15AGR', 'name' => 'مربي الحيوانات الصغيرة'],
            ['branch_code' => 'AGR', 'code' => 'Q16AGR', 'name' => 'مربي الدجاج اللحام'],
            ['branch_code' => 'AGR', 'code' => 'Q17AGR', 'name' => 'مربي الدجاج البيوض'],
            ['branch_code' => 'AGR', 'code' => 'Q18AGR', 'name' => 'مربي الديك الرومي'],
            ['branch_code' => 'AGR', 'code' => 'Q19AGR', 'name' => 'إنشاء وصيانة تربية الأرانب'],
            ['branch_code' => 'AGR', 'code' => 'Q20AGR', 'name' => 'حصاد النباتات الطبية والعطرية والبهارات'],
            ['branch_code' => 'AGR', 'code' => 'Q21AGR', 'name' => 'فرز و تجفيف النباتات الطبية والعطرية والأعشاب'],
            ['branch_code' => 'AGR', 'code' => 'Q22AGR', 'name' => 'تعبئة، تلفيف و تخزين النباتات الطبية والعطرية والأعشاب'],
            ['branch_code' => 'AGR', 'code' => 'Q23AGR', 'name' => 'استخلاص زيوت النباتات الطبية والعطرية والأعشاب'],
            ['branch_code' => 'AGR', 'code' => 'Q24AGR', 'name' => 'صيانة العشب الرياضي'],
            ['branch_code' => 'AGR', 'code' => 'Q25AGR', 'name' => 'تغذية الماشية'],
            ['branch_code' => 'AGR', 'code' => 'Q26AGR', 'name' => 'زراعة الفطر'],
            ['branch_code' => 'AGR', 'code' => 'Q27AGR', 'name' => 'مربي الحيوانات المجترة'],
            ['branch_code' => 'AGR', 'code' => 'Q28AGR', 'name' => 'مربي الحيوانات الصغيرة'],

            // الفنون و الصناعة المطبعية (AIG)
            ['branch_code' => 'AIG', 'code' => 'Q01AIG', 'name' => 'مشغل آلة التجميع'],
            ['branch_code' => 'AIG', 'code' => 'Q02AIG', 'name' => 'مشغل آلة الطي'],
            ['branch_code' => 'AIG', 'code' => 'Q03AIG', 'name' => 'مشغل على آلة تضمين وغرز في الفنون المطبعية'],
            ['branch_code' => 'AIG', 'code' => 'Q04AIG', 'name' => 'عامل على آلة قطع الورق'],
            ['branch_code' => 'AIG', 'code' => 'Q05AIG', 'name' => 'مساعد مشغل آلة الطبع فليسكو'],
            ['branch_code' => 'AIG', 'code' => 'Q06AIG', 'name' => 'مساعد مشغل آلة الطبع هيليو'],
            ['branch_code' => 'AIG', 'code' => 'Q07AIG', 'name' => 'مساعد مشغل آلة الطبع أوفست'],
            ['branch_code' => 'AIG', 'code' => 'Q08AIG', 'name' => 'ملفف الهوامش'],
            ['branch_code' => 'AIG', 'code' => 'Q09AIG', 'name' => 'مساعد مشغل آلة الطبع الحريري'],
            ['branch_code' => 'AIG', 'code' => 'Q10AIG', 'name' => 'التجليد و الطلي'],
            ['branch_code' => 'AIG', 'code' => 'Q11AIG', 'name' => 'مشغل الآلة الرقمية'],
            ['branch_code' => 'AIG', 'code' => 'Q12AIG', 'name' => 'تلقين الأفوغرافيا مستوى 1 و 2'],

            // الحرف التقليدية (ART)
            ['branch_code' => 'ART', 'code' => 'Q01ART', 'name' => 'تصميم السيراميك'],
            ['branch_code' => 'ART', 'code' => 'Q02ART', 'name' => 'الرسم على القماش و الحرير'],
            ['branch_code' => 'ART', 'code' => 'Q03ART', 'name' => 'الزخرفة على الخشب'],
            ['branch_code' => 'ART', 'code' => 'Q04ART', 'name' => 'الزخرفة بالعجينة الكيمياوية'],
            ['branch_code' => 'ART', 'code' => 'Q05ART', 'name' => 'الحياكة'],
            ['branch_code' => 'ART', 'code' => 'Q06ART', 'name' => 'صناعة التحف الفنية الرملية'],
            ['branch_code' => 'ART', 'code' => 'Q07ART', 'name' => 'الفخار/ خيار: التحويل'],
            ['branch_code' => 'ART', 'code' => 'Q08ART', 'name' => 'الفخار/ خيار: القولبة'],
            ['branch_code' => 'ART', 'code' => 'Q09ART', 'name' => 'الفخار/ خيار: الزخرفة'],
            ['branch_code' => 'ART', 'code' => 'Q10ART', 'name' => 'القولبة بالسيراميك'],
            ['branch_code' => 'ART', 'code' => 'Q11ART', 'name' => 'إنجاز أعمال الطرز اليدوي'],
            ['branch_code' => 'ART', 'code' => 'Q12ART', 'name' => 'إنجاز أعمال الطرز على الآلة'],
            ['branch_code' => 'ART', 'code' => 'Q13ART', 'name' => 'إنجاز أعمال الفتلة'],
            ['branch_code' => 'ART', 'code' => 'Q14ART', 'name' => 'إنجاز أعمال الطرز بالمجبود'],
            ['branch_code' => 'ART', 'code' => 'Q15ART', 'name' => 'إنجاز الأعمال بالخرز'],
            ['branch_code' => 'ART', 'code' => 'Q16ART', 'name' => 'الشبكة'],
            ['branch_code' => 'ART', 'code' => 'Q17ART', 'name' => 'الشعرة'],
            ['branch_code' => 'ART', 'code' => 'Q18ART', 'name' => 'المسلول'],
            ['branch_code' => 'ART', 'code' => 'Q19ART', 'name' => 'السوتاج'],
            ['branch_code' => 'ART', 'code' => 'Q20ART', 'name' => 'الشورى'],
            ['branch_code' => 'ART', 'code' => 'Q21ART', 'name' => 'المكرامي'],
            ['branch_code' => 'ART', 'code' => 'Q22ART', 'name' => 'الزخرفة البربرية'],
            ['branch_code' => 'ART', 'code' => 'Q23ART', 'name' => 'صناعة السجاد التقليدي'],
            ['branch_code' => 'ART', 'code' => 'Q24ART', 'name' => 'التضفير بالخيزران'],
            ['branch_code' => 'ART', 'code' => 'Q25ART', 'name' => 'إنجاز أعمال الطرز الصيني'],
            ['branch_code' => 'ART', 'code' => 'Q26ART', 'name' => 'الطرز البربري'],
            ['branch_code' => 'ART', 'code' => 'Q27ART', 'name' => 'إنجاز البرنس'],

            // الخشب و التأثيث (BAM)
            ['branch_code' => 'BAM', 'code' => 'Q01BAM', 'name' => 'مشطب و ملمع الخشب'],
            ['branch_code' => 'BAM', 'code' => 'Q02BAM', 'name' => 'تركيب ووضع نجارة البناء'],
            ['branch_code' => 'BAM', 'code' => 'Q03BAM', 'name' => 'ترميم الأثاث'],

            // البناء و الأشغال العمومية (BTP)
            ['branch_code' => 'BTP', 'code' => 'Q01BTP', 'name' => 'واضع و مثبت المساكة'],
            ['branch_code' => 'BTP', 'code' => 'Q02BTP', 'name' => 'مساعد بناء'],
            ['branch_code' => 'BTP', 'code' => 'Q03BTP', 'name' => 'مساعد التركيب الصحي'],
            ['branch_code' => 'BTP', 'code' => 'Q04BTP', 'name' => 'عون تنفيذ في أشغال الطرقات'],
            ['branch_code' => 'BTP', 'code' => 'Q05BTP', 'name' => 'دهان البنايات'],
            ['branch_code' => 'BTP', 'code' => 'Q06BTP', 'name' => 'مركب الزجاج'],
            ['branch_code' => 'BTP', 'code' => 'Q07BTP', 'name' => 'إنجاز الخرسانة'],
            ['branch_code' => 'BTP', 'code' => 'Q08BTP', 'name' => 'إنجاز التسليح'],
            ['branch_code' => 'BTP', 'code' => 'Q09BTP', 'name' => 'إعداد أشغال إخلاء مياه الأمطار و الأغماد'],
            ['branch_code' => 'BTP', 'code' => 'Q10BTP', 'name' => 'مثبت البلاط'],
            ['branch_code' => 'BTP', 'code' => 'Q11BTP', 'name' => 'خزفي'],
            ['branch_code' => 'BTP', 'code' => 'Q12BTP', 'name' => 'فسيفسائي'],
            ['branch_code' => 'BTP', 'code' => 'Q13BTP', 'name' => 'نحات الحجر'],
            ['branch_code' => 'BTP', 'code' => 'Q14BTP', 'name' => 'وضع و تركيب الحجر والرخام'],
            ['branch_code' => 'BTP', 'code' => 'Q15BTP', 'name' => 'رش الخرسانة وغيرها من الطلاءات'],
            ['branch_code' => 'BTP', 'code' => 'Q16BTP', 'name' => 'تطبيق طلاء الإيبوكسي على الأرضيات وأغطية الجدران (Epoxy)'],
            ['branch_code' => 'BTP', 'code' => 'Q17BTP', 'name' => 'تركيب لوحات الألومنيوم Alucoband'],
            ['branch_code' => 'BTP', 'code' => 'Q18BTP', 'name' => 'تركيب الأسقف بلوحات الألومنيوم BA13'],
            ['branch_code' => 'BTP', 'code' => 'Q19BTP', 'name' => 'وضع السجادات و تلبيس الأرضيات'],
            ['branch_code' => 'BTP', 'code' => 'Q20BTP', 'name' => 'تلبيس الجدران والسقوف ببولي كلوريد الفينيل (PVC)'],
            ['branch_code' => 'BTP', 'code' => 'Q21BTP', 'name' => 'تركيب وضع لوحات الحائط 3D مع دهانات كورال'],

            // الكيمياء الصناعية و البلاستيك (CIP)
            ['branch_code' => 'CIP', 'code' => 'Q01CIP', 'name' => 'عون الوقاية و الأمن'],

            // الإنشاءات المعدنية (CML)
            ['branch_code' => 'CML', 'code' => 'Q01CML', 'name' => 'عون الفرز و التنظيف في الإنشاءات المعدنية'],
            ['branch_code' => 'CML', 'code' => 'Q03CML', 'name' => 'التلحيم TIG و بالقوس الكهربائي'],
            ['branch_code' => 'CML', 'code' => 'Q04CML', 'name' => 'التلحيم MIG و MAG و الشبه التلقائي'],
            ['branch_code' => 'CML', 'code' => 'Q05CML', 'name' => 'التلحيم بالقوس الكهربائي مع القطب المغلفة'],
            ['branch_code' => 'CML', 'code' => 'Q06CML', 'name' => 'مصلح هياكل المركبات'],
            ['branch_code' => 'CML', 'code' => 'Q07CML', 'name' => 'تطبيق رذاذ الطلاء الصناعي'],

            // الصناعة الجلدية (CPX)
            ['branch_code' => 'CPX', 'code' => 'Q01CPX', 'name' => 'إصلاح المقاعد و الوسائد'],
            ['branch_code' => 'CPX', 'code' => 'Q02CPX', 'name' => 'حفظ و تخزين الجلود'],
            ['branch_code' => 'CPX', 'code' => 'Q03CPX', 'name' => 'تضميد و تشطيب الجلود'],
            ['branch_code' => 'CPX', 'code' => 'Q04CPX', 'name' => 'دباغة الجلود'],
            ['branch_code' => 'CPX', 'code' => 'Q05CPX', 'name' => 'إنجاز أدوات التأثيث'],
            ['branch_code' => 'CPX', 'code' => 'Q06CPX', 'name' => 'إعداد مخاليط في الدباغة'],
            ['branch_code' => 'CPX', 'code' => 'Q07CPX', 'name' => 'مشغل على آلة الدباغة'],
            ['branch_code' => 'CPX', 'code' => 'Q08CPX', 'name' => 'خياط متعدد المهام في المواد اللينة'],
            ['branch_code' => 'CPX', 'code' => 'Q09CPX', 'name' => 'علاج وتحويل الجلود الخام'],

            // الكهرباء – الإلكترونيك – طاقوية (ELE)
            ['branch_code' => 'ELE', 'code' => 'Q01ELE', 'name' => 'مساعد الكهرباء المعماري'],
            ['branch_code' => 'ELE', 'code' => 'Q02ELE', 'name' => 'تركيب الأسلاك الكهربائية'],
            ['branch_code' => 'ELE', 'code' => 'Q04ELE', 'name' => 'تصليح آلات القهوة'],

            // الفندقة - الإطعام و السياحة (HRT)
            ['branch_code' => 'HRT', 'code' => 'Q01HRT', 'name' => 'صانع البيتزا'],
            ['branch_code' => 'HRT', 'code' => 'Q02HRT', 'name' => 'صناعة الحلويات الغربية'],
            ['branch_code' => 'HRT', 'code' => 'Q03HRT', 'name' => 'صناعة الحلويات الشرقية'],
            ['branch_code' => 'HRT', 'code' => 'Q04HRT', 'name' => 'صناعة الحلويات التقليدية'],
            ['branch_code' => 'HRT', 'code' => 'Q05HRT', 'name' => 'صنع أنواع مختلفة من الخبز (الخبز العادي، الريفي، السميد و الخبز الكامل)'],
            ['branch_code' => 'HRT', 'code' => 'Q06HRT', 'name' => 'صنع معجنات، البريوش والكرواسان'],
            ['branch_code' => 'HRT', 'code' => 'Q07HRT', 'name' => 'إعداد الأطباق التقليدية'],
            ['branch_code' => 'HRT', 'code' => 'Q08HRT', 'name' => 'صنع الحلويات (les entremets)'],
            ['branch_code' => 'HRT', 'code' => 'Q09HRT', 'name' => 'الآيس كريم و مثلجات'],
            ['branch_code' => 'HRT', 'code' => 'Q10HRT', 'name' => 'الشوكولاتة'],
            ['branch_code' => 'HRT', 'code' => 'Q11HRT', 'name' => 'الشواء'],
            ['branch_code' => 'HRT', 'code' => 'Q12HRT', 'name' => 'خدمة القاعات'],

            // صناعة الأغذية الزراعية (IAA)
            ['branch_code' => 'IAA', 'code' => 'Q01IAA', 'name' => 'صنع الجبن'],
            ['branch_code' => 'IAA', 'code' => 'Q02IAA', 'name' => 'استخراج زيت الزيتون'],

            // الصناعات النفطية (INP)
            ['branch_code' => 'INP', 'code' => 'Q01INP', 'name' => 'عون معالجة المساحات (عامل المسابر)'],
            ['branch_code' => 'INP', 'code' => 'Q02INP', 'name' => 'ناقل في الصناعات النفطية'],
            ['branch_code' => 'INP', 'code' => 'Q03INP', 'name' => 'مشغل التجارب الهيدروستاتية'],
            ['branch_code' => 'INP', 'code' => 'Q04INP', 'name' => 'المشابك في خط الأنابيب'],
            ['branch_code' => 'INP', 'code' => 'Q05INP', 'name' => 'العزل الصناعي'],
            ['branch_code' => 'INP', 'code' => 'Q06INP', 'name' => 'تلحيم أنابيب البترول'],

            // المعلوماتية – الرقمنة – الاتصالات (INT)
            ['branch_code' => 'INT', 'code' => 'Q01INT', 'name' => 'تلقين الإعلام الآلي (Word - Excel - Power Point)'],
            ['branch_code' => 'INT', 'code' => 'Q02INT', 'name' => 'الإعلام الآلي / معلومات الباري (موجه للمكفوفين)'],
            ['branch_code' => 'INT', 'code' => 'Q03INT', 'name' => 'إنشاء و صيانة شبكة محلية'],
            ['branch_code' => 'INT', 'code' => 'Q04INT', 'name' => 'إنشاء مواقع الواب WEB الثابت و المتنقل'],
            ['branch_code' => 'INT', 'code' => 'Q05INT', 'name' => 'الناشر Publisher'],
            ['branch_code' => 'INT', 'code' => 'Q06INT', 'name' => 'أكساس ACCESS'],

            // مهن المياه و البيئة (MEE)
            ['branch_code' => 'MEE', 'code' => 'Q02MEE', 'name' => 'فرز النفايات'],
            ['branch_code' => 'MEE', 'code' => 'Q03MEE', 'name' => 'الصيانة والصرف الصحي'],
            ['branch_code' => 'MEE', 'code' => 'Q04MEE', 'name' => 'استعادة النفايات وإعادة تدويرها'],

            // مهن الخدمات (MES)
            ['branch_code' => 'MES', 'code' => 'Q01MES', 'name' => 'قص و تجفيف الشعر'],
            ['branch_code' => 'MES', 'code' => 'Q02MES', 'name' => 'صبغ الشعر، إزالة الصبغة و تجعيد الشعر'],
            ['branch_code' => 'MES', 'code' => 'Q03MES', 'name' => 'حلق الذقن وقص اللحية و الشوارب'],
            ['branch_code' => 'MES', 'code' => 'Q04MES', 'name' => 'الزخرفة بالأزهار'],
            ['branch_code' => 'MES', 'code' => 'Q05MES', 'name' => 'الأظافر – مانيكير و باديكير'],

            // ميكانيك المحركات و الآليات (MME)
            ['branch_code' => 'MME', 'code' => 'Q01MME', 'name' => 'تنظيف و تلميع السيارات'],
            ['branch_code' => 'MME', 'code' => 'Q02MME', 'name' => 'الفلكنة (vulcanisateur)'],
            ['branch_code' => 'MME', 'code' => 'Q03MME', 'name' => 'سائق أستكار STACKER'],
            ['branch_code' => 'MME', 'code' => 'Q04MME', 'name' => 'سائق مجرفة الهيدروليكية'],
            ['branch_code' => 'MME', 'code' => 'Q05MME', 'name' => 'سائق آلة الشحن (Rétro chargeur)'],
            ['branch_code' => 'MME', 'code' => 'Q06MME', 'name' => 'سائق ممهدات الطرق (Niveleuse)'],
            ['branch_code' => 'MME', 'code' => 'Q07MME', 'name' => 'سائق رافعة أثقال (Chariot élévateur)'],
            ['branch_code' => 'MME', 'code' => 'Q08MME', 'name' => 'سائق الرافعة ذاتية الدفع (Grue automotrice)'],
            ['branch_code' => 'MME', 'code' => 'Q09MME', 'name' => 'سائق الجرافة البلدوزر (Bulldozer)'],
            ['branch_code' => 'MME', 'code' => 'Q10MME', 'name' => 'سائق آلات الشحن'],
            ['branch_code' => 'MME', 'code' => 'Q11MME', 'name' => 'تصليح المبرد للسيارات'],

            // تقنيات الإدارة و التسيير (TAG)
            ['branch_code' => 'TAG', 'code' => 'Q02TAG', 'name' => 'جمع رسوم المرور'],
            ['branch_code' => 'TAG', 'code' => 'Q03TAG', 'name' => 'معالجة النصوص'],

            // تقنيات السمعي البصري (TAV)
            ['branch_code' => 'TAV', 'code' => 'Q01TAV', 'name' => 'تلقين الصورة'],
            ['branch_code' => 'TAV', 'code' => 'Q02TAV', 'name' => 'فوتوشوب Photoshop'],

            // النسيج و الألبسة (THC)
            ['branch_code' => 'THC', 'code' => 'Q01THC', 'name' => 'الغرز على الآلات الصناعية'],
            ['branch_code' => 'THC', 'code' => 'Q02THC', 'name' => 'كي الملابس'],
            ['branch_code' => 'THC', 'code' => 'Q03THC', 'name' => 'التشطيبات صناعات الملابس'],
            ['branch_code' => 'THC', 'code' => 'Q04THC', 'name' => 'خياطة و تجميع الملابس'],
            ['branch_code' => 'THC', 'code' => 'Q05THC', 'name' => 'رسم و قطع الفراش'],
            ['branch_code' => 'THC', 'code' => 'Q06THC', 'name' => 'إنجاز النماذج في صناعة الألبسة'],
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
