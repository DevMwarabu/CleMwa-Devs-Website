<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Sets up the personal portfolio (mwarabu.clemwadevelopers.com), which reads
 * its projects from this database through /api/portfolio/projects.
 *
 * Adds the portfolio-only projects (Open University of Kenya work stays off
 * clemwadevelopers.com), then marks which projects the portfolio shows, in
 * what order, and which four lead the home page.
 *
 * Idempotent: matches on slug and never overwrites a project that already
 * exists, so edits made in the admin are kept.
 */
class MwarabuPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $url = rtrim(config('app.url'), '/');
        $shots = fn (string $slug, int $count) => collect($count > 0 ? range(1, $count) : [])
            ->map(fn ($i) => sprintf('%s/images/projects/%s/%02d.webp', $url, $slug, $i))
            ->all();

        $new = [
            'ouk-website' => [
                'title' => 'Open University of Kenya',
                'short_description' => 'The public website of Kenya\'s first fully online university.',
                'description' => '<p>The main website of the Open University of Kenya: programmes, admissions, research, news and the links students and staff use every day. I lead its design and run it day to day, alongside the university\'s other web platforms.</p><p>It has to work for a very wide audience, from prospective students on a phone in a rural area to international applicants and staff, so speed, clear navigation and accessibility come first.</p>',
                'challenge' => '<p>A new university needed a public face that explains a fully online model clearly, lists programmes and intakes, and stays current as admissions, news and research change through the year.</p>',
                'solution' => '<p>A content-managed site with programme listings, featured programmes, pathways for undergraduate, postgraduate and short courses, news and events, and quick links into the student and staff portals. I keep the university\'s other sites maintained and in step with it.</p>',
                'client_name' => 'Open University of Kenya',
                'industry' => 'Education',
                'project_type' => 'Website',
                'completion_year' => '2026',
                'platforms' => ['Web'],
                'technologies' => ['PHP', 'Twig', 'SCSS', 'JavaScript'],
                'features_delivered' => ['Programme listings and featured programmes', 'Pathways for undergraduate, postgraduate and short courses', 'News, events and success stories', 'Quick links to student and staff portals', 'Mobile-first, accessible layout'],
                'links' => [
                    ['label' => 'Website', 'url' => 'https://ouk.ac.ke'],
                ],
                'live_url' => 'https://ouk.ac.ke',
                'image_url' => "$url/images/products/ouk-website.webp",
                'gallery' => $shots('ouk-website', 4),
            ],
            'ouk-skills-matrix' => [
                'title' => 'OUK Skills Matrix',
                'short_description' => 'Forms and skills audits for the Open University of Kenya.',
                'description' => '<p>An internal portal where the university publishes official forms and runs professional skills audits. Staff find a form, fill it in and submit; administrators build forms and review the responses in one place.</p>',
                'challenge' => '<p>Skills audits and institutional surveys were run on scattered tools, which made responses hard to collect, compare and keep private.</p>',
                'solution' => '<p>A single portal for the university\'s forms, with a searchable list of available forms, sign-in for staff, and an admin side to create forms and review submissions.</p>',
                'client_name' => 'Open University of Kenya',
                'industry' => 'Education',
                'project_type' => 'Web App',
                'completion_year' => '2026',
                'platforms' => ['Web'],
                'technologies' => ['Next.js', 'TypeScript', 'Tailwind CSS'],
                'features_delivered' => ['Searchable list of official forms', 'Staff sign-in', 'Form builder for administrators', 'Responses collected in one place'],
                'links' => [
                    ['label' => 'Website', 'url' => 'https://survey.ouk.ac.ke'],
                ],
                'live_url' => 'https://survey.ouk.ac.ke',
                'image_url' => "$url/images/products/ouk-skills-matrix.webp",
                'gallery' => $shots('ouk-skills-matrix', 2),
            ],
            'clemwa-developers' => [
                'title' => 'CleMwa Developers',
                'short_description' => 'Our studio website, with a full content admin behind it.',
                'description' => '<p>The website of CleMwa Developers, the software studio I co-founded. It presents our products, client work and team, with a page per project showing screenshots by device and where each app is available.</p><p>Everything on it is managed from a separate React admin: projects, products, testimonials, team, pages and settings.</p>',
                'challenge' => '<p>We ship a lot of products across web, mobile and desktop. The site needed to show all of them clearly without becoming long or noisy, and the team needed to update it without touching code.</p>',
                'solution' => '<p>A minimal Laravel site with short pages and smooth motion, project pages with per-device screenshot tabs, a testimonial globe linking reviews to projects, and a React admin dashboard for all content. Security headers are graded A.</p>',
                'client_name' => 'CleMwa Developers',
                'industry' => 'Software',
                'project_type' => 'Website',
                'completion_year' => '2026',
                'platforms' => ['Web'],
                'technologies' => ['Laravel', 'React', 'Tailwind CSS', 'PostgreSQL', 'Alpine.js'],
                'features_delivered' => ['Project pages with per-device screenshot tabs', 'Interactive testimonial globe linked to projects', 'React admin for every piece of content', 'Paginated portfolio, minimal pages', 'Security headers graded A'],
                'links' => [
                    ['label' => 'Website', 'url' => 'https://clemwadevelopers.com'],
                ],
                'live_url' => 'https://clemwadevelopers.com',
                'image_url' => "$url/images/products/clemwa-developers.webp",
                'gallery' => $shots('clemwa-developers', 5),
            ],
            'magdala' => [
                'title' => 'Magdalá',
                'short_description' => 'Teachings, a shop and a members community in one site.',
                'description' => '<p>A personal brand platform for a teacher and creator: articles and video teachings, an online shop with cart and checkout, a newsletter, and a members area. The owner runs everything from an admin with a homepage editor, media library, products, orders and customers.</p>',
                'challenge' => '<p>The content, the shop and the mailing list lived in different places, so the owner had no single home for their audience or their sales.</p>',
                'solution' => '<p>One Laravel site that brings teachings, products and the newsletter together, with an admin for content, orders and customers, and support for video and YouTube teachings on the homepage.</p>',
                'client_name' => 'Magdalá',
                'industry' => 'Media & Commerce',
                'project_type' => 'Website',
                'completion_year' => '2026',
                'platforms' => ['Web'],
                'technologies' => ['Laravel', 'Blade', 'Tailwind CSS', 'MySQL'],
                'features_delivered' => ['Video and article teachings', 'Shop with cart and checkout', 'Newsletter sign-up', 'Admin for content, products, orders and customers', 'Homepage editor and media library'],
                'links' => [
                    ['label' => 'Website', 'url' => 'https://xn--magdal-uta.com'],
                ],
                'live_url' => 'https://xn--magdal-uta.com',
                'image_url' => "$url/images/products/magdala.svg",
                'gallery' => $shots('magdala', 5),
            ],
        ];

        // Work for the university belongs on the personal portfolio only.
        $offSite = ['ouk-website', 'ouk-skills-matrix'];

        foreach ($new as $slug => $data) {
            $project = Project::firstOrNew(['slug' => $slug]);
            if (! $project->exists) {
                $project->fill($data + [
                    'tags' => [],
                    'status' => 'completed',
                    'is_featured' => false,
                    'requires_quote' => false,
                    'delay' => 0,
                ]);
            }
            $project->show_on_site = ! in_array($slug, $offSite, true);
            $project->save();
        }

        $order = ['magdapos-cloud-system', 'ouk-website', 'clemwa-developers', 'luro', 'gymeqora', 'luro-ops', 'vendility-pos', 'beadzle', 'bao', 'ludo7', 'clem-pay', 'ouk-skills-matrix', 'magdala', 'magdapos-worker-app', 'siku', 'chamasphere', 'bree-match', 'urban-green-landscapes', 'nvs-travel', 'clemwa-pms'];
        $featured = ['magdapos-cloud-system', 'ouk-website', 'luro', 'clemwa-developers'];

        foreach ($order as $i => $slug) {
            Project::where('slug', $slug)->update([
                'show_on_portfolio' => true,
                'portfolio_order' => $i + 1,
                'portfolio_featured' => in_array($slug, $featured, true),
            ]);
        }
    }
}
