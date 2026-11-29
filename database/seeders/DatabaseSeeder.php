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
                'phone' => '(206) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bucklewise.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'techs@bucklewise.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bucklewise Install Co',
            'company_phone' => '(206) 555-0168',
            'company_email' => 'hello@bucklewise.example',
            'whatsapp' => '12065550168',
            'service_area' => 'Seattle, Bellevue, Tacoma, Everett & Eastside',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'New Seat Install', 'sku' => 'CS-NEW', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Reinstall Check', 'sku' => 'CS-RECHK', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Travel Seat Review', 'sku' => 'CS-TRV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Multi-Vehicle Move', 'sku' => 'CS-MULTI', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Education Session', 'sku' => 'CS-EDU', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Loaner Base (week)', 'sku' => 'EQ-BASE', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 22],
            ['name' => 'Pool Noodle / Level Kit', 'sku' => 'SUP-LVL', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 100],
            ['name' => 'Mobile Travel Fee', 'sku' => 'CS-TRAVEL', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Kim', 'email' => 'ava@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '200 Mercer St'],
            ['name' => 'Noah Blake', 'email' => 'noah@bellevuefamily.com', 'phone' => '(206) 555-3310', 'company' => 'Bellevue Family Health', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Lena Ortiz', 'email' => 'ops@tacomaparents.org', 'phone' => '(206) 555-3399', 'company' => 'Tacoma Parents Network', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Pacific Ave'],
            ['name' => 'Marcus Hale', 'email' => 'marcus.hale@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Everett', 'state' => 'WA', 'zip' => '98201', 'address' => '2801 Wetmore Ave'],
            ['name' => 'Priya Desai', 'email' => 'priya@eastsidekids.org', 'phone' => '(206) 555-3177', 'company' => 'Eastside Kids Alliance', 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '8201 164th Ave NE'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'New convertible — Seattle driveway', 'service_type' => 'new_install', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 1, 'title' => 'Travel review — Bellevue trip', 'service_type' => 'travel', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 110],
            ['customer' => 2, 'title' => 'Multi-vehicle — grandparents\' cars', 'service_type' => 'multi', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 150],
            ['customer' => 3, 'title' => 'Reinstall — after deep clean', 'service_type' => 'recheck', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 90, 'final_amount' => 90],
            ['customer' => 4, 'title' => 'Education — nanny caregivers', 'service_type' => 'edu', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 85, 'final_amount' => 80],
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
                    'notes' => 'Seeded demo job for Bucklewise ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Install — Kim convertible'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Travel review — Bellevue'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Angle Matters More Than Tightness Alone',
                'excerpt' => 'A rock-hard install can still be wrong for the seat mode.',
                'cover' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bucklewise documents angle and path so parents know what to recheck after a grocery run.",
            ],
            [
                'title' => 'Travel Seats Are Not One-Size Airplane Magic',
                'excerpt' => 'Airline gates and rental cars change the fit conversation.',
                'cover' => 'https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We review carry-on profiles and rental variables before departure week.",
            ],
            [
                'title' => 'Loaner Bases Need Return Dates',
                'excerpt' => 'Temporary bases disappear into garages without ERP tracking.',
                'cover' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
                'body' => "Loaner inventory stays tied to the job so returns are not forgotten.",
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
            ['category' => 'issues', 'title' => 'Vehicle LATCH bars inaccessible', 'body' => "1. Confirm seat-belt install path.
2. Document vehicle limitation.
3. Educate caregiver on rethread.
4. Schedule follow-up if needed."],
            ['category' => 'issues', 'title' => 'Client arrives with expired seat', 'body' => "Pause install, explain expiration policy, offer education session, and update the job notes."],
            ['category' => 'guides', 'title' => 'Prep checklist before your appointment', 'body' => "1. Clear back seat.
2. Bring manuals.
3. Share vehicle year/make.
4. Note travel dates if relevant."],
            ['category' => 'guides', 'title' => 'From booking to signed checklist', 'body' => "Book.
Confirm vehicle.
Install/check.
Document.
Invoice.
Follow-up tips."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an install job.
3. Schedule driveway visits.
4. Track loaner bases.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: installs, inventory, invoices, scheduling.
Staff: field installs and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Loaner base inventory zero', 'body' => "Return bases from closed jobs. Adjust stock after count. Check open installs holding equipment."],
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
