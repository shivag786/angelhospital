<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Speciality;
use Illuminate\Database\Seeder;

/**
 * General cancer-awareness articles for patients. Educational only.
 * Body text is Markdown.
 */
class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $spec = fn (string $slug) => Speciality::where('slug', $slug)->value('id');

        $articles = [
            [
                'title' => 'Oral Cancer: Early Signs You Should Never Ignore',
                'category' => 'Awareness',
                'icon' => 'fa-head-side-cough',
                'speciality_id' => $spec('head-neck-cancer'),
                'excerpt' => 'Oral cancer is one of the most common cancers among men in India, and most of it is linked to tobacco. Spotting it early can save both life and appearance.',
                'body' => <<<'MD'
Oral (mouth) cancer is among the most common cancers in men in India. The main reason is the widespread use of **chewing tobacco, gutkha, khaini, betel quid (paan) with tobacco, and smoking**. Alcohol multiplies the risk further.

The good news: the mouth is easy to examine. Many oral cancers can be caught early, when treatment is simpler and the chances of cure are much higher.

### Warning signs to watch for

- A **mouth ulcer that does not heal within 2-3 weeks**
- **White patches (leukoplakia)** or **red patches (erythroplakia)** on the cheek, gums or tongue
- A **lump or thickening** in the cheek or neck
- **Difficulty opening the mouth** (trismus) or stiffness of the cheeks
- Pain or difficulty while chewing or swallowing
- Loose teeth without gum disease, or dentures that suddenly stop fitting
- Bleeding or numbness in the mouth

### Who is at higher risk?

- People who chew tobacco, gutkha or areca nut (supari), or who smoke
- Regular alcohol drinkers
- People with sharp or broken teeth that repeatedly injure the cheek or tongue
- People with **oral submucous fibrosis** (a stiff, pale lining of the mouth)

### What should you do?

If you notice any of these signs, see a specialist. A simple examination, and if needed a **biopsy**, can confirm the diagnosis. Early oral cancers are often treated with surgery alone, with excellent results.

> **The single best prevention is to quit all forms of tobacco.** The risk starts falling as soon as you stop.

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
            [
                'title' => 'Breast Self-Examination: A 5-Minute Monthly Habit',
                'category' => 'Prevention',
                'icon' => 'fa-ribbon',
                'speciality_id' => $spec('breast-cancer'),
                'excerpt' => 'Breast cancer is the most common cancer among Indian women. Knowing what is normal for your body helps you notice changes early.',
                'body' => <<<'MD'
Breast cancer is the most common cancer among women in India, and many women are diagnosed at a late stage. Being familiar with your own breasts helps you notice changes early and seek help quickly.

### When to examine

Once a month, ideally **a few days after your period ends**, when breasts are least tender. After menopause, choose a fixed date each month.

### How to examine

1. **Look in the mirror.** With arms by your side, then raised overhead, check for changes in size or shape, skin dimpling or puckering, or a nipple that has turned inward.
2. **Feel while lying down.** Using the flat pads of three middle fingers, press in small circles over the whole breast, from the collarbone to below the breast and from the armpit to the breastbone.
3. **Check the armpit** for lumps.
4. **Gently check the nipple** for any discharge, especially blood-stained discharge.

### Changes that need a doctor's attention

- A new lump in the breast or armpit (most are not cancer, but every lump should be checked)
- Skin that looks like orange peel, or is red and thickened
- Nipple retraction, rash or discharge
- A persistent change in shape or size of one breast

### Screening beyond self-examination

Self-examination is a good habit, but it does not replace **clinical breast examination** by a doctor and, where advised, **mammography**. Ask your doctor what schedule is right for your age and family history.

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
            [
                'title' => 'Understanding Cancer Staging: What Stage 1 to 4 Means',
                'category' => 'Treatment',
                'icon' => 'fa-layer-group',
                'speciality_id' => null,
                'excerpt' => 'Your doctor will talk about the "stage" of the cancer. Here is what staging means and why it matters so much for planning treatment.',
                'body' => <<<'MD'
After a cancer diagnosis, one of the first things your doctor works out is the **stage**: how large the cancer is and how far it has spread. Staging guides the treatment plan and helps estimate the outlook.

### How staging is done

Doctors combine the **biopsy report**, **physical examination** and **imaging** (such as CT, MRI or PET-CT). Many cancers use the **TNM system**:

- **T (Tumour):** size of the main tumour and whether it has grown into nearby tissue
- **N (Nodes):** whether cancer has reached nearby lymph nodes
- **M (Metastasis):** whether it has spread to distant organs

These are combined into an overall stage.

### The stages in simple terms

| Stage | What it usually means |
|---|---|
| Stage 0 | Very early, abnormal cells that have not invaded deeper tissue |
| Stage 1 | Small cancer, confined to the organ where it started |
| Stage 2 | Larger, or with limited nearby spread |
| Stage 3 | Larger and/or spread to nearby lymph nodes or tissues (locally advanced) |
| Stage 4 | Spread to distant organs (metastatic) |

### Why it matters

- Early stages are often treated with **surgery alone**, with high cure rates.
- Locally advanced cancers may need a **combination** of surgery, chemotherapy and radiation.
- Even at Stage 4, treatment can **control the disease, relieve symptoms and extend life**.

Stage is only one part of the picture. The cancer type, its grade, and your overall health all matter too. Always ask your doctor to explain your own stage and what it means for you.

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
            [
                'title' => 'Cervical Cancer Is Preventable: HPV Vaccine and Screening',
                'category' => 'Prevention',
                'icon' => 'fa-venus',
                'speciality_id' => $spec('uterus-ovary-cervix'),
                'excerpt' => 'Almost all cervical cancers are caused by persistent HPV infection. Vaccination and regular screening can prevent most cases.',
                'body' => <<<'MD'
Cervical cancer is one of the leading cancers among women in India, yet it is one of the **most preventable** cancers.

### The cause: HPV

Almost all cervical cancers are caused by long-lasting infection with high-risk types of the **human papillomavirus (HPV)**. The infection is common and usually clears on its own, but when it persists for years it can slowly change cells of the cervix into cancer.

### Prevention step 1: HPV vaccination

- The HPV vaccine is most effective when given **before exposure**, usually to girls aged **9 to 14 years**.
- India has introduced an indigenous HPV vaccine, and vaccination is increasingly available.
- Ask your doctor about the right age and number of doses.

### Prevention step 2: Regular screening

Screening finds **pre-cancerous changes** years before cancer develops, when they are easy to treat.

- **Pap smear**, **HPV testing** or **VIA (visual inspection with acetic acid)** are common methods.
- Women aged roughly **30 to 65** should be screened at the intervals their doctor recommends.

### Symptoms that need attention

- Bleeding after intercourse, between periods, or **after menopause**
- Foul-smelling or unusual vaginal discharge
- Pelvic pain

These symptoms do not always mean cancer, but they should never be ignored.

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
            [
                'title' => 'Eating Well During Cancer Treatment',
                'category' => 'Patient Care',
                'icon' => 'fa-bowl-food',
                'speciality_id' => $spec('chemotherapy-targeted-therapy'),
                'excerpt' => 'Good nutrition helps you tolerate treatment, heal faster after surgery and keep up your strength. Practical tips for patients and families.',
                'body' => <<<'MD'
Cancer and its treatment can reduce appetite, change taste and cause nausea. Yet good nutrition is one of the most important things you can do to **stay strong, heal after surgery and tolerate chemotherapy**.

### General principles

- **Protein at every meal:** dal, paneer, curd, eggs, milk, soya, chicken or fish (as per your diet).
- **Small, frequent meals:** 5-6 small meals are easier than 3 large ones.
- **Stay hydrated:** water, buttermilk, coconut water, soups and nimbu pani.
- **Energy-dense foods** if you are losing weight: add ghee, peanut or sesame (til) powder, dry fruits.

### Managing common problems

- **Nausea:** dry foods such as toast or khakhra, ginger, and avoiding strong smells and greasy food.
- **Mouth sores:** soft, cool and bland foods such as khichdi, curd rice, dalia or porridge. Avoid spicy, sour and very hot food.
- **Loss of taste:** try lemon, mint or mild spices, and rinse your mouth before meals.
- **Diarrhoea:** banana, rice, curd and plenty of fluids. Tell your doctor if it is severe.

### Food safety during chemotherapy

Chemotherapy can lower immunity. Eat **freshly cooked, hot food**, wash fruits and vegetables well, drink clean or boiled water, and avoid street food.

### A word on "miracle diets"

No special diet, juice or supplement cures cancer. Some herbal products can even interfere with treatment. **Always tell your doctor before taking any supplement.**

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
            [
                'title' => 'Why a Biopsy Matters, and Why It Does Not Spread Cancer',
                'category' => 'Awareness',
                'icon' => 'fa-microscope',
                'speciality_id' => $spec('cancer-screening-early-detection'),
                'excerpt' => 'Fear of biopsy delays diagnosis for many patients. A biopsy is the only way to confirm cancer and plan the right treatment.',
                'body' => <<<'MD'
"Will cutting the lump make the cancer spread?" This is one of the most common fears we hear, and it causes dangerous delays in diagnosis.

### What is a biopsy?

A biopsy removes a small piece of tissue so that a **pathologist** can examine it under the microscope. It answers the key questions:

- Is it cancer or not?
- What type of cancer is it?
- How aggressive is it (its grade)?
- Sometimes, which targeted treatments may work

**Scans can suggest cancer, but only a biopsy can confirm it.**

### Common types of biopsy

- **FNAC:** a thin needle draws out cells, quick and done in the OPD
- **Core needle biopsy:** a slightly larger needle takes a strip of tissue
- **Incision or excision biopsy:** part or all of the lump is surgically removed
- **Endoscopic biopsy:** taken through a scope, for example in the stomach or food pipe

### Does a biopsy spread cancer?

When performed correctly by trained specialists, **a biopsy does not cause cancer to spread**. The risk is extremely small, and far smaller than the danger of delaying diagnosis and treatment. Cancer spreads because of its own biology, not because it was tested.

### The real danger is delay

Every month of delay can allow a cancer to grow. If your doctor advises a biopsy, please don't put it off.

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
            [
                'title' => 'Gall Bladder Cancer: Why It Is More Common in North India',
                'category' => 'Awareness',
                'icon' => 'fa-flask-vial',
                'speciality_id' => $spec('liver-gall-bladder-pancreas'),
                'excerpt' => 'Gall bladder cancer is unusually common along the Gangetic belt of North and Central India. Knowing the risk factors and symptoms helps catch it in time.',
                'body' => <<<'MD'
Gall bladder cancer is rare in many parts of the world but is **notably common in North and North-East India**, especially along the Gangetic plains. Women are affected more often than men.

### Known risk factors

- **Gallstones**, especially large stones present for many years
- Long-standing inflammation of the gall bladder
- Female sex and older age
- Obesity
- Possible environmental factors, still being researched

### Why it is often found late

Early gall bladder cancer usually causes **no symptoms**, or symptoms similar to gallstones. By the time clear signs appear, it is often advanced.

### Symptoms to watch for

- **Jaundice** (yellow eyes or skin), with itching
- Pain in the upper right abdomen
- Loss of appetite and **unexplained weight loss**
- A lump in the upper abdomen

### What you can do

- If you have **gallstones with symptoms**, discuss timely surgery (cholecystectomy) with your doctor.
- Always ask for the removed gall bladder to be **sent for histopathology**. Sometimes an early, curable cancer is found this way.
- Do not ignore jaundice or persistent upper abdominal pain.

When diagnosed early, gall bladder cancer can be treated with **radical surgery**, which offers the best chance of cure.

*This article is for general awareness only and is not a substitute for medical advice.*
MD,
            ],
        ];

        foreach ($articles as $i => $a) {
            Article::updateOrCreate(['title' => $a['title']], $a + [
                'is_published' => true,
                'published_at' => now()->subDays(($i + 1) * 9),
            ]);
        }
    }
}
