# راهنمای جامع ساخت فایل درون‌ریز نژادهای کبوتر (Pigeon Breed Manager Import Guide)

این راهنما برای تولید و ساخت فایل‌های درون‌ریز با فرمت **CSV** یا **JSON** طراحی شده است تا هر سیستم یا هوش مصنوعی بتواند به راحتی داده‌های جدیدی از نژادهای کبوتر را تولید کرده و بدون خطا وارد افزونه کند.

---

## ۱. ساختار ستون‌ها / کلیدها (Schema)

هر سطر در فایل CSV یا هر شیء (Object) در فایل JSON باید شامل کلیدهای زیر باشد. لطفاً نام کلیدها را دقیقاً مطابق جدول زیر بنویسید (حروف کوچک و بزرگ حساس هستند).

### اطلاعات اصلی پست (WordPress Post Fields)
- `title`: (اجباری) عنوان پست/نژاد کبوتر (مثال: `کبوتر نامه بر بلژیکی`)
- `content`: محتوای متنی کامل و توضیحات معرفی نژاد (می‌تواند شامل کدهای HTML استاندارد باشد)

### طبقه‌بندی‌ها (Taxonomies)
- `breed_type`: نوع نژاد. برای نسبت دادن به چند نوع، آن‌ها را با ویرگول جدا کنید (مثال: `پروازی, مسابقه‌ای`). اگر نوع وجود نداشته باشد، خودکار ساخته می‌شود.
- `breed_origin`: کشور یا خاستگاه نژاد. برای خاستگاه‌های چندگانه با ویرگول جدا کنید (مثال: `ایران, بلژیک`). خودکار ساخته می‌شود.

### فیلدهای اطلاعات عمومی نژاد (General Meta Fields)
- `fa_name`: نام فارسی نژاد (مثال: `نامه‌بر بلژیکی`)
- `en_name`: نام انگلیسی نژاد (مثال: `Belgian Racing Homer`)
- `scientific_name`: نام علمی/استاندارد (مثال: `Columba livia domestica`)
- `origin_desc`: کشور یا منطقه خاستگاه به صورت متنی (مثال: `بلژیک - مهد کبوتران مسابقه‌ای`)
- `history_age`: قدمت تقریبی نژاد (مثال: `بیش از ۱۵۰ سال`)
- `rarity`: وضعیت کمیابی. فقط باید یکی از این مقادیر انگلیسی باشد:
  - `common` (رایج)
  - `semi-rare` (نیمه‌کمیاب)
  - `rare` (کمیاب)
  - `very-rare` (بسیار کمیاب)
- `main_use`: کاربرد اصلی. فقط باید یکی از این مقادیر انگلیسی باشد:
  - `ornamental` (زینتی)
  - `flying` (پروازی)
  - `racing` (مسابقه‌ای)
  - `meat` (گوشتی)
  - `show` (نمایشی)
  - `hybrid` (ترکیبی)

### ویژگی‌های ظاهری (Physical Meta Fields)
- `body_size`: اندازه بدن (مثال: `متوسط و عضلانی`)
- `body_weight`: وزن تقریبی (مثال: `۴۵۰ الی ۵۰۰`) - بدون ذکر واحد، واحد در تنظیمات افزونه مشخص می‌شود.
- `head_shape`: فرم سر (مثال: `گرد و کمی کشیده`)
- `beak_shape`: فرم منقار (مثال: `متوسط و قوی`)
- `eye_shape`: فرم چشم (مثال: `براق و تیزبین`)
- `eye_color`: رنگ چشم (مثال: `قرمز پرتقالی`)
- `leg_shape`: فرم پا (مثال: `پاهای قوی و عاری از پر`)
- `leg_feathered`: وجود پر در پا. فقط یکی از این دو مقدار:
  - `yes` (دارد)
  - `no` (ندارد)
- `common_colors`: رنگ‌بندی رایج (مثال: `پلاکی، سبز، زرهی، سرخ`)
- `feather_pattern`: الگوی پرها (مثال: `دارای دو خط تیره روی بال‌ها`)
- `key_physical`: ویژگی‌های شاخص ظاهری (توضیحات طولانی‌تر)

