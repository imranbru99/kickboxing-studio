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
                'phone' => '(305) 555-0184',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@strikehollow.example'],
            [
                'name' => 'Sofia Mendes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(305) 555-0184',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@strikehollow.example'],
            [
                'name' => 'Chris Navarro',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(305) 555-0184',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Strikehollow Studio',
            'company_phone' => '(305) 555-0184',
            'company_email' => 'hello@strikehollow.example',
            'whatsapp' => '13055550184',
            'service_area' => 'Miami, Brickell, Coral Gables & Wynwood',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '10-Class Pack', 'sku' => 'KB-PACK10', 'category' => 'membership', 'unit_cost' => 50, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Unlimited Monthly', 'sku' => 'KB-UNLIM', 'category' => 'membership', 'unit_cost' => 55, 'unit_price' => 179, 'stock_qty' => 999],
            ['name' => 'Pad Clinic Session', 'sku' => 'KB-PAD', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Corporate Team Sweat', 'sku' => 'KB-CORP', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Private Coaching Hour', 'sku' => 'KB-PRIV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Glove Rental', 'sku' => 'GEAR-GLV-R', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 120],
            ['name' => 'Wraps Pair', 'sku' => 'GEAR-WRAP', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 80],
            ['name' => 'Drop-In Class', 'sku' => 'KB-DROP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Camila Torres', 'email' => 'camila.torres@example.com', 'phone' => '(305) 555-5501', 'company' => null, 'city' => 'Miami', 'state' => 'FL', 'zip' => '33131', 'address' => '1111 Brickell Ave'],
            ['name' => 'Ryan Brooks', 'email' => 'ryan@wynwoodfit.example', 'phone' => '(305) 555-5510', 'company' => 'Wynwood Fit Collective', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33127', 'address' => '2550 NW 2nd Ave'],
            ['name' => 'Leila Hassan', 'email' => 'ops@gableswellness.example', 'phone' => '(305) 555-5599', 'company' => 'Gables Wellness Group', 'city' => 'Coral Gables', 'state' => 'FL', 'zip' => '33134', 'address' => '200 Miracle Mile'],
            ['name' => 'Diego Soto', 'email' => 'diego.soto@example.com', 'phone' => '(786) 555-5188', 'company' => null, 'city' => 'Miami', 'state' => 'FL', 'zip' => '33129', 'address' => '900 S Miami Ave'],
            ['name' => 'Nina Park', 'email' => 'nina@brickellhr.example', 'phone' => '(305) 555-5177', 'company' => 'Brickell HR Circle', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33131', 'address' => '1450 Brickell Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Unlimited — Camila Torres', 'service_type' => 'membership', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 179],
            ['customer' => 1, 'title' => 'Corporate sweat — Wynwood', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 450],
            ['customer' => 2, 'title' => 'Pad clinic pack — Gables', 'service_type' => 'pad', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 45],
            ['customer' => 3, 'title' => 'Private — Diego Soto', 'service_type' => 'private', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Class pack — Brickell HR', 'service_type' => 'pack', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 160, 'final_amount' => 160],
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
                    'notes' => 'Seeded demo job for Strikehollow ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Foundations — Camila Torres'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'foundations',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate sweat — Wynwood Fit'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'corporate',
                'starts_at' => now()->addDays(2)->setTime(12, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Building Kickboxing Combos That Transfer to the Bag',
                'excerpt' => 'Structure beats random flailing.',
                'cover' => 'https://images.unsplash.com/photo-1517438327921-4e91b7ad9d41?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Strikehollow teaches combinations with clear purpose each round.',
            ],
            [
                'title' => 'Why Beginners Should Start in Foundations',
                'excerpt' => 'Intensity without ego damage.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Foundations lock stance and guard before HIIT combat.',
            ],
            [
                'title' => 'Glove Hygiene for Shared Studio Gear',
                'excerpt' => 'Clean gear keeps classes filling.',
                'cover' => 'https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?auto=format&fit=crop&w=1200&q=80',
                'body' => 'We sanitize rentals between every class block.',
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
            ['category' => 'issues', 'title' => 'Wrist pain after bag rounds', 'body' => "1. Check wrap tightness.
2. Soften power for two classes.
3. Ask coach to review fist alignment.
4. Book a pad clinic."],
            ['category' => 'issues', 'title' => 'Class pack credits missing', 'body' => "Front desk reconciles packs in ERP; bring your email used at checkout."],
            ['category' => 'guides', 'title' => 'First Strikehollow class checklist', 'body' => "1. Arrive 15 minutes early.
2. Rent or bring gloves.
3. Tell coach your level.
4. Hydrate between rounds."],
            ['category' => 'guides', 'title' => 'From drop-in to unlimited', 'body' => "Drop-in.
Foundations.
Class pack.
Unlimited.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add members.
2. Create pack jobs.
3. Schedule classes.
4. Track glove stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: members, inventory, invoices, scheduling.
Staff: check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Member cannot book next class', 'body' => "Confirm pack credits and resend the appointment invite."],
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