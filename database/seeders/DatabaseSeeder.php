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
                'phone' => '(312) 555-0412',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@solecraft.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0412',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@solecraft.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Solecraft Footwear',
            'company_phone' => '(312) 555-0412',
            'company_email' => 'hello@solecraft.example',
            'whatsapp' => '13125550412',
            'service_area' => 'Chicago, Evanston, Oak Park & Cook County',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Chelsea Boot (leather)', 'sku' => 'SH-CH-1', 'category' => 'retail', 'unit_cost' => 95, 'unit_price' => 248, 'stock_qty' => 16],
            ['name' => 'City Sneaker', 'sku' => 'SH-SN-2', 'category' => 'retail', 'unit_cost' => 48, 'unit_price' => 128, 'stock_qty' => 28],
            ['name' => 'Waterproof Winter Boot', 'sku' => 'SH-WB-3', 'category' => 'retail', 'unit_cost' => 110, 'unit_price' => 289, 'stock_qty' => 20],
            ['name' => 'Dress Oxford', 'sku' => 'SH-OX-4', 'category' => 'retail', 'unit_cost' => 88, 'unit_price' => 220, 'stock_qty' => 12],
            ['name' => 'Resole Ticket', 'sku' => 'SVC-RS-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Fit Appointment', 'sku' => 'SVC-FIT-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Stretch Service', 'sku' => 'SVC-ST-1', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Shoe Tree Set', 'sku' => 'ACC-TR-1', 'category' => 'retail', 'unit_cost' => 12, 'unit_price' => 36, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Noah Patel', 'email' => 'noah@example.com', 'phone' => '(312) 555-3301', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2100 N Halsted'],
            ['name' => 'Riley Quinn', 'email' => 'riley@loopdesk.example', 'phone' => '(312) 555-3310', 'company' => 'Loop Desk Co', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '200 E Randolph'],
            ['name' => 'Cam Torres', 'email' => 'cam@evanston.example', 'phone' => '(312) 555-3399', 'company' => null, 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Chicago Ave'],
            ['name' => 'Harper Lee', 'email' => 'ops@oakparkclinic.example', 'phone' => '(312) 555-3188', 'company' => 'Oak Park Clinic', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '100 S Marion'],
            ['name' => 'Jules Kim', 'email' => 'jules@example.com', 'phone' => '(312) 555-3177', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60647', 'address' => '2200 N Milwaukee'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Winter boot fit — Patel', 'service_type' => 'boot', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 578],
            ['customer' => 1, 'title' => 'Work footwear — Loop Desk', 'service_type' => 'work', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 840],
            ['customer' => 2, 'title' => 'Resole — oxfords', 'service_type' => 'resole', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 85],
            ['customer' => 3, 'title' => 'Special order — wide width', 'service_type' => 'special', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 248, 'final_amount' => 248],
            ['customer' => 4, 'title' => 'Fit + stretch — Torres', 'service_type' => 'fit', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 153, 'final_amount' => 153],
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
                    'notes' => 'Seeded demo job for Solecraft ERP.',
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
            ['title' => 'Fit — Noah Patel'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'fit',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Resole pickup — Loop Desk'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'resole',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Width Matters More Than You Think',
                'excerpt' => 'Length alone creates blister cities.',
                'cover' => 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Solecraft checks Brannock length and width every visit — especially after winter swelling.",
            ],
            [
                'title' => 'When to Resole vs Replace',
                'excerpt' => 'Good uppers deserve another sole.',
                'cover' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1200&q=80',
                'body' => "If the upper is sound and the midsole is honest, resoling often beats a cheap new pair.",
            ],
            [
                'title' => 'Chicago Winter Boot Checklist',
                'excerpt' => 'Waterproofing, tread, and sock room.',
                'cover' => 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=1200&q=80',
                'body' => "We fit boots with the socks you actually wear on the L.",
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
            ['category' => 'issues', 'title' => 'Hot spots after one week', 'body' => "Come back for a stretch or alternate last. Bring the socks you wear most."],
            ['category' => 'issues', 'title' => 'Special order delayed', 'body' => "Check the order record in ERP; we SMS when the carton hits the dock."],
            ['category' => 'guides', 'title' => 'First fit appointment', 'body' => "Wear typical socks. Share activity (desk, service, commute). Allow 30 minutes."],
            ['category' => 'guides', 'title' => 'Resole timeline', 'body' => "Drop-off ticket.
Bench work.
QC.
Pickup notice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a fit or resole order.
3. Schedule appointments.
4. Track pair inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: fits and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Size shows available but box missing', 'body' => "Recount shelf; adjust stock_qty; check open holds."],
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
