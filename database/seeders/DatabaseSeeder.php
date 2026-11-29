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
                'phone' => '(408) 555-0154',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pintrail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(408) 555-0154',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'line@pintrail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(408) 555-0154',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pintrail Assembly',
            'company_phone' => '(408) 555-0154',
            'company_email' => 'hello@pintrail.example',
            'whatsapp' => '14085550154',
            'service_area' => 'San Jose, Santa Clara, Sunnyvale, Fremont & South Bay',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solder Paste Jar', 'sku' => 'EMS-PASTE', 'category' => 'consumable', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Stencil Frame Day', 'sku' => 'EMS-STN', 'category' => 'tooling', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 20],
            ['name' => '0402 Cap Reel Credit', 'sku' => 'EMS-C0402', 'category' => 'components', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'ESD Tray Pack', 'sku' => 'EMS-ESD', 'category' => 'handling', 'unit_cost' => 18, 'unit_price' => 32, 'stock_qty' => 80],
            ['name' => 'Rework Tip Kit', 'sku' => 'EMS-RWK', 'category' => 'tools', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Cable Harness Kit', 'sku' => 'EMS-CBL', 'category' => 'boxbuild', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 40],
            ['name' => 'SMT Line Hour', 'sku' => 'SVC-SMT-HR', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'AOI Panel Hour', 'sku' => 'SVC-AOI-HR', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 160, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Park', 'email' => 'lena@southbayiot.example', 'phone' => '(408) 555-5501', 'company' => 'South Bay IoT Labs', 'city' => 'San Jose', 'state' => 'CA', 'zip' => '95110', 'address' => '200 W Santa Clara St'],
            ['name' => 'Omar Diallo', 'email' => 'omar@clarasensors.example', 'phone' => '(408) 555-5510', 'company' => 'Clara Sensors Inc', 'city' => 'Santa Clara', 'state' => 'CA', 'zip' => '95050', 'address' => '3000 Mission College Blvd'],
            ['name' => 'Grace Kim', 'email' => 'grace@sunnyvalerobotics.example', 'phone' => '(408) 555-5599', 'company' => 'Sunnyvale Robotics', 'city' => 'Sunnyvale', 'state' => 'CA', 'zip' => '94085', 'address' => '440 N Wolfe Rd'],
            ['name' => 'Ben Torres', 'email' => 'ben.torres@example.com', 'phone' => '(510) 555-5588', 'company' => null, 'city' => 'Fremont', 'state' => 'CA', 'zip' => '94538', 'address' => '39200 Civic Center Dr'],
            ['name' => 'Maya Singh', 'email' => 'maya@bayedgehardware.example', 'phone' => '(408) 555-5577', 'company' => 'Bay Edge Hardware', 'city' => 'San Jose', 'state' => 'CA', 'zip' => '95134', 'address' => '2550 N 1st St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'SMT pilot — South Bay IoT', 'service_type' => 'smt', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 18600],
            ['customer' => 1, 'title' => 'THT connectors — Clara', 'service_type' => 'tht', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'AOI escape review — Sunnyvale', 'service_type' => 'aoi', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 3400],
            ['customer' => 3, 'title' => 'ECO rework — Fremont', 'service_type' => 'rework', 'status' => 'completed', 'sq_ft' => 45, 'quoted_amount' => 2800, 'final_amount' => 2750],
            ['customer' => 4, 'title' => 'Box-build — Bay Edge', 'service_type' => 'box', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 15400, 'final_amount' => 15400],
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
                    'notes' => 'Seeded demo job for Pintrail ERP.',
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
            ['title' => 'NPI kickoff — IoT Labs'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'npi',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Line start — Clara Sensors'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'production',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'First Articles Are Process Insurance',
                'excerpt' => 'NPI notes beat tribal memory on the next lot.',
                'cover' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pintrail locks stencil and AOI baselines before volume.",
            ],
            [
                'title' => 'AOI Escapes Belong on the Job Card',
                'excerpt' => 'Buyers want the finding, not a hallway story.',
                'cover' => 'https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inspection images attach to the ERP lot.",
            ],
            [
                'title' => 'Box-Build Should Share the Ship Window',
                'excerpt' => 'Boards waiting on cables still miss launch.',
                'cover' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule enclosure steps with board lots.",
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
            ['category' => 'issues', 'title' => 'Tombstoned 0402 parts after reflow', 'body' => "1. Review paste volume and pad design.
2. Check profile.
3. Adjust stencil.
4. Note lot disposition."],
            ['category' => 'issues', 'title' => 'ECO not reflected on floor travelers', 'body' => "Stop line, update traveler, verify BOM revision, then resume."],
            ['category' => 'guides', 'title' => 'Hardware team prep for NPI', 'body' => "1. Share Gerbers and BOM.
2. Flag DNP parts.
3. Provide golden sample if available.
4. Book NPI slot."],
            ['category' => 'guides', 'title' => 'From kit to ship', 'body' => "BOM scrub.
Stencil.
SMT.
THT.
AOI.
Box.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an assembly job.
3. Schedule NPI or line time.
4. Track paste and components.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: line notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Paste inventory zero but jars in fridge', 'body' => "Receive stock, return unused from completed jobs, recount cold storage."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
