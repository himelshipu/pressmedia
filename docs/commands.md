# কমান্ডের তালিকা

সব কমান্ড প্রজেক্ট ফোল্ডারে (`/var/www/pressmedia`) চালাবেন।

## প্রতিদিনের কাজ (লোকাল)

| কমান্ড | কী করে | কখন |
|---|---|---|
| `npm run dev` | CSS/JS বদল সাথে সাথে দেখায় | কাজ করার সময় চালু রাখবেন |
| `sudo -u www-data php artisan schedule:work` | ছবির ছোট সাইজ বানায়, নির্ধারিত সময়ের খবর প্রকাশ করে | ছবি আপলোড বা নির্ধারিত প্রকাশ দেখার সময় |
| `npm run build` | চূড়ান্ত CSS/JS বানায় | `npm run dev` বন্ধ রেখে সাইট দেখতে হলে |

সাইট: `http://pressmedia.local` · অ্যাডমিন: `http://pressmedia.local/admin`

## নতুন কোড আসার পরে

| কমান্ড | কখন |
|---|---|
| `composer install` | `composer.json` বদলালে |
| `npm install` | `package.json` বদলালে |
| `php artisan migrate` | নতুন migration এলে |
| `php artisan optimize:clear` | পুরনো কিছু দেখালে (ক্যাশ মোছে) |

## সাইট সেটআপ ও সেটিংস

| কমান্ড | কী করে |
|---|---|
| `php artisan site:install` | খালি ডাটাবেসে প্রথমবার সেটআপ (একবারই; ব্রাউজারে `/install`-ও একই কাজ) |
| `sudo -u www-data php artisan site:set features.events on` | কোনো ফিচার চালু বা বন্ধ (`on` / `off`) |
| `sudo -u www-data php artisan site:set user_limit 10` | ইউজার সীমা (`null` দিলে সীমা নেই) |
| `sudo -u www-data php artisan site:set home_layout magazine` | হোমপেজ লেআউট: `classic`, `magazine`, `modern` |
| `sudo -u www-data php artisan db:seed --class=DemoSeeder` | নকশা দেখার ডেমো পত্রিকা (৪০ খবর, ৬ প্রতিবেদক) বসায়; আবার চালালে আগেরটা সরিয়ে নতুন বসায়। **হোমপেজ সেকশন আর সাইটের নাম/যোগাযোগ বদলে দেয়।** আসল সাইটে চালাবেন না |
| `php artisan db:seed --class=DefaultHomeSectionsSeeder` | ডিফল্ট হোমপেজ সেকশন বসায় (সেকশন আগে থেকে থাকলে কিছু করে না) |
| `php artisan news:publish-due` | সময় হয়ে যাওয়া নির্ধারিত খবর হাতে প্রকাশ (সাধারণত নিজে থেকে হয়) |
| `php artisan views:flush` | Redis-এ জমা ভিউ সংখ্যা ডাটাবেসে লেখে (scheduler প্রতি ৫ মিনিটে নিজে চালায়; Redis না থাকলে লাগে না) |
| `php artisan webpush:vapid` | **Web Push চালু করতে:** সাইটপ্রতি একবার কী বানিয়ে `.env`-এ লেখে। পরে বদলালে সব গ্রাহক হারাবে; push শুধু https সাইটে চলে |
| `php artisan scout:import "App\\Models\\News"` | **শুধু VPS (Meilisearch):** আগের সব খবর সার্চে তোলে; নতুন সাইটে বা সার্চ সার্ভার বদলালে একবার |
| `php artisan scout:sync-index-settings` | **শুধু VPS:** সার্চের সেটিং পাঠায়; `config/scout.php` বদলালে |

ডেমোর ছবি রাখবেন `storage/app/demo-images`-এ (JPG/PNG/WebP)। `reporter` দিয়ে শুরু নামের ফাইল প্রতিবেদকের ছবি হয়, বাকিগুলো খবরের ছবি। ছবি না থাকলে রঙিন গ্রেডিয়েন্ট দেখায়।

