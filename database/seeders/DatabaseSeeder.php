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
                'phone' => '(541) 555-0159',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@softwingwildlife.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(541) 555-0159',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@softwingwildlife.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(541) 555-0159',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Softwing Wildlife Care',
            'company_phone' => '(541) 555-0159',
            'company_email' => 'hello@softwingwildlife.example',
            'whatsapp' => '15415550159',
            'service_area' => 'Eugene, Springfield, Corvallis, Cottage Grove & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Assessment', 'sku' => 'WR-INTAKE', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Daily Care Day', 'sku' => 'WR-CARE', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Education Talk Hour', 'sku' => 'WR-EDU', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Flight Cage Kit (week)', 'sku' => 'EQ-FLIGHT', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Formula Case', 'sku' => 'SUP-FORM', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Wound Care Pack', 'sku' => 'SUP-WND', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Transport Carrier Loaner', 'sku' => 'EQ-CAR', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Donor Support Pack', 'sku' => 'DOC-DON', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Diaz', 'email' => 'harper@example.com', 'phone' => '(541) 555-3301', 'company' => null, 'city' => 'Eugene', 'state' => 'OR', 'zip' => '97401', 'address' => '100 E Broadway'],
            ['name' => 'Lane Parks Dept', 'email' => 'ops@laneparks.or.gov', 'phone' => '(541) 555-3310', 'company' => 'Lane County Parks', 'city' => 'Eugene', 'state' => 'OR', 'zip' => '97405', 'address' => '3050 N Delta Hwy'],
            ['name' => 'Maya Ortiz', 'email' => 'maya@springfieldvet.or', 'phone' => '(541) 555-3399', 'company' => 'Springfield Companion Vet', 'city' => 'Springfield', 'state' => 'OR', 'zip' => '97477', 'address' => '400 Main St'],
            ['name' => 'Owen Blake', 'email' => 'owen.blake@example.com', 'phone' => '(541) 555-3188', 'company' => null, 'city' => 'Cottage Grove', 'state' => 'OR', 'zip' => '97424', 'address' => '210 Main St'],
            ['name' => 'Sierra Quinn', 'email' => 'sierra@corvallisnature.org', 'phone' => '(541) 555-3177', 'company' => 'Corvallis Nature Alliance', 'city' => 'Corvallis', 'state' => 'OR', 'zip' => '97330', 'address' => '700 SW Madison Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake — fledgling passerine', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Avian rehab — hawk wing', 'service_type' => 'avian', 'status' => 'in_progress', 'sq_ft' => 21, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Orphan rearing — squirrel litter', 'service_type' => 'orphan', 'status' => 'quoted', 'sq_ft' => 28, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Release conditioning — owl', 'service_type' => 'release', 'status' => 'completed', 'sq_ft' => 35, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Education — Lane Parks talk', 'service_type' => 'education', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 240, 'final_amount' => 240],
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
                    'notes' => 'Seeded demo job for Softwing ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Intake drop-off — Harper Diaz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Education talk — Lane Parks'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'education',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When a Nestling Is Not an Orphan',
                'excerpt' => 'Most grounded fledglings still have parents nearby.',
                'cover' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1200&q=80',
                'body' => "Softwing teaches callers how to watch from a distance before scooping birds into boxes.",
            ],
            [
                'title' => 'Why Quiet Rooms Matter in Rehab',
                'excerpt' => 'Stress is a clinical problem for wildlife.',
                'cover' => 'https://images.unsplash.com/photo-1484406566174-9da000fda645?auto=format&fit=crop&w=1200&q=80',
                'body' => "We limit human exposure so patients stay wild enough to release.",
            ],
            [
                'title' => 'How Donations Translate to Care Days',
                'excerpt' => 'Formula, perching, and flight cages are not free.',
                'cover' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP tracking shows which supplies keep seasonal caseloads moving.",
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
            ['category' => 'issues', 'title' => 'Caller found a fawn alone', 'body' => "1. Do not touch unless injured.
2. Watch from a distance for the doe.
3. Call Softwing before transporting.
4. Keep pets away."],
            ['category' => 'issues', 'title' => 'Patient not eating formula', 'body' => "Recheck temperature, age estimate, and formula type. Escalate to clinician notes before changing volumes."],
            ['category' => 'guides', 'title' => 'Safe temporary containment at home', 'body' => "1. Use a dark ventilated box.
2. Soft towel, no food/water unless instructed.
3. Keep quiet and warm.
4. Call the hotline for next steps."],
            ['category' => 'guides', 'title' => 'From intake to release', 'body' => "Triage.
Stabilize.
Species protocol.
Conditioning.
Release notes.
Close case."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Log patients.
2. Create a rehab case.
3. Schedule care and education.
4. Track formula and cages.
5. Record donations/invoices.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, schedules.
Staff: care notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Flight cage shows in use after release', 'body' => "Return cages on completed cases. Adjust stock. Close equipment holds."],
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