### ویژگی‌های رفتاری (Behavioral Meta Fields)
- `calmness`: میزان آرام بودن (مثال: `بسیار هوشیار و نیمه وحشی`)
- `intelligence`: میزان هوش (مثال: `فوق‌العاده باهوش با جهت‌یابی عالی`)
- `sociability`: میزان اجتماعی بودن (مثال: `متوسط`)
- `env_dependency`: میزان وابستگی به محیط (مثال: `کم`)
- `flight_ability`: توانایی پرواز (مثال: `فوق‌العاده عالی و سریع`)
- `flight_endurance`: استقامت پرواز (مثال: `تا ۱۰ ساعت مداوم`)
- `user_level`: مناسب برای افراد. فقط یکی از این سه مقدار:
  - `beginner` (مبتدی)
  - `professional` (حرفه‌ای)
  - `both` (هر دو)
- `mating_behavior`: توضیحات رفتار جفت‌گیری
- `parenting_behavior`: توضیحات رفتار والدینی و جوجه‌کشی

### نگهداری و پرورش (Care Meta Fields)
- `care_difficulty`: سطح سختی نگهداری. فقط یکی از این مقادیر:
  - `easy` (آسان)
  - `medium` (متوسط)
  - `hard` (سخت)
- `suitable_climate`: شرایط آب‌وهوایی مناسب (مثال: `معتدل و کوهستانی`)
- `nutrition_needs`: نیازهای تغذیه‌ای (مثال: `مخلوط دانه‌های پرانرژی نظیر ذرت ریز، قره‌ماش، گندم و ارزن`)
- `cage_conditions`: شرایط مناسب قفس یا گنجه (مثال: `تهویه هوای عالی با نورگیر مناسب`)
- `sensitivities`: حساسیت‌های رایج
- `common_diseases`: بیماری‌های مستعد
- `hygiene_tips`: نکات بهداشتی و پیشگیری

### اطلاعات اینفوگرافی (Infographic Scores)
عددی بین **۱ تا ۱۰** برای نمره‌دهی:
- `score_beauty`: امتیاز زیبایی از 1 تا 10
- `score_flight`: امتیاز پرواز از 1 تا 10
- `score_strength`: امتیاز مقاومت بدنی از 1 تا 10
- `score_breeding`: امتیاز تکثیرپذیری از 1 تا 10
- `score_economic`: امتیاز ارزش اقتصادی از 1 تا 10
- `breed_color`: کد رنگ هگزادسیمال شاخص نژاد (مثال: `#0073aa`)

---

## ۲. نمونه دمو آماده کپی و استفاده

### نمونه قالب فرمت JSON
شما می‌توانید فایل زیر را با پسوند `sample-data.json` ذخیره کرده و مستقیماً در صفحه درون‌ریزی افزونه آپلود کنید:

