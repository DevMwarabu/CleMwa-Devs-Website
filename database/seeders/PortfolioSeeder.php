<?php

namespace Database\Seeders;

use App\Models\FlagshipProduct;
use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Fills in the rest of the portfolio: screenshots, platforms, live links and
 * full write-ups for MagdaPOS, MagdaPOS Worker, Gymqora, Clem Pay, Vendility,
 * plus new entries for Bree Match, Urban Green Landscapes, NVS Travel and
 * ChamaSphere.
 *
 * Idempotent: projects match on slug, products on title. Existing logos and
 * client names are kept. Screens live in public/images/projects/{slug}.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $url = rtrim(config('app.url'), '/');
        $shots = fn (string $slug, int $count) => collect(range(1, $count))
            ->map(fn ($i) => sprintf('%s/images/projects/%s/%02d.webp', $url, $slug, $i))
            ->all();
        $productLogo = fn (string $title) => FlagshipProduct::where('title', $title)->value('image_url');

        $projects = [
            [
                'slug' => 'magdapos-cloud-system',
                'product' => 'MagdaPOS',
                'project' => [
                    'title' => 'MagdaPOS',
                    'short_description' => 'Point of sale for shops, restaurants and bars, on every device.',
                    'project_type' => 'SaaS',
                    'industry' => 'Retail & Hospitality',
                    'completion_year' => '2023',
                    'live_url' => 'https://magdapos.com',
                    'platforms' => ['Web', 'Android', 'iOS', 'Windows', 'macOS'],
                    // MagdaPOS Worker phone app first, then the web and iPad screens.
                    'gallery' => [...$shots('magdapos-worker-app', 6), ...array_slice($shots('magdapos-cloud-system', 7), 0, 6)],
                    'technologies' => ['Laravel', 'React', 'Flutter', '.NET (WPF)', 'PostgreSQL', 'Redis', 'WebSockets'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://magdapos.com'],
                        ['label' => 'Web POS', 'url' => 'https://pos.magdapos.com/login'],
                        ['label' => 'Sell terminal', 'url' => 'https://sell.magdapos.com'],
                        ['label' => 'Windows', 'url' => 'https://magdapos.com/storage/downloads/MagdaPOS-Terminal-Setup-1.4.2.exe'],
                        ['label' => 'macOS', 'url' => 'https://magdapos.com/storage/downloads/MagdaPOS-Terminal-1.4.2.dmg'],
                        ['label' => 'App Store', 'url' => 'https://apps.apple.com/us/app/magdapos-worker/id6803140068'],
                        ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.magdapos.worker.magdapos_worker'],
                    ],
                    'description' => '<p>MagdaPOS is a cloud point-of-sale system for retail shops, bars and restaurants. One account covers counter sales, table and waiter service with orders sent to the kitchen, stock, staff and shifts, and the reports owners need to see every till at once.</p><p>It runs wherever a business sells: in the browser, as a desktop terminal for Windows and macOS that prints receipts and kitchen tickets straight to the printer, as a native Windows till app that keeps selling offline, and as the MagdaPOS Worker app for Android and iOS on the shop floor. Every device talks to the same backend, so a sale on one shows up on all the others straight away.</p>',
                    'challenge' => '<p>Small and growing businesses in Kenya run on a mix of tills, notebooks and spreadsheets. Owners with more than one shop or a busy bar had no live view of sales, stock or staff, and most POS systems only worked on one kind of device.</p>',
                    'solution' => '<p>A single platform with three ways of working (counter, waiter and back office) and an app for every device: web, Windows, macOS, Android and iOS. Shifts, floats and end-of-day reconciliation are built in, and the desktop and mobile apps keep working when the internet drops.</p>',
                    'results' => '<p>MagdaPOS is live at magdapos.com, with the web POS, the Windows and macOS terminals and the Worker app on the App Store and Google Play all running on one shared backend.</p>',
                    'features_delivered' => [
                        'Counter (till) sales and waiter mode with table and kitchen routing',
                        'Web POS plus desktop terminals for Windows and macOS',
                        'Native Windows till app with offline selling and sync',
                        'Worker app for Android and iOS with barcode scanning',
                        'Silent printing of receipts and station tickets',
                        'Multi-shop accounts with shop-specific pricing',
                        'Shifts, floats and end-of-day reconciliation',
                        'Real-time sales, profit and stock reports',
                    ],
                ],
            ],
            [
                'slug' => 'magdapos-worker-app',
                'product' => 'MagdaPOS Worker App',
                'project' => [
                    'title' => 'MagdaPOS Worker App',
                    'short_description' => 'A Flutter companion app to MagdaPOS for searching, scanning and managing shop products and inventory, online or offline.',
                    'project_type' => 'Mobile App',
                    'industry' => 'Retail & Hospitality',
                    'completion_year' => '2026',
                    'live_url' => 'https://play.google.com/store/apps/details?id=com.magdapos.worker.magdapos_worker',
                    'platforms' => ['Android', 'iOS'],
                    'gallery' => $shots('magdapos-worker-app', 6),
                    'links' => [
                        ['label' => 'App Store', 'url' => 'https://apps.apple.com/us/app/magdapos-worker/id6803140068'],
                        ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.magdapos.worker.magdapos_worker'],
                        ['label' => 'MagdaPOS website', 'url' => 'https://magdapos.com'],
                    ],
                    'challenge' => '<p>Shop staff needed to look up prices, receive stock and ring up sales from the floor, not only from the till, and to keep working when the connection was poor.</p>',
                    'solution' => '<p>A Flutter app for Android and iOS that keeps the product catalogue and cart on the device, scans barcodes and QR codes with the camera, and syncs every sale and stock change back to MagdaPOS once it is online.</p>',
                    'results' => '<p>The MagdaPOS Worker app is live on the App Store and Google Play and is used alongside the MagdaPOS web and desktop terminals.</p>',
                ],
            ],
            [
                'slug' => 'gymeqora',
                'product' => 'Gymeqora',
                'product_title' => 'Gymqora',
                'project' => [
                    'title' => 'Gymqora',
                    'short_description' => 'Your gym, in one app.',
                    'project_type' => 'SaaS',
                    'industry' => 'Fitness',
                    'completion_year' => '2026',
                    'live_url' => 'https://www.gymqora.com',
                    'platforms' => ['Android', 'iOS', 'Apple Watch', 'Wear OS', 'Web'],
                    'gallery' => $shots('gymeqora', 10),
                    'technologies' => ['Laravel', 'React', 'TypeScript', 'Flutter', 'SwiftUI', 'Kotlin', 'PostgreSQL', 'Redis'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://www.gymqora.com'],
                        ['label' => 'Web app', 'url' => 'https://www.gymqora.com/login'],
                        ['label' => 'App Store', 'url' => 'https://apps.apple.com/ke/app/gymqora/id6821702641'],
                        ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.gymverse.gymverse_member&hl=en'],
                    ],
                    'description' => '<p>Gymqora puts the whole gym in one app. Members find a gym near them, join and pay by M-Pesa or card, check in with a QR code, book classes and track every workout. Gym owners, staff and trainers run members, payments, classes and the shop from one web dashboard.</p><p>It ships as a member app for Android and iOS, companion apps for Apple Watch and Wear OS that log workouts from the wrist, and a web platform for gyms, trainers and the Gymqora team.</p>',
                    'challenge' => '<p>Gyms in Kenya track memberships in notebooks and chase payments on WhatsApp, while members have no easy way to compare gyms, pay or follow their progress.</p>',
                    'solution' => '<p>A multi-tenant platform with a member app, watch apps and a web dashboard on one backend. M-Pesa and card payments, QR check-in and class bookings flow straight into the owner\'s reports.</p>',
                    'results' => '<p>Gymqora is live on the App Store and Google Play, with the web platform at gymqora.com.</p>',
                    'features_delivered' => [
                        'Find and join gyms, pay by M-Pesa or card',
                        'QR code check-in at the door',
                        'Class booking and personal trainer marketplace',
                        'Workout logging, goals and body metrics',
                        'Apple Watch and Wear OS companion apps',
                        'Gym shop for supplements and apparel',
                        'Owner dashboard for members, payments, classes and staff',
                    ],
                ],
            ],
            [
                'slug' => 'clem-pay',
                'product' => 'Clem Pay',
                'project' => [
                    'title' => 'Clem Pay',
                    'short_description' => 'Send, receive and protect your deals, for half the usual fees.',
                    'project_type' => 'Web App',
                    'industry' => 'Fintech',
                    'completion_year' => '2026',
                    'live_url' => 'https://clempay.com',
                    'platforms' => ['Web', 'Android', 'iOS'],
                    'gallery' => $shots('clem-pay', 4),
                    'technologies' => ['Laravel', 'React', 'PostgreSQL', 'M-Pesa Daraja API'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://clempay.com'],
                    ],
                    'description' => '<p>Clem Pay is a digital payments platform for Kenya. People send and receive money, buy airtime and pay for goods and services with fees about half of what they usually pay, and SafePay holds the money until both sides of a deal are happy.</p><p>It runs in the browser and installs on Android and iOS as an app from the home screen.</p>',
                    'challenge' => '<p>Mobile money is everywhere in Kenya, but fees add up quickly and buying from a stranger online still means trusting them to deliver after you pay.</p>',
                    'solution' => '<p>A payments platform with free transfers between Clem Pay users, lower M-Pesa fees and SafePay, which releases the money only when the buyer confirms the goods arrived.</p>',
                    'results' => '<p>Clem Pay is live at clempay.com.</p>',
                    'features_delivered' => [
                        'Free transfers between Clem Pay users',
                        'Direct M-Pesa transfers at lower fees',
                        'SafePay buyer protection for online deals',
                        'Zero-fee airtime for Safaricom, Airtel and Telkom',
                        'Clear fee table compared with standard rates',
                        'Installable app for Android and iOS',
                    ],
                ],
            ],
            [
                'slug' => 'vendility-pos',
                'product' => 'Vendility POS',
                'project' => [
                    'title' => 'Vendility POS',
                    'project_type' => 'Mobile App',
                    'short_description' => 'Run your whole business from one app.',
                    'industry' => 'Retail',
                    'completion_year' => '2026',
                    'live_url' => 'https://vendora.magdapos.com',
                    'platforms' => ['Android', 'iOS', 'Web'],
                    'gallery' => $shots('vendility-pos', 6),
                    'technologies' => ['Flutter', 'Laravel', 'PostgreSQL', 'SQLite'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://vendora.magdapos.com'],
                        ['label' => 'App Store', 'url' => 'https://apps.apple.com/us/app/vendility-pos/id6799437523'],
                        ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.vendora.vendora'],
                    ],
                    'description' => '<p>Vendility is a point-of-sale and business app for retail shops, restaurants, pharmacies, salons and service businesses. Owners ring up sales, manage stock and suppliers, run their team and see the day\'s numbers from one app on their phone or tablet.</p><p>It is available for Android and iOS, with a website at vendora.magdapos.com.</p>',
                    'challenge' => '<p>Small businesses need more than a cash register, but most POS systems are built for one kind of shop and stop working when the internet does.</p>',
                    'solution' => '<p>One app that adapts to the type of business, with checkout that works offline and syncs when the connection returns, plus stock, team and reports in the same place.</p>',
                    'results' => '<p>Vendility is live on the App Store and Google Play.</p>',
                    'features_delivered' => [
                        'Fast checkout with discounts, split payments and receipts',
                        'Works offline and syncs automatically',
                        'Real-time stock levels and low-stock alerts',
                        'Suppliers, categories and product variants',
                        'Team accounts with roles',
                        'Daily, weekly and monthly sales reports',
                    ],
                ],
            ],
            [
                'slug' => 'bree-match',
                'product' => 'Bree Match',
                'project' => [
                    'title' => 'Bree Match',
                    'short_description' => 'Meaningful connections, thoughtfully matched.',
                    'project_type' => 'Web App',
                    'industry' => 'Social',
                    'completion_year' => '2026',
                    'client_name' => 'Breematch.com',
                    'live_url' => 'https://breematch.com',
                    'platforms' => ['Web'],
                    'gallery' => $shots('bree-match', 4),
                    'technologies' => ['Laravel', 'React', 'PostgreSQL'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://breematch.com'],
                    ],
                    'description' => '<p>Bree Match is a dating platform that helps people find compatible connections through thoughtful profiles, shared preferences and a guided way of getting to know each other.</p>',
                    'challenge' => '<p>Most dating apps reward endless swiping. People looking for something serious wanted fewer, better matches and to feel safe while meeting someone new.</p>',
                    'solution' => '<p>Matching built on detailed profiles and preferences, controlled membership, and safety and privacy tools on every step of a conversation.</p>',
                    'results' => '<p>Bree Match is live at breematch.com.</p>',
                    'features_delivered' => [
                        'Detailed profiles and compatibility matching',
                        'Better profiles with prompts and verification',
                        'Controlled membership',
                        'Privacy-first settings and safety tools',
                        'Member reviews and feedback',
                    ],
                ],
            ],
            [
                'slug' => 'urban-green-landscapes',
                'product' => 'Urban Green Landscapes',
                'project' => [
                    'title' => 'Urban Green Landscapes',
                    'short_description' => 'Landscaping, nursery and maintenance, online.',
                    'project_type' => 'Website',
                    'industry' => 'Landscaping',
                    'completion_year' => '2026',
                    'client_name' => 'Urban Green Landscapes',
                    'live_url' => 'https://www.urbangreen.co.ke',
                    'platforms' => ['Web'],
                    'gallery' => $shots('urban-green-landscapes', 4),
                    'technologies' => ['Next.js', 'React', 'Tailwind CSS', 'Prisma'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://www.urbangreen.co.ke'],
                    ],
                    'description' => '<p>A website for Urban Green Landscapes, a Kenyan landscaping company that designs, builds and maintains gardens and outdoor spaces. It presents their services and past projects, and showcases plants and supplies from their nursery.</p>',
                    'challenge' => '<p>Urban Green\'s work is visual, but the business had no place online that showed its projects, services and nursery in a way that brought in new clients.</p>',
                    'solution' => '<p>A fast, photo-led site with clear service pages, a project gallery and a nursery section, built so the team can update content themselves.</p>',
                    'results' => '<p>The site is live at urbangreen.co.ke.</p>',
                    'features_delivered' => [
                        'Photo-led home page and project gallery',
                        'Service pages for design, implementation and maintenance',
                        'Nursery and plant supply highlights',
                        'Enquiry and quote requests',
                        'Mobile-first, fast-loading pages',
                    ],
                ],
            ],
            [
                'slug' => 'nvs-travel',
                'product' => null,
                'project' => [
                    'title' => 'NVS Travel',
                    'short_description' => 'Visa assistance and travel concierge.',
                    'project_type' => 'Web App',
                    'industry' => 'Travel',
                    'completion_year' => '2026',
                    'client_name' => 'NVS Travel',
                    'live_url' => 'https://nvstravel.com',
                    'image_url' => "$url/images/products/nvs-travel.webp",
                    'platforms' => ['Web'],
                    'gallery' => $shots('nvs-travel', 4),
                    'technologies' => ['Next.js', 'React', 'TypeScript', 'PostgreSQL'],
                    'links' => [
                        ['label' => 'Website', 'url' => 'https://nvstravel.com'],
                    ],
                    'description' => '<p>NVS Travel is a travel concierge in Kenya. On the public site customers request visa assistance, flights, hotel stays and places on upcoming retreats and getaways, and the NVS team handles every request in a separate admin app.</p>',
                    'challenge' => '<p>Travel requests came in by phone and WhatsApp, with no single place to see what each customer needed or where their visa or booking stood.</p>',
                    'solution' => '<p>A public site with request forms for each service and a matching admin app where the owner and staff follow each lead from first message to finished trip.</p>',
                    'results' => '<p>The site is live at nvstravel.com.</p>',
                    'features_delivered' => [
                        'Request forms for visas, flights, hotels and full packages',
                        'Featured hotels and upcoming retreats',
                        'Admin app for leads, requests and follow-up',
                        'Appointment booking',
                        'WhatsApp contact on every page',
                    ],
                ],
            ],
            [
                'slug' => 'chamasphere',
                'product' => 'ChamaSphere',
                'project' => [
                    'title' => 'ChamaSphere',
                    'short_description' => 'Your savings group, clear to every member.',
                    'project_type' => 'SaaS',
                    'industry' => 'Fintech',
                    'completion_year' => '2026',
                    'client_name' => 'CleMwa Developers',
                    'live_url' => null,
                    'status' => 'ongoing',
                    'image_url' => "$url/images/products/chamasphere.webp",
                    'platforms' => ['Web', 'Android', 'iOS'],
                    'gallery' => $shots('chamasphere', 5),
                    'technologies' => ['Laravel', 'Next.js', 'SwiftUI', 'Kotlin', 'PostgreSQL'],
                    'links' => [],
                    'description' => '<p>ChamaSphere is a digital home for community savings groups (chamas). It covers group administration, contributions, rotating savings, loan records, a double-entry ledger, rules and meetings, so every member can see exactly where the group stands.</p><p>It is in development, starting with the web app, followed by native apps for Android and iOS. ChamaSphere keeps the records; it does not hold group money.</p>',
                    'challenge' => '<p>Chamas run on trust, but their records usually live in one treasurer\'s notebook or a WhatsApp group. Members cannot easily check contributions or loans, and disputes are hard to settle.</p>',
                    'solution' => '<p>Shared, auditable records for every group, with roles for officials, clear rules and a full history members can see for themselves.</p>',
                    'results' => '<p>ChamaSphere is in development.</p>',
                    'features_delivered' => [
                        'Group set-up with roles for officials and members',
                        'Contributions and rotating savings',
                        'Loan records with a double-entry ledger',
                        'Group rules, sanctions and approvals',
                        'Member verification and invitations',
                        'Full audit history',
                    ],
                ],
            ],
        ];

        foreach ($projects as $entry) {
            $data = $entry['project'];

            if ($entry['product']) {
                $names = array_filter([$entry['product'], $entry['product_title'] ?? null]);
                $product = FlagshipProduct::whereIn('title', $names)->first()
                    ?? new FlagshipProduct(['title' => $entry['product_title'] ?? $entry['product']]);
                $product->title = $entry['product_title'] ?? $entry['product'];
                $product->fill([
                    'platforms' => $data['platforms'],
                    'links' => $data['links'],
                    'details_link' => '/projects/'.$entry['slug'],
                ]);
                if (! empty($data['live_url'])) {
                    $product->demo_link = $data['live_url'];
                }
                if (! $product->exists) {
                    $product->fill([
                        'description' => $data['short_description'] ?? '',
                        'image_url' => $data['image_url'] ?? null,
                        'theme_color' => 'teal',
                        'is_live' => ($data['status'] ?? 'completed') !== 'ongoing',
                    ]);
                }
                $product->save();

                if (empty($data['image_url'])) {
                    $data['image_url'] = $productLogo($product->title);
                }
            }

            $project = Project::firstOrNew(['slug' => $entry['slug']]);
            if (! $project->exists) {
                $data += [
                    'tags' => [],
                    'status' => 'completed',
                    'is_featured' => true,
                    'requires_quote' => false,
                    'delay' => 0,
                ];
            } elseif ($project->image_url) {
                unset($data['image_url']);
            }
            $project->fill($data)->save();
        }

        // Portfolio order: flagship work first.
        $order = ['magdapos-cloud-system', 'luro', 'gymeqora', 'luro-ops', 'vendility-pos', 'beadzle', 'bao', 'ludo7',
            'clem-pay', 'magdapos-worker-app', 'siku', 'chamasphere', 'bree-match', 'urban-green-landscapes',
            'nvs-travel', 'clemwa-pms'];
        foreach ($order as $i => $slug) {
            Project::where('slug', $slug)->update(['delay' => $i + 1]);
        }

        // MagdaPOS uses its app icon rather than a screenshot as its logo.
        $magdaLogo = "$url/images/products/magdapos.webp";
        Project::where('slug', 'magdapos-cloud-system')->update(['image_url' => $magdaLogo]);
        FlagshipProduct::where('title', 'MagdaPOS')->update(['image_url' => $magdaLogo]);
    }
}
