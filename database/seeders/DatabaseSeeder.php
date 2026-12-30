<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Faq;
use App\Models\Speciality;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@angelhospital.in'],
            ['name' => 'Hospital Admin', 'password' => Hash::make('Admin@123')]
        );

        $this->seedSpecialities();
        $this->seedExperiences();
        $this->seedFaqs();
        $this->seedTestimonials();
        $this->call([ArticleSeeder::class, BannerSeeder::class]);
    }

    private function seedSpecialities(): void
    {
        $items = [
            ['Head & Neck Cancer', 'सिर और गर्दन का कैंसर', 'fa-head-side-cough',
                'Surgery for cancers of the mouth, tongue, cheek, jaw, throat, voice box and thyroid, with reconstruction.',
                'Head and neck cancers, including cancers of the mouth (oral cavity), tongue, cheek, larynx and thyroid, are among the most common cancers in central India, often linked to tobacco and gutkha use. Dr. Mudgal trained at the Cancer Institute (WIA), Adyar and Tata Memorial Hospital, and performs complete oncological resections together with reconstruction, so that patients regain function and appearance.',
                ['Commando (composite) resection', 'Wide local excision', 'Laryngectomy', 'Neck dissection (MRND / SND)', 'Thyroidectomy', 'Flap reconstruction'],
                ['Non-healing ulcer in the mouth', 'White or red patches', 'Difficulty opening the mouth (trismus)', 'Lump in the neck', 'Change in voice']],
            ['Breast Cancer', 'स्तन कैंसर', 'fa-ribbon',
                'Breast-conserving surgery, reconstruction and mastectomy with complete, stage-wise care.',
                'Breast cancer is the most common cancer among Indian women, and early detection makes a large difference to outcomes. We offer stage-appropriate treatment, from breast-conserving surgery to modified radical mastectomy and reconstruction, coordinated with chemotherapy, hormone therapy and radiation.',
                ['Breast-conserving surgery', 'Modified radical mastectomy', 'Breast reconstruction', 'Sentinel lymph node biopsy', 'Axillary dissection'],
                ['Painless lump in the breast or armpit', 'Change in breast shape or size', 'Nipple discharge or retraction', 'Skin dimpling']],
            ['Lung & Chest Cancer', 'फेफड़े और छाती का कैंसर', 'fa-lungs',
                'Thoracic oncology, including VATS, lobectomy, oesophagectomy and thymoma surgery.',
                'Cancers of the lung, food pipe (oesophagus) and chest need careful assessment and precise surgery. Minimally invasive thoracic surgery (VATS) allows smaller incisions, less pain and faster recovery where it is suitable.',
                ['VATS (Video-Assisted Thoracic Surgery)', 'Lung lobectomy', 'Oesophagectomy', 'Thymoma surgery', 'Mediastinal tumour excision'],
                ['Persistent cough', 'Blood in sputum', 'Difficulty swallowing', 'Unexplained weight loss', 'Chest pain']],
            ['Stomach & Intestinal Cancer', 'पेट और आंत का कैंसर', 'fa-bacteria',
                'Gastric and colorectal cancer surgery, including laparoscopic radical resections.',
                'Gastrointestinal cancers of the stomach, small intestine, colon and rectum are treated with radical surgery that follows oncological principles. Laparoscopic (keyhole) approaches are used wherever possible for quicker recovery.',
                ['Radical gastrectomy', 'Laparoscopic colorectal surgery', 'Anterior / abdominoperineal resection', 'Hemicolectomy', 'Stoma care guidance'],
                ['Blood in stool', 'Change in bowel habits', 'Persistent indigestion', 'Loss of appetite', 'Anaemia']],
            ['Liver, Gall Bladder & Pancreas', 'लीवर, पित्ताशय और अग्न्याशय का कैंसर', 'fa-flask-vial',
                'Complex hepato-pancreato-biliary surgery, including the Whipple procedure and liver resections.',
                'Cancers of the liver, gall bladder, bile ducts and pancreas need highly specialised surgery. Gall bladder cancer is notably common in north and central India. We perform major resections, including the Whipple procedure (pancreaticoduodenectomy).',
                ['Whipple procedure', 'Major liver resection', 'Radical cholecystectomy', 'Distal pancreatectomy', 'Biliary bypass'],
                ['Jaundice (yellow eyes / skin)', 'Upper abdominal pain', 'Itching', 'Unexplained weight loss']],
            ['Kidney & Urinary Bladder', 'किडनी और मूत्राशय का कैंसर', 'fa-droplet',
                'Uro-oncology surgery for renal tumours and bladder cancer, both endoscopic and radical.',
                'Genitourinary cancers of the kidney, bladder and prostate are treated with endoscopic and open or laparoscopic radical surgery, aimed at both cure and preserving function where possible.',
                ['Radical / partial nephrectomy', 'TURBT (endoscopic bladder tumour removal)', 'Radical cystectomy', 'Urinary diversion'],
                ['Blood in urine', 'Pain in the flank', 'Burning or frequent urination', 'Lump in the abdomen']],
            ['Uterus, Ovary & Cervix', 'गर्भाशय, अंडाशय और सर्विक्स का कैंसर', 'fa-venus',
                'Gynaecological oncology, with minimally invasive and radical surgery for women\'s cancers.',
                'Cervical, uterine and ovarian cancers are treated with dedicated gynae-oncology surgery, including minimally invasive techniques, radical hysterectomy and cytoreductive surgery for ovarian cancer.',
                ['Radical hysterectomy', 'Staging laparotomy', 'Cytoreductive (debulking) surgery', 'Minimally invasive gynae-onco surgery', 'Pelvic lymphadenectomy'],
                ['Bleeding after menopause', 'Bleeding between periods', 'Abdominal bloating', 'Pelvic pain', 'Foul-smelling discharge']],
            ['Bone & Soft Tissue Cancer', 'हड्डी और मांसपेशी का कैंसर', 'fa-bone',
                'Limb-salvage surgery with megaprosthesis for bone tumours and soft-tissue sarcomas.',
                'Bone tumours and soft-tissue sarcomas once often meant amputation. Today, limb-salvage surgery with megaprosthesis allows many patients to keep their limb with good function.',
                ['Limb-salvage surgery', 'Megaprosthesis reconstruction', 'Wide excision of sarcoma', 'Biopsy & staging'],
                ['Swelling that keeps growing', 'Bone pain, especially at night', 'Fracture with minimal injury']],
            ['Blood Cancer & Lymphoma', 'ब्लड कैंसर और लिम्फोमा', 'fa-vials',
                'Diagnosis, staging and coordinated treatment for leukaemia, lymphoma and myeloma.',
                'Blood cancers need accurate diagnosis through biopsy, bone-marrow studies and imaging. We provide diagnostic biopsies, staging and coordinated chemotherapy plans with continuous follow-up.',
                ['Lymph node biopsy', 'Bone marrow evaluation', 'Chemotherapy protocols', 'Supportive care'],
                ['Swollen lymph nodes', 'Recurring fever', 'Night sweats', 'Easy bruising or bleeding', 'Fatigue']],
            ['Chemotherapy & Targeted Therapy', 'कीमोथेरेपी', 'fa-syringe',
                'Day-care chemotherapy, oral targeted therapy and immunotherapy under specialist supervision.',
                'Modern cancer medicine goes beyond conventional chemotherapy. Treatment plans may include oral targeted therapies, hormone therapy and immunotherapy, delivered safely in a supervised day-care setting with careful management of side effects.',
                ['Day-care chemotherapy', 'Oral targeted therapy', 'Hormone therapy', 'Immunotherapy', 'Side-effect management'],
                []],
            ['All Stage Cancer Treatment', 'सभी स्टेज का कैंसर उपचार', 'fa-hand-holding-medical',
                'Treatment at every stage, from early curable disease to advanced cancer and palliative care.',
                'No matter what stage a cancer is diagnosed at, there is always something that can be done. From curative surgery in early stages to multimodality treatment in locally advanced disease, and palliative care focused on comfort and dignity, every patient gets a personalised plan.',
                ['Tumour board style multidisciplinary planning', 'Multimodality treatment', 'Palliative surgery', 'Pain & symptom management', 'Nutrition & rehabilitation guidance'],
                []],
            ['Cancer Screening & Early Detection', 'कैंसर स्क्रीनिंग', 'fa-microscope',
                'Screening, biopsies and second opinions, because early detection saves lives.',
                'Many cancers are curable when caught early. We offer clinical cancer screening for oral, breast and cervical cancers, image-guided and surgical biopsies, and expert second opinions on existing reports and treatment plans.',
                ['Oral cancer screening', 'Breast examination', 'Pap smear guidance', 'Biopsy (FNAC / core / excision)', 'Second opinion consultation'],
                []],
        ];

        foreach ($items as $i => [$name, $nameHi, $icon, $short, $desc, $treatments, $symptoms]) {
            Speciality::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'name_hi' => $nameHi,
                'icon' => $icon,
                'short_description' => $short,
                'description' => $desc,
                'treatments' => $treatments,
                'symptoms' => $symptoms,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }

    private function seedExperiences(): void
    {
        Experience::truncate();

        $rows = [
            ['work', 'Founder & Chief Onco Surgeon', 'Angel Multispeciality & Cancer Hospital', 'Gwalior', '2024 - Present', 'Leading comprehensive cancer care: surgery, chemotherapy coordination and follow-up under one roof.', true],
            ['work', 'Senior Consultant, Surgical Oncology', 'Apollo Hospital (Apollo Spectra)', 'Gwalior', '2022 - 2026', 'Consultant onco surgeon handling head & neck, breast, GI, gynaecological and thoracic cancers.', false],
            ['work', 'Former Professor, Surgical Oncology', 'Cancer Hospital & Research Institute', 'Gwalior', '2021 - 2022', 'Teaching faculty and surgical oncologist at one of central India\'s leading cancer institutes.', false],
            ['work', 'Consultant Surgical Oncologist', 'Regency Hospital', 'Kanpur', '2018 - 2021', 'Consultant onco surgeon at a leading multi-super-speciality hospital in Uttar Pradesh.', false],
            ['training', 'Training in Surgical Oncology', 'Tata Memorial Hospital', 'Mumbai', 'Training', 'Training at India\'s premier cancer centre.', false],
            ['education', 'MCh - Surgical Oncology', 'Cancer Institute (WIA), Adyar, Dr. M.G.R. Medical University', 'Chennai', '2017', 'Super-speciality training at one of Asia\'s oldest and most respected cancer institutes.', false],
            ['education', 'MS - General Surgery', 'S.S. Medical College', 'Rewa', '2012', null, false],
            ['education', 'MBBS', 'G.R. Medical College', 'Gwalior', '2007', null, false],
        ];

        foreach ($rows as $i => [$type, $title, $inst, $loc, $period, $desc, $current]) {
            Experience::create([
                'type' => $type, 'title' => $title, 'institution' => $inst, 'location' => $loc,
                'period' => $period, 'description' => $desc, 'is_current' => $current, 'sort_order' => $i + 1,
            ]);
        }
    }

    private function seedFaqs(): void
    {
        Faq::truncate();

        $faqs = [
            ['How do I book an appointment with Dr. Vinod Mudgal?', 'You can book online using the appointment form on this website, call us at 7358630599 / 7338984542, or send a message on WhatsApp. Our team will confirm your slot by phone.'],
            ['What should I bring for my first consultation?', 'Please bring all previous reports: biopsy / histopathology, CT / MRI / PET scans, blood tests, discharge summaries and a list of current medicines. These help us plan your treatment accurately.'],
            ['Is cancer curable?', 'Many cancers are curable, especially when detected early. Even in advanced stages, modern treatment can control the disease, relieve symptoms and improve quality of life. Each case is different, so a specialist evaluation is essential.'],
            ['Do you provide a second opinion?', 'Yes. If you have already been diagnosed or advised treatment elsewhere, Dr. Mudgal can review your reports and give an expert second opinion.'],
            ['Which cancers are treated at Angel Hospital?', 'We treat head & neck, breast, lung & chest, stomach & intestinal, liver, gall bladder & pancreas, kidney & bladder, gynaecological, bone & soft tissue and blood cancers, with surgery and chemotherapy at all stages.'],
            ['What are the warning signs of cancer I should not ignore?', 'A non-healing mouth ulcer, a new lump anywhere in the body, unexplained weight loss, a persistent cough or change in voice, blood in stool, urine or sputum, and abnormal vaginal bleeding should all be checked by a doctor promptly.'],
        ];

        foreach ($faqs as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort_order' => $i + 1]);
        }
    }

    /**
     * DEMO testimonials so the carousel is not empty during development.
     * Replace these with real, consented patient feedback (Admin > Testimonials)
     * before the site goes live.
     */
    private function seedTestimonials(): void
    {
        if (Testimonial::count() > 0) {
            return;
        }

        $demo = [
            ['Demo Patient', 'Gwalior', 'Head & Neck Cancer', 'Sample testimonial. Replace with real patient feedback from the admin panel. Dr. Mudgal explained every step of the surgery clearly and the team supported us throughout recovery.'],
            ['Demo Patient', 'Morena', 'Breast Cancer', 'Sample testimonial. Replace with real patient feedback from the admin panel. The care was personal, the staff were kind, and follow-ups were always on time.'],
            ['Demo Patient', 'Bhind', 'Second Opinion', 'Sample testimonial. Replace with real patient feedback from the admin panel. We came for a second opinion and left with a clear plan and real hope.'],
        ];

        foreach ($demo as [$name, $city, $treatment, $msg]) {
            Testimonial::create([
                'name' => $name, 'city' => $city, 'treatment' => $treatment,
                'message' => $msg, 'rating' => 5, 'is_approved' => true,
            ]);
        }
    }
}
