# خطة SEO شاملة وقابلة للتنفيذ - TicketGoo

هذا الملف يلخص التحسينات المنفذة فعليا داخل المشروع + خطة تشغيل عملية للوصول لنتائج أفضل في محركات البحث.

## 1) التحليل الشامل للموقع

### نقاط قوة حالية

-   بنية صفحات واضحة مع عناوين رئيسية داخل معظم صفحات الواجهة.
-   مسارات صفحات أساسية منفصلة وقابلة للفهرسة (الرئيسية، المباريات، الدوريات، الفرق، الأخبار).
-   تصميم متجاوب مبدئيا عبر Tailwind (mobile-first classes).

### نقاط ضعف تم علاجها

-   العناوين والوصف لم تكن مركزية على مستوى layout لكل الصفحات.
-   عدم وجود sitemap.xml ديناميكي.
-   robots.txt كان بسيطا جدا بدون sitemap أو قواعد دقيقة.
-   تحميل JavaScript/CSS خاص بالسلايدر والcheckout على كل الصفحات.
-   بعض الصور كانت بدون alt واضح أو بدون hints للتحميل.

### تحسينات تقنية منفذة

-   SEO مركزي عبر خدمة: app/Services/SeoService.php
-   إعدادات SEO عبر config: config/seo.php
-   دمج meta/og/twitter/canonical/robots/schema داخل layout: resources/views/components/layouts/app.blade.php
-   مكون meta متقدم: resources/views/components/website/components/seo-meta.blade.php
-   sitemap ديناميكي: app/Http/Controllers/Website/SitemapController.php + resources/views/sitemap/xml.blade.php
-   route sitemap: routes/web.php
-   robots محسن: public/robots.txt
-   تحسين JS للتحميل المشروط: resources/js/app.js

## 2) تحسين الكلمات المفتاحية

## قائمة كلمات أساسية (Core Keywords)

-   football tickets online
-   buy match tickets
-   live football tickets
-   league match tickets
-   sports event tickets
-   secure ticket checkout
-   last minute football tickets

## Long-tail keywords حسب الصفحات الرئيسية

-   الصفحة الرئيسية /:
    -   best football tickets online with secure checkout
    -   book live football matches near me
    -   official football event ticket booking platform
-   صفحة مباريات كرة القدم /football-matches:
    -   buy premier league football tickets online
    -   football match tickets by team and date
    -   compare football ticket categories before booking
-   صفحة المباريات العامة /matches:
    -   upcoming sports events tickets booking
    -   multi sport match tickets with instant confirmation
-   صفحة الدوريات /leagues:
    -   football league tickets by tournament
    -   top leagues and upcoming fixtures tickets
-   صفحة الفرق /teams:
    -   team specific football tickets online
    -   buy club match tickets by team name
-   صفحة الأخبار /news:
    -   football news and ticket updates
    -   match insights and fan ticket tips
-   صفحة تفاصيل الخبر /news/{id}:
    -   [article topic] football analysis and updates
    -   [article topic] ticket booking insights
-   صفحة اختيار التذاكر /ticket-selection/{event}:
    -   [event name] tickets and seat categories
    -   buy [team1 vs team2] tickets online
-   صفحة التواصل /contact:
    -   football ticket support contact
    -   event booking help and customer service

## 3) تحسين المحتوى (On-page SEO)

### Meta Titles + Descriptions

تم تفعيلها مركزيا في config/seo.php مع دعم ديناميكي لصفحات:

-   news.show
-   ticket.selection
-   ticket.contact-info
-   pages.show

### كيفية تخصيص meta لأي صفحة بسرعة

يمكنك إضافة sections داخل الصفحة نفسها:

```blade
@section('title', 'Custom SEO Title')
@section('meta_description', 'Custom SEO description up to ~155 chars')
@section('meta_keywords', 'keyword 1, keyword 2, keyword 3')
@section('meta_robots', 'index,follow')
@section('meta_canonical', 'https://your-domain.com/custom-url')
```

### تنظيم H1/H2/H3

-   الوضع الحالي جيد في الصفحات الرئيسية.
-   توصية تشغيلية:
    -   H1 واحد فقط لكل صفحة.
    -   استخدام H2 لعناوين الأقسام الأساسية.
    -   استخدام H3 للعناصر الفرعية والبطاقات.

## 4) تحسين الصور والوسائط

### ما تم تنفيذه

-   إضافة loading/decoding/priority في أهم الصور:
    -   resources/views/components/website/components/news-card.blade.php
    -   resources/views/website/article-details.blade.php
    -   resources/views/website/football-matches.blade.php
    -   resources/views/website/tickets-history.blade.php
    -   resources/views/website/order-confirmation.blade.php

