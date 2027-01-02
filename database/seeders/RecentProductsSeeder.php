<?php

namespace Database\Seeders;

use App\Models\FlagshipProduct;
use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Adds the latest CleMwa apps (Luro, Luro Ops, Beadzle, Bao, Ludo7, Siku) as both
 * Apps & Solutions entries and portfolio projects, with full write-ups and
 * screenshot galleries.
 *
 * Idempotent: matches on title (products) and slug (projects), so it is
 * safe to run again. Images live in public/images/products (logos) and
 * public/images/projects/{slug} (screens).
 */
class RecentProductsSeeder extends Seeder
{
    public function run(): void
    {
        $url = rtrim(config('app.url'), '/');
        $logo = fn (string $slug) => "$url/images/products/$slug.webp";
        $shots = fn (string $slug, int $count) => collect(range(1, $count))
            ->map(fn ($i) => sprintf('%s/images/projects/%s/%02d.webp', $url, $slug, $i))
            ->all();

        $apps = [
            [
                'title' => 'Luro',
                'slug' => 'luro',
                'client' => 'Luro.pro',
                'tagline' => 'Laundry, picked up and delivered.',
                'summary' => "Laundry, picked up and delivered.\nFind a laundromat near you, book a pickup, track your order live, talk to your rider and pay in the app.",
                'type' => 'Marketplace',
                'industry' => 'Home Services',
                'year' => '2020',
                'revamped' => '2026',
                'live' => true,
                'url' => 'https://luro.pro',
                'theme' => 'teal',
                'gallery' => $shots('luro', 8),
                'technologies' => ['Laravel', 'Flutter', 'PostgreSQL', 'Redis', 'Laravel Reverb', 'WebRTC', 'Next.js'],
                'platforms' => ['Android', 'iOS', 'Web'],
                'links' => [
                    ['label' => 'Website', 'url' => 'https://luro.pro'],
                    ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.luro.app.luro&hl=en'],
                    ['label' => 'App Store', 'url' => 'https://apps.apple.com/ke/app/luro-laundry-home-cleaning/id6842463607'],
                ],
                'description' => '<p>Luro is a laundry marketplace for Kenya. Customers find laundromats near them, book a pickup or let the platform dispatch one, follow their order live on a map, talk to their rider inside the app and pay without leaving it.</p><p>Luro runs on Android, iOS and the web. Behind the customer app sit three more products: a web dashboard where laundromat owners run their branches, workers and subscriptions, Luro Console, the web app the Luro team uses to run the platform, and Luro Ops, the Android and iOS app riders, staff and managers use every day.</p>',
                'challenge' => '<p>Getting laundry done in Kenyan cities means phone calls, guesswork on prices and no idea when clothes will come back. Laundromats, for their part, track orders on paper and WhatsApp, and lose customers they cannot reach.</p>',
                'solution' => '<p>One platform for every side of the order: a customer app for booking and tracking, an operations app for riders and staff, and a dashboard for owners. Orders, payments and live location stay in sync across all three in real time.</p>',
                'features' => [
                    'Nearby laundromats with prices, reviews and opening hours',
                    'Book a pickup or let the platform dispatch the nearest branch',
                    'Live order tracking with the rider on the map',
                    'In-app voice calls between customer and rider',
                    'Card and M-Pesa payments with a built-in wallet',
                    'Subscriptions, drop-off passes and campaigns',
                    'Owner dashboard for branches, staff and payouts',
                    'Branded email and push notifications at every step',
                ],
                'results' => '<p>Luro is live on Google Play and the App Store, with customers, riders and laundromat owners all working from the same real-time system.</p>',
            ],
            [
                'title' => 'Luro Ops',
                'slug' => 'luro-ops',
                'client' => 'Luro.pro',
                'tagline' => 'Your whole laundromat in one app.',
                'summary' => "Your whole laundromat in one app.\nOrders, team and money across every branch, for the riders, staff and managers who run Luro laundromats.",
                'type' => 'Mobile App',
                'industry' => 'Home Services',
                'year' => '2026',
                'live' => true,
                'url' => 'https://luro.pro',
                'theme' => 'teal',
                'gallery' => $shots('luro-ops', 7),
                'technologies' => ['Flutter', 'Laravel', 'PostgreSQL', 'Laravel Reverb'],
                'platforms' => ['Android', 'iOS'],
                'links' => [
                    ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.luro.lurocleaner&hl=en'],
                    ['label' => 'App Store', 'url' => 'https://apps.apple.com/ke/app/luro-ops/id6842750710'],
                ],
                'description' => '<p>Luro Ops is the working app for everyone who runs a Luro laundromat. Riders get pickup requests and navigate to customers, staff process and hand over orders, and managers see the day\'s sales, rota and earnings for every branch in one place.</p>',
                'challenge' => '<p>A laundromat\'s day moves fast: new pickups, orders at different stages, staff on different shifts and cash coming in from several branches. Owners needed one view of all of it, and their teams needed a simple tool they could use on the move.</p>',
                'solution' => '<p>A single app with a view for each role. Riders see requests and routes, staff see the order queue, and managers see sales, reports and the team rota, all updating live with the customer app.</p>',
                'features' => [
                    'Live pickup requests with ringing alerts for riders',
                    'Order queue from pickup to delivery',
                    'Point-of-sale for walk-in customers',
                    'Daily overview of orders and sales per branch',
                    'Staff rota and shift planning',
                    'Reports and earnings for managers',
                    'Secure hand-over codes for every order',
                ],
                'results' => '<p>Luro Ops is live on Google Play and the App Store and is used by Luro laundromat teams every day.</p>',
            ],
            [
                'title' => 'Beadzle',
                'slug' => 'beadzle',
                'tagline' => 'A colourful 3D bead puzzle game.',
                'summary' => "A colourful 3D bead block-puzzle game.\nPlace, match and clear strands of beads, finish pictures and challenge friends.",
                'type' => 'Mobile Game',
                'industry' => 'Gaming',
                'year' => '2026',
                'live' => true,
                'url' => 'https://beadzle.top',
                'theme' => 'orange',
                'gallery' => $shots('beadzle', 7),
                'technologies' => ['Unity', 'C#', 'Next.js', 'PostgreSQL', 'Firebase'],
                'platforms' => ['Android', 'Web'],
                'links' => [
                    ['label' => 'Website', 'url' => 'https://beadzle.top'],
                    ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.clemwadevelopers.beadzle'],
                ],
                'description' => '<p>Beadzle is a relaxing 3D block-puzzle game built around colourful beads. Players place pieces on the board, clear full strands and slowly reveal bead pictures they can collect in their gallery.</p><p>A web console runs the live side of the game: ads, push notifications, players and seasonal content can all be changed without shipping a new build.</p>',
                'challenge' => '<p>Puzzle games are crowded. Beadzle needed a look and feel of its own, smooth play on low-cost Android phones, and a way to keep the game fresh after launch.</p>',
                'solution' => '<p>A hand-crafted 3D bead style in Unity, tuned to run smoothly on entry-level devices, paired with a console that lets the team run events, missions and campaigns live.</p>',
                'features' => [
                    'Classic block-puzzle play with satisfying strand clears',
                    'Bead pictures to complete and collect',
                    'Daily puzzles, missions and streak rewards',
                    'Challenge a friend with a shareable code',
                    'Leaderboards and seasonal events',
                    'Live operations console for content, ads and push',
                ],
                'results' => '<p>Beadzle is available on Google Play, with new content delivered through its live console.</p>',
            ],
            [
                'title' => 'Bao',
                'slug' => 'bao',
                'tagline' => 'The great board game of seeds and pits.',
                'summary' => "The great board game of seeds and pits.\nFive mancala boards, from easy Kalah to the full game of Bao, with a computer player for every level.",
                'type' => 'Mobile Game',
                'industry' => 'Gaming',
                'year' => '2026',
                'live' => true,
                'url' => 'https://beadzle.top/bao',
                'theme' => 'orange',
                'gallery' => $shots('bao', 7),
                'technologies' => ['Unity', 'C#', 'Node.js'],
                'platforms' => ['Android', 'Web'],
                'links' => [
                    ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.clemwadevelopers.bao'],
                    ['label' => 'Play in browser', 'url' => 'https://beadzle.top/bao'],
                ],
                'description' => '<p>Bao brings the East African board game of seeds and pits to phones and tablets. It includes five mancala boards, from the easy Kalah to the full game of Bao, so new players can learn step by step and experienced players can take on a strong computer opponent.</p>',
                'challenge' => '<p>Bao is loved across East Africa but has complex rules that are usually passed on by playing with someone who already knows them. Most digital versions are hard to learn and do not feel like the real board.</p>',
                'solution' => '<p>A warm, tactile board with real wood and seed textures, guided lessons and a coach that explains moves, and a computer player that adapts from beginner to expert.</p>',
                'features' => [
                    'Five mancala boards, from Kalah to the full game of Bao',
                    'Lessons and a move coach for new players',
                    'Computer opponent with several difficulty levels',
                    'Daily puzzles to sharpen your play',
                    'Play online against friends',
                    'Free sample games in the browser',
                ],
                'results' => '<p>Bao is available on Google Play and can be tried for free in the browser.</p>',
            ],
            [
                'title' => 'Ludo7',
                'slug' => 'ludo7',
                'tagline' => 'The classic, on a real wooden table.',
                'summary' => "The classic, on a real wooden table.\nLudo, Snakes and Ladders and Blockade in 3D, on one phone, against the computer or online with friends.",
                'type' => 'Mobile Game',
                'industry' => 'Gaming',
                'year' => '2026',
                'live' => true,
                'url' => 'https://play.google.com/store/apps/details?id=com.clemwadevelopers.ludo',
                'theme' => 'orange',
                'gallery' => $shots('ludo7', 14),
                'technologies' => ['Unity', 'C#', '.NET', 'Node.js', 'WebSockets', 'SQLite'],
                'platforms' => ['Android'],
                'links' => [
                    ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.clemwadevelopers.ludo'],
                    ['label' => 'Website', 'url' => 'https://beadzle.top/ludo/'],
                ],
                'description' => '<p>Ludo7 is a 3D Ludo game for 2 to 6 players, with Snakes and Ladders and Blockade beside it. The dice tumbles over a wooden board, bumps into the tokens and comes to rest, and the marbles, shells and coins on the table move when they are knocked.</p><p>Families can share one phone without internet, play against the computer, or meet friends online in a room with a code. It is out now on Google Play. The iPhone version is waiting for App Store approval.</p>',
                'challenge' => '<p>Every family plays Ludo by its own rules, and online players need to trust a dice they cannot touch. Ludo7 had to feel like a real table, bend to house rules and stay fair.</p>',
                'solution' => '<p>One rules engine in C# runs in the app and on the server, so a move is judged the same way everywhere. Online, the server rolls the dice. House rules such as blockades and stacks can be switched on or off, and the boards, dice and tokens players unlock never help them win.</p>',
                'features' => [
                    'Three games on one table: Ludo, Snakes and Ladders and Blockade',
                    'Classic Ludo board for four and a round board for six with two dice',
                    'Offline on one phone, or against computer players on four levels',
                    'Online rooms, ranked tables and slow games with a day for each turn',
                    'Friends, clubs, cups and rankings',
                    'Eight short lessons on the real Ludo board',
                    'Boards, dice, tokens and tables to unlock by playing',
                    'Five languages, a sign for each colour and screen reader support',
                ],
                'results' => '<p>Ludo7 is available on Google Play, with the iPhone version waiting for App Store approval.</p>',
            ],
            [
                'title' => 'Siku',
                'slug' => 'siku',
                'tagline' => 'Cycle tracking, made for Kenya.',
                'summary' => "Cycle tracking, made for Kenya.\nTrack your cycle, log how you feel each day and share clear reports with a health worker. Private by design.",
                'type' => 'Mobile App',
                'industry' => 'Health',
                'year' => '2026',
                'live' => false,
                'url' => null,
                'theme' => 'teal',
                'gallery' => $shots('siku', 4),
                'technologies' => ['Flutter', 'Laravel', 'PostgreSQL'],
                'platforms' => ['Android', 'iOS', 'Web'],
                'links' => [],
                'description' => '<p>Siku is a menstrual health app built for Kenya first. It tracks cycles with estimates that are honest about how sure they are, makes daily logging quick, shows patterns from a person\'s own records and produces reports they can take to a health worker.</p><p>It is built for Android and iOS, with a web console the Siku team uses to manage content and support.</p><p>Siku is in development and is being reviewed by clinicians before launch.</p>',
                'challenge' => '<p>Most cycle apps are built for other markets, give predictions without saying how reliable they are, and leave people unsure who can see their data.</p>',
                'solution' => '<p>Clear, local wording, predictions that show their confidence, and privacy built in from the start, with reports designed to support a conversation with a health worker.</p>',
                'features' => [
                    'Cycle ring with period and fertile-window estimates',
                    'Quick daily log for flow, symptoms and mood',
                    'Calendar with day-by-day detail',
                    'Patterns and insights from your own records',
                    'Shareable summary for health workers',
                    'Privacy-first design with full control of your data',
                ],
                'results' => '<p>Siku is in pre-launch testing.</p>',
            ],
        ];

        foreach ($apps as $app) {
            FlagshipProduct::updateOrCreate(
                ['title' => $app['title']],
                [
                    'description' => $app['summary'],
                    'image_url' => $logo($app['slug']),
                    'theme_color' => $app['theme'],
                    'is_live' => $app['live'],
                    'demo_link' => $app['url'],
                    'details_link' => '/projects/'.$app['slug'],
                    'links' => $app['links'],
                    'platforms' => $app['platforms'],
                ]
            );

            Project::updateOrCreate(
                ['slug' => $app['slug']],
                [
                    'title' => $app['title'],
                    'short_description' => $app['tagline'],
                    'description' => $app['description'],
                    'challenge' => $app['challenge'],
                    'solution' => $app['solution'],
                    'results' => $app['results'],
                    'features_delivered' => $app['features'],
                    'gallery' => $app['gallery'],
                    'project_type' => $app['type'],
                    'industry' => $app['industry'],
                    'completion_year' => $app['year'],
                    'revamp_year' => $app['revamped'] ?? null,
                    'image_url' => $logo($app['slug']),
                    'color_theme' => $app['theme'],
                    'technologies' => $app['technologies'],
                    'tags' => [],
                    'live_url' => $app['url'],
                    'links' => $app['links'],
                    'platforms' => $app['platforms'],
                    'client_name' => $app['client'] ?? 'CleMwa Developers',
                    'status' => $app['live'] ? 'completed' : 'ongoing',
                    'is_featured' => true,
                    'requires_quote' => false,
                    'delay' => 0,
                ]
            );
        }
    }
}
