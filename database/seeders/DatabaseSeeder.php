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
                'phone' => '(619) 555-0422',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tesseratile.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(619) 555-0422',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crews@tesseratile.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(619) 555-0422',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tessera Tile Works',
            'company_phone' => '(619) 555-0422',
            'company_email' => 'hello@tesseratile.example',
            'whatsapp' => '16195550422',
            'service_area' => 'San Diego, La Jolla, Chula Vista, Carlsbad & North County',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tile Estimate Visit', 'sku' => 'TL-EST', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Floor Set Day', 'sku' => 'TL-FLR', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Shower System Day', 'sku' => 'TL-SHW', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1650, 'stock_qty' => 999],
            ['name' => 'Porcelain Carton Credit', 'sku' => 'SUP-POR', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Thinset Bag Lot', 'sku' => 'SUP-TS', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Membrane Roll', 'sku' => 'SUP-MEM', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Leveling Clip Kit', 'sku' => 'SUP-LVL', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Grout Clean Day', 'sku' => 'TL-GRT', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sofia Reyes', 'email' => 'sofia@pacificbuilds.example', 'phone' => '(619) 555-4401', 'company' => 'Pacific Builds', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92101', 'address' => '400 W Broadway'],
            ['name' => 'Liam Park', 'email' => 'liam.park@example.com', 'phone' => '(858) 555-4410', 'company' => null, 'city' => 'La Jolla', 'state' => 'CA', 'zip' => '92037', 'address' => '7800 Girard'],
            ['name' => 'Nora Ellis', 'email' => 'ops@chulavistapm.example', 'phone' => '(619) 555-4499', 'company' => 'Chula Vista PM', 'city' => 'Chula Vista', 'state' => 'CA', 'zip' => '91910', 'address' => '300 Third Ave'],
            ['name' => 'Owen Hart', 'email' => 'owen.hart@example.com', 'phone' => '(760) 555-4188', 'company' => null, 'city' => 'Carlsbad', 'state' => 'CA', 'zip' => '92008', 'address' => '120 State St'],
            ['name' => 'Mia Cho', 'email' => 'mia@coastalrenov.example', 'phone' => '(619) 555-4177', 'company' => 'Coastal Renov', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92103', 'address' => '3500 Fifth Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Main bath shower — Pacific Builds', 'service_type' => 'shower', 'status' => 'scheduled', 'sq_ft' => 85, 'quoted_amount' => 6800],
            ['customer' => 1, 'title' => 'LFT living floor — Park residence', 'service_type' => 'lft', 'status' => 'in_progress', 'sq_ft' => 620, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'Kitchen backsplash — Chula Vista PM', 'service_type' => 'splash', 'status' => 'quoted', 'sq_ft' => 42, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'Patio tile — Hart', 'service_type' => 'patio', 'status' => 'completed', 'sq_ft' => 280, 'quoted_amount' => 4100, 'final_amount' => 4000],
            ['customer' => 4, 'title' => 'Floor tile hall — Coastal Renov', 'service_type' => 'floor', 'status' => 'invoiced', 'sq_ft' => 340, 'quoted_amount' => 3600, 'final_amount' => 3550],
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
                    'notes' => 'Seeded demo job for Tessera ERP.',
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
            ['title' => 'Layout — Pacific shower'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'layout',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Set day — Park LFT'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'set',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Movement Joints Are Not Optional Near the Coast',
                'excerpt' => 'Humidity and slab movement show later.',
                'cover' => 'https://images.unsplash.com/photo-1615876230745-1b0ee2a9d2ac?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tessera plans joints so San Diego floors do not telegraph stress cracks.",
            ],
            [
                'title' => 'Shower Pans Before Pretty Tile',
                'excerpt' => 'Waterproofing is the job.',
                'cover' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We photograph membrane steps so punch lists are about aesthetics — not leaks.",
            ],
            [
                'title' => 'Large-Format Porcelain Needs Flat Substrates',
                'excerpt' => 'Lippage starts under the panel.',
                'cover' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Flatness checks and leveling systems keep LFT looking intentional.",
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
            ['category' => 'issues', 'title' => 'Lippage on large-format floor', 'body' => "1. Check flatness notes.
2. Adjust leveling.
3. Re-set problem tiles.
4. Photograph under raking light."],
            ['category' => 'issues', 'title' => 'Grout haze after clean', 'body' => "Use proper haze remover, confirm cure time, document final pass."],
            ['category' => 'guides', 'title' => 'Homeowner prep for tile week', 'body' => "1. Clear rooms.
2. Confirm tile lots on site.
3. Secure pets.
4. Keep HVAC stable."],
            ['category' => 'guides', 'title' => 'From layout to grout cure', 'body' => "Layout.
Demo/prep.
Set.
Grout.
Cure.
Clean.
Punch."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a tile job.
3. Schedule layout/set.
4. Track cartons and thinset.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Thinset inventory low mid-week', 'body' => "Reorder common bags. Adjust after delivery. Hold lots against open set days."],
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
