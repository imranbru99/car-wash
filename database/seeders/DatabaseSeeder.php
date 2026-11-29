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
                'phone' => '(619) 555-0172',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cascadefoam.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(619) 555-0172',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'lanes@cascadefoam.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(619) 555-0172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cascadefoam Wash Co',
            'company_phone' => '(619) 555-0172',
            'company_email' => 'hello@cascadefoam.example',
            'whatsapp' => '16195550172',
            'service_area' => 'San Diego, La Jolla, Pacific Beach, Clairemont & coastal metro',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tunnel Soap Drum 55gal', 'sku' => 'CW-SOAP-55', 'category' => 'chemistry', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 8],
            ['name' => 'Foam Wax Drum', 'sku' => 'CW-WAX-55', 'category' => 'chemistry', 'unit_cost' => 140, 'unit_price' => 310, 'stock_qty' => 6],
            ['name' => 'Microfiber Towel Case', 'sku' => 'CW-TOWEL-C', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 25],
            ['name' => 'Clay Bar Box', 'sku' => 'CW-CLAY-BX', 'category' => 'detail', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 30],
            ['name' => 'Interior Protectant Case', 'sku' => 'CW-PROT-C', 'category' => 'detail', 'unit_cost' => 36, 'unit_price' => 78, 'stock_qty' => 22],
            ['name' => 'Ceramic Spray Case', 'sku' => 'CW-CER-C', 'category' => 'detail', 'unit_cost' => 55, 'unit_price' => 120, 'stock_qty' => 18],
            ['name' => 'Detail Bay Hour', 'sku' => 'SVC-CW-DET', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Membership Month Unlimited', 'sku' => 'SVC-CW-MEM', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 29, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Patel', 'email' => 'nina.patel@example.com', 'phone' => '(619) 555-4401', 'company' => null, 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92109', 'address' => '3775 Mission Blvd'],
            ['name' => 'Omar Reyes', 'email' => 'omar@pbdelivery.example', 'phone' => '(619) 555-4410', 'company' => 'PB Delivery Co', 'city' => 'Pacific Beach', 'state' => 'CA', 'zip' => '92109', 'address' => '1400 Garnet Ave'],
            ['name' => 'Claire Kim', 'email' => 'claire@lajollaproperty.example', 'phone' => '(858) 555-4499', 'company' => 'La Jolla Property Mgmt', 'city' => 'La Jolla', 'state' => 'CA', 'zip' => '92037', 'address' => '7825 Fay Ave'],
            ['name' => 'Ben Walsh', 'email' => 'ben.walsh@example.com', 'phone' => '(619) 555-4488', 'company' => null, 'city' => 'Clairemont', 'state' => 'CA', 'zip' => '92117', 'address' => '4200 Clairemont Mesa Blvd'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@sandiegofleet.example', 'phone' => '(619) 555-4477', 'company' => 'San Diego Fleet Wash', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92123', 'address' => '8900 Complex Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Membership onboard — Patel', 'service_type' => 'member', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 29],
            ['customer' => 1, 'title' => 'Fleet wash — PB Delivery 8 vans', 'service_type' => 'fleet', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 160],
            ['customer' => 2, 'title' => 'Exterior detail — Kim SUV', 'service_type' => 'detail_ext', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 3, 'title' => 'Interior deep clean — Walsh', 'service_type' => 'detail_int', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Ceramic spray — Fleet return', 'service_type' => 'ceramic', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 90, 'final_amount' => 90],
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
                    'notes' => 'Seeded demo job for Cascadefoam ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2) : 0,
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
            ['title' => 'Detail bay — Kim SUV'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'detail',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[2]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Fleet lane — PB Delivery'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'fleet',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Memberships Need Visit Logs',
                'excerpt' => 'Unlimited is not untracked.',
                'cover' => 'https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cascadefoam attaches each scan to the customer so freeze requests are fair.",
            ],
            [
                'title' => 'Chemistry Drums Belong in Inventory',
                'excerpt' => 'Foam ratios fail silently.',
                'cover' => 'https://images.unsplash.com/photo-1520340356584-f9917d1eea6f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We decrement soap and wax so peak weekends do not run dry.",
            ],
            [
                'title' => 'Detail Bays Are Appointments',
                'excerpt' => 'Walk-ins wait; booked bays finish.',
                'cover' => 'https://images.unsplash.com/photo-1607860108855-64acf2078ed9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hand wax and interior jobs share one calendar with the tunnel.",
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
            ['category' => 'issues', 'title' => 'Membership RFID not scanning', 'body' => "1. Verify plate notes.
2. Reissue tag if needed.
3. Log visit manually.
4. Update customer card."],
            ['category' => 'issues', 'title' => 'Foam looks thin on tunnel arch', 'body' => "Check dilution settings, inspect drum level, swap chemistry, note on shift log."],
            ['category' => 'guides', 'title' => 'Member onboarding checklist', 'body' => "1. Capture plate.
2. Choose plan.
3. Issue RFID.
4. Explain freeze policy."],
            ['category' => 'guides', 'title' => 'From lane to invoice for fleets', 'body' => "Unit list.
Schedule.
Wash.
QC.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create wash jobs.
3. Schedule detail bays.
4. Track chemistry and towels.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: lane notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero microfiber towels', 'body' => "Return unused cases on completed details. Adjust after count. Check open detail jobs holding stock."],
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
