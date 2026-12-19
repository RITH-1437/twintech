<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogueSeeder extends Seeder
{
    /**
     * Seed the default repair services and subscription plans shown on the
     * public website. Matches are skipped so edits made in the admin
     * catalogue are never overwritten by re-seeding.
     */
    public function run(): void
    {
        foreach ($this->services() as $service) {
            Service::firstOrCreate(
                ['slug' => Str::slug($service['title'])],
                $service,
            );
        }

        foreach ($this->plans() as $index => $plan) {
            Plan::firstOrCreate(
                ['name' => $plan['name']],
                [...$plan, 'sort_order' => $index + 1],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function services(): array
    {
        return [
            [
                'title' => 'Full hardware diagnostics',
                'price' => 15,
                'turnaround' => '45 min',
                'sla' => 'Same day',
                'description' => 'Bench-test CPU, GPU, RAM, storage health and thermals with a written report.',
                'is_active' => true,
            ],
            [
                'title' => 'Laptop screen replacement',
                'price' => 89,
                'turnaround' => 'Same day',
                'sla' => '24 hours',
                'description' => 'Genuine panels for 400+ models, colour-matched and calibrated before handover.',
                'is_active' => true,
            ],
            [
                'title' => 'Motherboard micro-soldering',
                'price' => 120,
                'turnaround' => '2-4 days',
                'sla' => '4 days',
                'description' => 'Component-level board repair, BGA reballing and power-rail recovery.',
                'is_active' => true,
            ],
            [
                'title' => 'Data recovery & migration',
                'price' => 60,
                'turnaround' => '1-3 days',
                'sla' => '3 days',
                'description' => 'Clean-room recovery for failed drives, plus encrypted transfer to your new machine.',
                'is_active' => true,
            ],
            [
                'title' => 'Performance upgrade',
                'price' => 25,
                'turnaround' => '2 hours',
                'sla' => 'Same day',
                'description' => 'RAM, NVMe and cooling upgrades with thermal paste renewal and benchmarking.',
                'is_active' => true,
            ],
            [
                'title' => 'Business fleet contract',
                'price' => null,
                'turnaround' => 'SLA 4h',
                'sla' => '4 hours',
                'description' => 'Managed maintenance, asset tagging and priority on-site response for teams.',
                'is_active' => true,
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function plans(): array
    {
        return [
            [
                'name' => 'Counter',
                'price_monthly' => 39,
                'tagline' => 'Single-store retail and repair basics.',
                'features' => [
                    '1 store location',
                    '3 staff accounts',
                    'Inventory + serials',
                    'Repair intake & tracking',
                    'ABA PayWay checkout',
                ],
                'is_featured' => false,
            ],
            [
                'name' => 'Growth',
                'price_monthly' => 99,
                'tagline' => 'Multi-store operations with analytics.',
                'features' => [
                    '5 store locations',
                    '15 staff accounts',
                    'Purchase orders & suppliers',
                    'Warranty automation',
                    'Revenue & repair analytics',
                    'Coupons and reviews',
                ],
                'is_featured' => true,
            ],
            [
                'name' => 'Enterprise',
                'price_monthly' => 249,
                'tagline' => 'Fleet contracts, SSO and audit control.',
                'features' => [
                    'Unlimited locations',
                    'Unlimited staff & roles',
                    'Asset tracking + SLA queues',
                    'Custom permissions',
                    'Audit log exports',
                    'Dedicated success manager',
                ],
                'is_featured' => false,
            ],
        ];
    }
}
