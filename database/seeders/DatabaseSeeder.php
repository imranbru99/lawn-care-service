<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\BlogPost;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Crestline Admin',
                'phone' => '(704) 555-0100',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
        $admin->syncRoles(['admin']);

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@crestlineturf.example'],
            [
                'name' => 'Alicia Nguyen',
                'phone' => '(704) 555-0101',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'is_active' => true,
            ]
        );
        $manager->syncRoles(['manager']);

        $staff = User::query()->updateOrCreate(
            ['email' => 'crew@crestlineturf.example'],
            [
                'name' => 'Devon Brooks',
                'phone' => '(704) 555-0102',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'is_active' => true,
            ]
        );
        $staff->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crestline Turf Partners',
            'tagline' => 'Precision lawn care for the Carolinas',
            'company_phone' => '(704) 555-0184',
            'company_email' => 'hello@crestlineturf.example',
            'company_address' => '1840 South Boulevard, Charlotte, NC 28203',
            'whatsapp_number' => '17045550184',
            'service_area' => 'Charlotte metro & Carolinas — South End, Dilworth, Myers Park, Ballantyne, Concord, and surrounding towns',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value, 'company');
        }

        $services = [
            [
                'title' => 'Weekly Precision Mowing',
                'slug' => 'weekly-precision-mowing',
                'icon' => 'scissors',
                'summary' => 'Height-matched mowing, clean edges, and blow-off for Bermuda, Zoysia, and tall fescue lawns.',
                'description' => '<p>Crestline crews mow on a consistent route with species-correct deck heights and crisp sidewalk/driveway edging.</p><p>Clippings are mulched when density allows or bagged for heavy growth weeks after rain.</p>',
                'starting_price' => 45,
                'image_url' => 'https://images.unsplash.com/photo-1558904541-ef7e3e4e7b50?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Fertility & Soil Programs',
                'slug' => 'fertility-soil-programs',
                'icon' => 'beaker',
                'summary' => 'Soil-tested fertility calendars with staged nitrogen and stress-season potassium for Carolina turf.',
                'description' => '<p>We start with a soil test, then schedule granular or liquid applications through the growing season — never dumping excess N in peak heat.</p>',
                'starting_price' => 85,
                'image_url' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Core Aeration & Thatch Control',
                'slug' => 'core-aeration-thatch',
                'icon' => 'circle',
                'summary' => 'Plug aeration timed to warm-season growth or fall fescue recovery for Charlotte clay soils.',
                'description' => '<p>Core aeration opens compacted clay so water and fertilizer reach the root zone. We pull plugs — not spike rollers — and leave them to break down naturally.</p>',
                'starting_price' => 175,
                'image_url' => 'https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Weed & Pest Management',
                'slug' => 'weed-pest-management',
                'icon' => 'shield',
                'summary' => 'Pre-emergent crabgrass barriers plus selective broadleaf and nutsedge treatments.',
                'description' => '<p>Spring pre-emergent timing is everything in the Carolinas. Mid-season we spot-treat rather than blanket when weed pressure is light.</p>',
                'starting_price' => 95,
                'image_url' => 'https://images.unsplash.com/photo-1466692476866-aef1dfb1e735?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Commercial & HOA Turf Routes',
                'slug' => 'commercial-hoa-turf-routes',
                'icon' => 'building',
                'summary' => 'Mapped campus and HOA routes with consistent standards and visit documentation.',
                'description' => '<p>Property managers get predictable schedules, uniform edging standards, and ERP visit logs for board reporting.</p>',
                'starting_price' => 650,
                'image_url' => 'https://images.unsplash.com/photo-1600240644455-3edc55b5a1f3?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Seasonal Cleanup & Leaf Programs',
                'slug' => 'seasonal-cleanup-leaf-programs',
                'icon' => 'leaf',
                'summary' => 'Spring and fall cleanups, leaf removal, and bed-edge resets that protect turf from smothering mats.',
                'description' => '<p>Heavy leaf mats kill turf under shade trees. We schedule multi-pass leaf programs and spring debris clears before green-up.</p>',
                'starting_price' => 220,
                'image_url' => 'https://images.unsplash.com/photo-1523348837700-22dd217b0640?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];
        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        $products = [
            ['name' => 'Balanced Turf Fertilizer 50lb', 'sku' => 'TURF-FERT-50', 'category' => 'fertilizer', 'unit_cost' => 18, 'unit_price' => 36, 'stock_qty' => 240, 'unit' => 'bag'],
            ['name' => 'Slow-Release Nitrogen 50lb', 'sku' => 'TURF-N-SR-50', 'category' => 'fertilizer', 'unit_cost' => 22, 'unit_price' => 44, 'stock_qty' => 160, 'unit' => 'bag'],
            ['name' => 'Pre-Emergent Crabgrass Barrier', 'sku' => 'TURF-PRE-EM', 'category' => 'weed', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 90, 'unit' => 'bag'],
            ['name' => 'Selective Broadleaf Herbicide', 'sku' => 'TURF-BL-HERB', 'category' => 'weed', 'unit_cost' => 32, 'unit_price' => 68, 'stock_qty' => 74, 'unit' => 'gal'],
            ['name' => 'Core Aeration Plugs Service Kit', 'sku' => 'EQ-AER-KIT', 'category' => 'equipment', 'unit_cost' => 85, 'unit_price' => 140, 'stock_qty' => 12, 'unit' => 'kit'],
            ['name' => 'Mulching Blade Set 21"', 'sku' => 'EQ-BLADE-21', 'category' => 'equipment', 'unit_cost' => 24, 'unit_price' => 48, 'stock_qty' => 36, 'unit' => 'set'],
            ['name' => 'Tall Fescue Seed Blend 25lb', 'sku' => 'SEED-FESC-25', 'category' => 'seed', 'unit_cost' => 48, 'unit_price' => 89, 'stock_qty' => 55, 'unit' => 'bag'],
            ['name' => 'Soil Test Kit Bundle', 'sku' => 'SOIL-TEST-KIT', 'category' => 'diagnostics', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 120, 'unit' => 'kit'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                array_merge($product, ['description' => 'Crestline yard stock for lawn and turf crews.', 'is_active' => true])
            );
        }

        $customers = collect([
            ['name' => 'Priya Patel', 'email' => 'priya.patel@example.com', 'phone' => '(704) 555-2211', 'city' => 'Charlotte', 'address' => '412 East Boulevard', 'zip' => '28203'],
            ['name' => 'South End Dental Group', 'email' => 'facilities@southenddental.example', 'phone' => '(704) 555-8830', 'city' => 'Charlotte', 'address' => '2100 South Blvd', 'zip' => '28203'],
            ['name' => 'Marcus & Lena Holt', 'email' => 'holt.home@example.com', 'phone' => '(704) 555-4412', 'city' => 'Matthews', 'address' => '88 Pinecrest Lane', 'zip' => '28105'],
            ['name' => 'Ballantyne Tech Campus', 'email' => 'ops@ballantynetech.example', 'phone' => '(704) 555-7788', 'city' => 'Charlotte', 'address' => '15000 Ballantyne Corporate Pl', 'zip' => '28277'],
            ['name' => 'Myers Park Commons HOA', 'email' => 'board@myersparkcommons.example', 'phone' => '(704) 555-9090', 'city' => 'Charlotte', 'address' => '900 Queens Rd', 'zip' => '28207'],
        ])->map(function (array $data) {
            return Customer::query()->updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, ['state' => 'NC', 'notes' => 'Demo lawn care client for Crestline Turf Partners.'])
            );
        });

        $projectDefs = [
            ['number' => 'CT-2401', 'title' => 'East Blvd weekly Bermuda program — Patel', 'status' => 'completed', 'sqft' => 4200, 'est' => 1860, 'act' => 1860],
            ['number' => 'CT-2408', 'title' => 'South End Dental campus turf + beds', 'status' => 'in_progress', 'sqft' => 28000, 'est' => 14200, 'act' => 7100],
            ['number' => 'CT-2412', 'title' => 'Matthews fescue recovery + aeration', 'status' => 'scheduled', 'sqft' => 6800, 'est' => 980, 'act' => 0],
            ['number' => 'CT-2415', 'title' => 'Ballantyne Tech seasonal package', 'status' => 'quoted', 'sqft' => 120000, 'est' => 48600, 'act' => 0],
            ['number' => 'CT-2419', 'title' => 'Myers Park Commons HOA routes', 'status' => 'lead', 'sqft' => 54000, 'est' => 26800, 'act' => 0],
        ];

        $projects = collect();
        foreach ($projectDefs as $i => $def) {
            $customer = $customers[$i];
            $projects->push(Project::query()->updateOrCreate(
                ['project_number' => $def['number']],
                [
                    'customer_id' => $customer->id,
                    'assigned_to' => $i % 2 === 0 ? $manager->id : $staff->id,
                    'title' => $def['title'],
                    'description' => 'Demo lawn care job seeded for Crestline ERP.',
                    'status' => $def['status'],
                    'priority' => $i === 1 ? 'high' : 'normal',
                    'site_address' => $customer->address.', '.$customer->city.', NC',
                    'sqft' => $def['sqft'],
                    'estimated_value' => $def['est'],
                    'actual_value' => $def['act'],
                    'start_date' => now()->subDays(40 - ($i * 5)),
                    'target_date' => now()->addDays(20 + ($i * 7)),
                    'completed_at' => $def['status'] === 'completed' ? now()->subDays(10) : null,
                ]
            ));
        }

        $invoice1 = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-2001'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projects[0]->id,
                'status' => 'paid',
                'issue_date' => now()->subMonths(2),
                'due_date' => now()->subMonths(1)->subDays(15),
                'subtotal' => 1720,
                'tax' => 140,
                'total' => 1860,
                'amount_paid' => 1860,
                'notes' => 'Seasonal residential mowing + fertility — East Blvd.',
            ]
        );
        Payment::query()->updateOrCreate(
            ['invoice_id' => $invoice1->id, 'reference' => 'CHK-92011'],
            [
                'amount' => 930,
                'method' => 'check',
                'paid_at' => now()->subMonths(2)->addDays(3),
            ]
        );
        Payment::query()->updateOrCreate(
            ['invoice_id' => $invoice1->id, 'reference' => 'ACH-55102'],
            [
                'amount' => 930,
                'method' => 'ach',
                'paid_at' => now()->subMonths(1)->subDays(10),
            ]
        );

        $invoice2 = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-2008'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projects[1]->id,
                'status' => 'partial',
                'issue_date' => now()->subDays(18),
                'due_date' => now()->addDays(12),
                'subtotal' => 6800,
                'tax' => 544,
                'total' => 7344,
                'amount_paid' => 4000,
                'notes' => 'Deposit + mid-season billing for dental campus.',
            ]
        );
        Payment::query()->updateOrCreate(
            ['invoice_id' => $invoice2->id, 'reference' => 'CARD-4481'],
            [
                'amount' => 4000,
                'method' => 'card',
                'paid_at' => now()->subDays(16),
            ]
        );

        Appointment::query()->updateOrCreate(
            ['title' => 'Dental campus spring fertility walk', 'starts_at' => now()->addDays(2)->setTime(9, 0)],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projects[1]->id,
                'assigned_to' => $manager->id,
                'type' => 'site_visit',
                'status' => 'confirmed',
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Ballantyne Tech seasonal quote walk', 'starts_at' => now()->addDays(5)->setTime(14, 0)],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projects[3]->id,
                'assigned_to' => $staff->id,
                'type' => 'consultation',
                'status' => 'scheduled',
                'ends_at' => now()->addDays(5)->setTime(15, 0),
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Charlotte Bermuda hates a dull blade',
                'slug' => 'charlotte-bermuda-dull-blade',
                'excerpt' => 'Torn leaf tips invite disease. Here is how Crestline schedules sharpening and deck heights through peak summer.',
                'cover_image' => 'https://images.unsplash.com/photo-1592419044706-39796d40f98c?auto=format&fit=crop&w=1400&q=80',
                'body' => '<p>Bermuda shows every cut. Dull blades shred tips, leaving a gray cast that homeowners mistake for drought.</p><p>We rotate sharpened blades on a measured cadence and raise decks slightly during extreme heat weeks.</p>',
            ],
            [
                'title' => 'Soil tests before the first fertilizer drop',
                'slug' => 'soil-tests-before-fertilizer',
                'excerpt' => 'Clay pH and potassium levels drive Carolina fertility plans more than calendar marketing.',
                'cover_image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1400&q=80',
                'body' => '<p>Guessing nitrogen rates wastes money and burns turf. A $20 soil test tells us lime needs, P/K balance, and whether organic matter is the real bottleneck.</p>',
            ],
            [
                'title' => 'Core aeration timing for warm-season lawns',
                'slug' => 'core-aeration-warm-season-timing',
                'excerpt' => 'Late spring to early summer — when Bermuda and Zoysia can heal the plugs fast.',
                'cover_image' => 'https://images.unsplash.com/photo-1600240644455-3edc55b5a1f3?auto=format&fit=crop&w=1400&q=80',
                'body' => '<p>Aerate when turf is actively growing. Fall aeration on Bermuda opens wounds before dormancy; we save fall windows for tall fescue recovery instead.</p>',
            ],
        ];
        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, [
                    'author_name' => 'Crestline Turf Partners',
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(3, 40)),
                ])
            );
        }

        $articles = [
            [
                'title' => 'Brown patches after humid nights',
                'slug' => 'brown-patches-humid-nights',
                'category' => 'issues',
                'summary' => 'What crews check when circular thinning appears in summer.',
                'body' => '<ol><li>Confirm watering time — move irrigation to early morning.</li><li>Raise mowing height and clean blades.</li><li>Improve airflow by thinning dense beds if needed.</li><li>Apply labeled fungicide only when thresholds are met.</li></ol>',
                'sort_order' => 1,
            ],
            [
                'title' => 'Weekly mow route checklist',
                'slug' => 'weekly-mow-route-checklist',
                'category' => 'guides',
                'summary' => 'From gate codes to blow-off — Crestline order of operations.',
                'body' => '<p>1) Confirm access codes 2) Walk hazards 3) Mow pattern 4) Edge hardscapes 5) Blow walks/drive 6) Photo log 7) Note turf stress for fertility follow-up.</p>',
                'sort_order' => 1,
            ],
            [
                'title' => 'Admin: creating a lawn job in Filament ERP',
                'slug' => 'admin-creating-a-lawn-job',
                'category' => 'admin',
                'summary' => 'How staff open jobs, assign routes, and link invoices.',
                'body' => '<p>Navigate to <strong>Jobs / Projects</strong>, create a record with customer and site sq ft, then schedule a turf appointment and draft an invoice from Finance.</p>',
                'sort_order' => 1,
            ],
            [
                'title' => 'Invoice balance not updating after payment',
                'slug' => 'invoice-balance-not-updating',
                'category' => 'troubleshooting',
                'summary' => 'Quick ERP checks when amount_paid looks wrong.',
                'body' => '<p>Confirm the payment is linked to the correct invoice, that status is partial/paid, and that amount_paid equals the sum of payment rows. Re-save the invoice if needed.</p>',
                'sort_order' => 1,
            ],
            [
                'title' => 'Fertilizer stock running low mid-season',
                'slug' => 'fertilizer-stock-running-low',
                'category' => 'issues',
                'summary' => 'Inventory alerts and supplier reorder cadence for peak growth.',
                'body' => '<p>Watch bag counts against route density. Stage slow-release N before summer heat and keep pre-emergent inventory ahead of soil-temp triggers.</p>',
                'sort_order' => 2,
            ],
            [
                'title' => 'Homeowner prep before first mow visit',
                'slug' => 'homeowner-prep-first-mow',
                'category' => 'guides',
                'summary' => 'Gate codes, pet waste, toys, and irrigation flags.',
                'body' => '<p>Share gate codes, clear toys and hoses, mark new plantings, and note irrigation zones that overspray walks. Crestline photos the site on the first visit.</p>',
                'sort_order' => 2,
            ],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, ['is_published' => true])
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