### Naming convention مقترح للصور

-   صيغة موحدة:
    -   team-name-vs-team-name-ticketgoo.webp
    -   league-name-matchday-YYYY-MM-DD.webp
    -   stadium-name-event-banner.webp

### Alt text template

-   صورة مباراة: Team A vs Team B football match ticket banner
-   شعار فريق: Team Name official logo
-   صورة ملعب: Stadium Name during match event

### ضغط الصور (تنفيذ سريع)

-   حوّل JPEG/PNG الكبيرة إلى WebP.
-   استهدف الحجم:
    -   Hero image: اقل من 250KB
    -   Card image: بين 60KB و 120KB
    -   Logos: بين 20KB و 50KB

### أمر تنفيذ مباشر لضغط الصور

تمت إضافة أمر Artisan مخصص:

```bash
# معاينة فقط بدون كتابة (موصى بها أولا)
php artisan seo:optimize-images --path=public/website-assets --dry-run

# تنفيذ فعلي مع الجودة الافتراضية
php artisan seo:optimize-images --path=public/website-assets

# تنفيذ بجودة مخصصة
php artisan seo:optimize-images --path=public/website-assets --quality=80 --max-width=1920 --max-height=1920
```

ملاحظة: الأمر لا يعيد كتابة أي صورة إذا كان الحجم الجديد اكبر أو مساوي للحجم الأصلي.

## 5) الروابط الداخلية والخارجية

### خطة الربط الداخلي (Internal Linking)

-   من الصفحة الرئيسية:
    -   روابط واضحة إلى football-matches, leagues, teams, news.
-   من صفحة الخبر:
    -   روابط داخل المقال إلى football-matches + teams + leagues.
-   من صفحة المباراة:
    -   روابط إلى league page + team pages + related news.
-   من صفحات الفرق:
    -   روابط إلى مباريات الفريق والدوريات ذات الصلة.

### روابط خارجية موثوقة (External)

استخدم فقط عند وجود سياق تحريري مناسب:

-   https://www.fifa.com
-   https://www.uefa.com
-   https://www.theifab.com
-   https://www.premierleague.com

## 6) SEO تقني

### robots.txt

تم تحسينه في public/robots.txt مع:

-   Allow: /
-   Disallow لمسارات private
-   إضافة Sitemap URL

### sitemap.xml

تم إنشاء sitemap ديناميكي:

-   endpoint: /sitemap.xml
-   يشمل صفحات static + pages + news + event pages

### SSL و HTTPS

تم تفعيل خيار FORCE_HTTPS في:

-   config/app.php
-   .env.example
-   .env.production.example

### Mobile-friendly

-   القوالب الحالية تعتمد responsive classes.
-   يوصى بقياس Core Web Vitals فعليا عبر PageSpeed Insights.

### سرعة التحميل وتقليل CSS/JS غير الضروري

تم تنفيذ تحميل مشروط lazy للملفات عبر:

-   resources/js/app.js

## 7) خطة المتابعة والتحليل

## أدوات ضرورية

-   Google Analytics 4
-   Google Search Console
-   Google Tag Manager (اختياري)
-   Ahrefs أو Semrush أو SERanking لتتبع الكلمات

## خطة متابعة أسبوعية

-   أسبوعيا:
    -   فحص الصفحات المفهرسة في GSC
    -   تتبع CTR و Average Position
    -   مراجعة صفحات هبوط الزيارات
-   كل اسبوعين:
    -   تحديث meta للصفحات ضعيفة الأداء
    -   تحسين internal links داخل الأخبار والصفحات المهمة
-   شهريا:
    -   مراجعة Core Web Vitals
    -   تقرير الكلمات الصاعدة والهابطة

## KPIs مستهدفة (90 يوم)

-   زيادة الظهور العضوي (Impressions) بنسبة 30-60%
-   رفع CTR للصفحات الأساسية إلى 3-8%
-   تحسين متوسط ترتيب الكلمات الأساسية إلى Top 10-20
-   تقليل الصفحات ذات Performance ضعيف على الموبايل

## أوامر تشغيل سريعة بعد النشر

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

ثم اختبر:

-   /sitemap.xml
-   /robots.txt
-   الصفحات الرئيسية مع View Source للتأكد من meta/canonical/schema

## ملاحظات تشغيلية مهمة

-   غيّر رابط sitemap في robots.txt إلى الدومين النهائي إذا اختلف عن ticketgoo.com.
-   تأكد من عدم منع ملفات CSS/JS أو الصور داخل robots.
-   راقب صفحات noindex (login/profile/orders/search) للتأكد أنها لا تظهر في نتائج البحث.
