<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Draft client testimonials for the home page globe.
 *
 * They are created unapproved: confirm the wording with each client, then
 * approve them in the admin (Testimonials > Pending). Re-running the seeder
 * never overwrites a testimonial that already exists for the client, so
 * edits made in the admin are kept.
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $nairobi = ['city' => 'Nairobi', 'country' => 'KE', 'latitude' => -1.2921, 'longitude' => 36.8219];

        $drafts = [
            [
                'client_name' => 'Winetime',
                'client_role' => 'Wines & spirits shop',
                'project' => 'magdapos-cloud-system',
                'client_image_url' => null,
                'city' => 'Kericho',
                'latitude' => -0.3689,
                'longitude' => 35.2863,
                'quote' => 'We run sales, stock and staff on MagdaPOS. Closing the day takes minutes now, and their 24/7 support is there whenever we need help, even late at night.',
            ],
            [
                'client_name' => 'Luro.pro',
                'client_role' => 'Owner',
                'project' => 'luro',
                'client_image_url' => '/images/products/luro.webp',
                'city' => 'Australia',
                'country' => 'AU',
                'latitude' => -25.2744,
                'longitude' => 133.7751,
                'quote' => 'CleMwa built Luro with us from the first sketch to the apps our customers and cleaners use every day. They understood how the business works and kept improving it as we grew.',
            ],
            [
                'client_name' => 'Urban Green Landscapes',
                'client_role' => 'Landscaping company',
                'project' => 'urban-green-landscapes',
                'client_image_url' => '/images/clients/urban-green.png',
                'quote' => 'Our website finally shows our gardens, services and nursery in one place. It is easy for us to update and clients can see our work before they call.',
            ],
            [
                'client_name' => 'Breematch.com',
                'client_role' => 'Dating platform',
                'project' => 'bree-match',
                'client_image_url' => '/images/clients/bree-match.svg',
                'city' => 'United Kingdom',
                'country' => 'GB',
                'latitude' => 52.3555,
                'longitude' => -1.1743,
                'quote' => 'CleMwa took Bree Match from an idea to a live platform. Clear updates every week, and they stayed with us after launch.',
            ],
            [
                'client_name' => 'NVS Travel',
                'client_role' => 'Travel agency',
                'project' => 'nvs-travel',
                'client_image_url' => '/images/products/nvs-travel.webp',
                'quote' => 'Travellers can browse our packages and reach us in a few clicks. The team was quick to respond and easy to work with.',
            ],
        ];

        foreach ($drafts as $order => $draft) {
            $slug = $draft['project'];
            unset($draft['project']);

            Testimonial::firstOrCreate(
                ['client_name' => $draft['client_name']],
                $draft + $nairobi + [
                    'project_id' => Project::where('slug', $slug)->value('id'),
                    'rating' => 5,
                    'delay' => $order,
                    'is_approved' => false,
                ],
            );
        }
    }
}