```json
[
  {
    "title": "کبوتر نامه‌بر بلژیکی",
    "content": "کبوتر نامه‌بر بلژیکی معروف‌ترین و ارزشمندترین نژاد کبوتر مسابقه‌ای در سراسر جهان است که به دلیل سرعت بالا و قدرت هوش جهت‌یابی بی‌نظیر شهرت دارد.",
    "breed_type": "پروازی, مسابقه‌ای",
    "breed_origin": "بلژیک",
    "fa_name": "نامه‌بر بلژیکی",
    "en_name": "Belgian Racing Homer",
    "scientific_name": "Columba livia 'Racing Homer'",
    "origin_desc": "بلژیک و شمال اروپا",
    "history_age": "بیش از ۲۰۰ سال",
    "rarity": "common",
    "main_use": "racing",
    "body_size": "متوسط رو به درشت و عضلانی",
    "body_weight": "۴۵۰",
    "head_shape": "بیضی شکل و قوی",
    "beak_shape": "کوتاه تا متوسط و سخت",
    "eye_shape": "براق و متمرکز",
    "eye_color": "قرمز پرتقالی",
    "leg_shape": "عضلانی و عاری از پر",
    "leg_feathered": "no",
    "common_colors": "سبز زرهی، پلاکی، سیاه، سرخ زرهی",
    "feather_pattern": "دو خط تیره متمایز روی شاه‌بال‌ها",
    "key_physical": "سینه پهن و عضلات قوی بال‌ها برای پروازهای طولانی مدت",
    "calmness": "بسیار هوشیار و سریع",
    "intelligence": "فوق‌العاده بالا با حافظه جهت‌یابی جادویی",
    "sociability": "بسیار بالا",
    "env_dependency": "متوسط",
    "flight_ability": "فوق‌العاده قوی و آیرودینامیک",
    "flight_endurance": "تا ۱۲ ساعت مداوم و مسافت ۱۰۰۰ کیلومتر",
    "user_level": "professional",
    "mating_behavior": "جفت دوستی عمیق و قلمروطلبی شدید",
    "parenting_behavior": "والدین قوی و مراقب جوجه‌ها",
    "care_difficulty": "medium",
    "suitable_climate": "آب و هوای معتدل و کوهستانی",
    "nutrition_needs": "مخلوط پر پروتئین شامل نخود فرنگی، قره‌ماش، ذرت و شاه‌دانه",
    "cage_conditions": "گنجه خشک، دارای تهویه یک‌طرفه قوی و نور آفتاب مستقیم",
    "sensitivities": "رطوبت بالا و هوای راکد گنجه",
    "common_diseases": "تریکومونیازیس، نیوکاسل و خس‌خس سینه",
    "hygiene_tips": "واکسیناسیون سالانه و ضدعفونی دوره‌ای کل آشیانه",
    "score_beauty": 8,
    "score_flight": 10,
    "score_strength": 9,
    "score_breeding": 8,
    "score_economic": 10,
    "breed_color": "#2c3e50"
  }
]
```

---

### نمونه قالب فرمت CSV
این نمونه را می‌توانید در یک فایل متنی با فرمت UTF-8 و پسوند `sample-data.csv` ذخیره کنید (سربرگ‌ها در خط اول و داده‌ها در خط دوم قرار دارند):

```csv
title,content,breed_type,breed_origin,fa_name,en_name,scientific_name,origin_desc,history_age,rarity,main_use,body_size,body_weight,head_shape,beak_shape,eye_shape,eye_color,leg_shape,leg_feathered,common_colors,feather_pattern,key_physical,calmness,intelligence,sociability,env_dependency,flight_ability,flight_endurance,user_level,mating_behavior,parenting_behavior,care_difficulty,suitable_climate,nutrition_needs,cage_conditions,sensitivities,common_diseases,hygiene_tips,score_beauty,score_flight,score_strength,score_breeding,score_economic,breed_color
کبوتر شیرازی,زیباترین نژاد کبوتر اصیل ایرانی با رنگ قرینه,زینتی,ایران,کبوتر شیرازی,Shirazi Pigeon,Columba livia 'Shirazi',ایران - فارس - شیراز,۳۰۰ سال,semi-rare,ornamental,متوسط,۴۰۰,کشیده بیضی,متوسط صورتی,درشت و نافذ,سفید صدفی,کشیده پردار,yes,زرد شیرازی و سرخ شیرازی,قرینه چپ و راست,پرهای بسیار بلند ساق پا,آرام و موقر,عالی,بسیار بالا,زیاد,متوسط,۳۰ دقیقه,both,وفادار به جفت,جوجه دوست و دلسوز,medium,گرم و خشک,مخلوط دان باکیفیت و مکمل ویتامین,گنجه بدون رطوبت با کف پوشال خشک,آلودگی پرهای ساق پا,قارچ ساق پا و نیوکاسل,کوتاه کردن اصولی پرهای پا هنگام جفت‌اندازی,10,5,8,9,9,#f39c12
```

*توجه: برای نمایش صحیح زبان فارسی در Excel حتماً فایل CSV را با فرمت کدگذاری UTF-8 همراه با BOM ذخیره کنید.*
