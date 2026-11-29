<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(615) 555-0223',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@snaporch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0223',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'booth@snaporch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0223',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Snaporch Photo Booths',
            'company_phone' => '(615) 555-0223',
            'company_email' => 'hello@snaporch.example',
            'whatsapp' => '16155550223',
            'service_area' => 'Nashville, Franklin, Murfreesboro & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Open-Air Booth Kit (night)', 'sku' => 'PB-OPEN-1', 'category' => 'booth', 'unit_cost' => 90, 'unit_price' => 450, 'stock_qty' => 8],
            ['name' => '360 Platform Kit (night)', 'sku' => 'PB-360-1', 'category' => 'booth', 'unit_cost' => 140, 'unit_price' => 750, 'stock_qty' => 4],
            ['name' => 'Classic Enclosure (night)', 'sku' => 'PB-CLS-1', 'category' => 'booth', 'unit_cost' => 80, 'unit_price' => 395, 'stock_qty' => 6],
            ['name' => 'Print Paper Pack (200)', 'sku' => 'PB-PAPER-200', 'category' => 'consumable', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Prop Crate — Wedding', 'sku' => 'PB-PROP-WED', 'category' => 'props', 'unit_cost' => 25, 'unit_price' => 95, 'stock_qty' => 20],
            ['name' => 'Backdrop Roll — Neutral', 'sku' => 'PB-BACK-N', 'category' => 'backdrop', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Attendant Hour', 'sku' => 'SVC-ATT-HR', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Custom Overlay Design', 'sku' => 'SVC-OVL-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Mitchell', 'email' => 'ava@musiccityweddings.example', 'phone' => '(615) 555-3401', 'company' => 'Music City Weddings', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '900 Broadway'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@franklinbarn.example', 'phone' => '(615) 555-3410', 'company' => 'Franklin Barn Events', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '200 2nd Ave S'],
            ['name' => 'Priya Shah', 'email' => 'priya@brandlaunchco.example', 'phone' => '(615) 555-3499', 'company' => 'Brand Launch Co', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37219', 'address' => '1 Public Square'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@murfreesborogala.example', 'phone' => '(615) 555-3488', 'company' => 'Murfreesboro Gala', 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '100 W Main St'],
            ['name' => 'Elena Brooks', 'email' => 'elena@nashvillehotels.example', 'phone' => '(615) 555-3477', 'company' => 'Nashville Hotels Group', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37201', 'address' => '500 Church St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Reception open-air — Music City', 'service_type' => 'open_air', 'status' => 'scheduled', 'sq_ft' => 160, 'quoted_amount' => 895],
            ['customer' => 1, 'title' => 'Barn 360 — Franklin', 'service_type' => 'spin', 'status' => 'in_progress', 'sq_ft' => 140, 'quoted_amount' => 1250],
            ['customer' => 2, 'title' => 'Brand launch overlay — Brand Launch', 'service_type' => 'overlay', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 1680],
            ['customer' => 3, 'title' => 'Gala enclosure — Murfreesboro', 'service_type' => 'classic', 'status' => 'completed', 'sq_ft' => 220, 'quoted_amount' => 980, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Hotel attendant package — NHG', 'service_type' => 'attendant', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Snaporch ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Setup — Music City reception'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'setup',
                'starts_at' => now()->addDays(1)->setTime(15, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Site walk — Franklin Barn'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'survey',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Open-Air vs Classic vs 360',
                'excerpt' => 'Pick the booth that fits the floor plan.',
                'cover' => 'https://images.unsplash.com/photo-1527529482830-6ea74c1d5b5e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Snaporch maps guest flow and ceiling height before locking a style.",
            ],
            [
                'title' => 'Keeping Print Trays Full',
                'excerpt' => 'Paper is inventory.',
                'cover' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80',
                'body' => "We load packs against guest count so strips do not die mid-reception.",
            ],
            [
                'title' => 'Branded Overlays Without Night-Of Panic',
                'excerpt' => 'Approve once, print right.',
                'cover' => 'https://images.unsplash.com/photo-1516035069371-29a1b824cc32?auto=format&fit=crop&w=1200&q=80',
                'body' => "Artwork lives on the job record with the final file name.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Printer jam during peak dance hour', 'body' => "1. Pause booth.
2. Clear path.
3. Swap spare printer.
4. Log paper lot."],
            ['category' => 'issues', 'title' => '360 platform uneven on outdoor patio', 'body' => "Level pads, confirm wind notes, shorten spin if gusty, keep attendant on platform."],
            ['category' => 'guides', 'title' => 'Prep checklist before event day', 'body' => "1. Confirm overlay file.
2. Count paper and props.
3. Test gallery upload.
4. Print setup window."],
            ['category' => 'guides', 'title' => 'From booking to gallery delivery', 'body' => "Deposit.
Style brief.
Setup.
Event.
Strike.
Gallery link.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add event clients.
2. Create a booth booking.
3. Schedule setups.
4. Track paper and props.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: setup notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Prop crate shows missing hats', 'body' => "Scan return crates. Adjust stock. Check prior event notes."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