সোশ্যাল লিংক আর লোগোও `site:set` দিয়ে: `facebook_url`, `youtube_url`, `x_url`, `instagram_url`, `logo` (`storage/app/public`-এর ভেতরের পথ)।

ফিচারের নাম ভুল দিলে কমান্ডটা সঠিক নামের তালিকা দেখায়।
`sudo -u www-data` দেওয়া হয় কারণ ক্যাশ ফাইলগুলোর মালিক ওয়েব সার্ভার।

### "Permission denied" (laravel.log বা cache) দেখালে

ওই ফাইলগুলো ওয়েব সার্ভারের তৈরি। কমান্ডটার আগে `sudo -u www-data` দিয়ে চালান।

## ব্রাউজার থেকে (টার্মিনাল ছাড়া)

| কোথায় | কী করা যায় |
|---|---|
| `/admin/settings` (Admin) | নাম, লোগো, ফেভিকন, যোগাযোগ, সোশ্যাল লিংক, মেনু, ফুটার |
| `/admin/system` (শুধু Superadmin) | লেআউট, হেডার, থিম রং, ফিচার, প্যাকেজের মেয়াদ, ইউজার সীমা, **Run update**, **Clear cache** |

**Run update** চালায় `migrate --force`, `optimize:clear`, আর শুধু আসল সাইটে (`APP_ENV=production`) `optimize`।

লোকালে কখনো `php artisan optimize` বা `config:cache` চালাবেন না। চালালে টেস্ট আপনার আসল ডাটাবেস ব্যবহার করে সব ডেটা মুছে দিতে পারে। চালিয়ে ফেললে আগে `php artisan optimize:clear`।

## স্পিড যাচাই

| কমান্ড | কী করে | কখন |
|---|---|---|
| `npx --yes lighthouse http://pressmedia.local --view` | মোবাইল স্কোর (লক্ষ্য ৯০+) | পাবলিক পেজ বড় আকারে বদলালে। আগে `npm run dev` বন্ধ করে `npm run build` |

`.env`-এ `CLOUDFLARE_API_TOKEN` আর `CLOUDFLARE_ZONE_ID` দিলে খবর বদলালে Cloudflare ক্যাশ নিজে থেকে মোছে; খালি থাকলে কিছু হয় না।

## টেস্ট ও কোড যাচাই

| কমান্ড | কী করে | কখন |
|---|---|---|
| `php artisan test tests/Feature/NewsTest.php` | শুধু একটা অংশের টেস্ট | প্রতিটা টাস্কের পরে |
| `composer test` | সব PHP টেস্ট | ধাপের শেষে |
| `composer lint` | কোড স্টাইল (Pint) ও Larastan | ধাপের শেষে |
| `composer format` | কোড স্টাইল নিজে ঠিক করে | lint আটকালে |
| `npm test` | বিজয় কনভার্টারের টেস্ট | কনভার্টার বদলালে, ধাপের শেষে |

## ডিজাইন মিলিয়ে দেখা

| কমান্ড | কী করে | কখন |
|---|---|---|
| `npm run shots` | হোম (তিন লেআউট), একটা খবর, অর্থনীতি পেজ আর অ্যাডমিনের পাঁচটা পাতার স্ক্রিনশট `storage/screenshots`-এ রাখে, সাথে ডিজাইন HTML-এরও। অ্যাডমিনের জন্য `.env`-এ `DEMO_ADMIN_PASSWORD` বসিয়ে একবার DemoSeeder চালাতে হয় | পাবলিক বা অ্যাডমিন UI বদলালে |
| `npx playwright install chromium` | স্ক্রিনশটের ব্রাউজার নামায় | নতুন কম্পিউটারে একবার |

লোকালে `http://pressmedia.local/?layout=magazine` (বা `modern`) দিলে সেটিং না বদলেই অন্য লেআউট দেখা যায়।

## সাবধান

`php artisan migrate:fresh` বা `migrate:reset` **ডাটাবেসের সব ডেটা মুছে দেয়**। আসল ডেটা থাকলে চালাবেন না।
