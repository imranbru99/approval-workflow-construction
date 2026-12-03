<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalWorkflowConstructionRecord;
use App\Models\ApprovalWorkflowConstructionParty;
use App\Models\ApprovalWorkflowConstructionCash;
use App\Models\ApprovalWorkflowConstructionCrew;
use App\Models\ApprovalWorkflowConstructionSupply;
use App\Models\ApprovalWorkflowConstructionDiary;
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

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Copperyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000257',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-workflow-construction.test'],
            [
                'name' => 'Omar Rahal Copperyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000002571',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-workflow-construction.test'],
            [
                'name' => 'Layla Farouk Copperyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000002572',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperyard',
            'legal_name' => 'Copperyard Approval Workflow Construction',
            'tagline' => 'Approval Workflow Construction in Doha',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '357 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000257',
            'company_email' => 'hello@approval-workflow-construction.test',
            'whatsapp' => '97400000257',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'COPP-0257',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalWorkflowConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Approval Workflow Construction record 1 · Omar Rahal Copperyard · Copperyard'],
            [
                'job_code' => 'Approval Workflow Construction record 1 · Omar Rahal Copperyard · Copperyard',
                'site_name' => 'Omar Rahal Copperyard',
                'cost_to_date' => 123.00,
                'report_on' => '2026-12-15',
                'site_note' => 'Approval Workflow Construction record 1 · Omar Rahal Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 123.00 QAR. It belongs on the Approval Workflow Construction book and is not reused by another application.',
                'quantity_count' => 79
            ]
        );
        ApprovalWorkflowConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Approval Workflow Construction record 2 · Layla Farouk Copperyard · Copperyard'],
            [
                'job_code' => 'Approval Workflow Construction record 2 · Layla Farouk Copperyard · Copperyard',
                'site_name' => 'Layla Farouk Copperyard',
                'cost_to_date' => 147.00,
                'report_on' => '2026-12-16',
                'site_note' => 'Approval Workflow Construction record 2 · Layla Farouk Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 147.00 QAR. It belongs on the Approval Workflow Construction book and is not reused by another application.',
                'quantity_count' => 84
            ]
        );
        ApprovalWorkflowConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Approval Workflow Construction record 3 · Hassan Rahal Copperyard · Copperyard'],
            [
                'job_code' => 'Approval Workflow Construction record 3 · Hassan Rahal Copperyard · Copperyard',
                'site_name' => 'Hassan Rahal Copperyard',
                'cost_to_date' => 171.00,
                'report_on' => '2026-12-17',
                'site_note' => 'Approval Workflow Construction record 3 · Hassan Rahal Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 171.00 QAR. It belongs on the Approval Workflow Construction book and is not reused by another application.',
                'quantity_count' => 89
            ]
        );
        ApprovalWorkflowConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Approval Workflow Construction record 4 · Yara Farouk Copperyard · Copperyard'],
            [
                'job_code' => 'Approval Workflow Construction record 4 · Yara Farouk Copperyard · Copperyard',
                'site_name' => 'Yara Farouk Copperyard',
                'cost_to_date' => 195.00,
                'report_on' => '2026-12-18',
                'site_note' => 'Approval Workflow Construction record 4 · Yara Farouk Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 195.00 QAR. It belongs on the Approval Workflow Construction book and is not reused by another application.',
                'quantity_count' => 4
            ]
        );
        ApprovalWorkflowConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Approval Workflow Construction party 1 · Karim Rahal Copperyard · Copperyard'],
            [
                'account_name' => 'Approval Workflow Construction party 1 · Karim Rahal Copperyard · Copperyard',
                'contact_name' => 'Karim Rahal Copperyard',
                'open_balance' => 134.00,
                'since_on' => '2026-12-15',
                'quantity_count' => 79,
                'approved_flag' => true
            ]
        );
        ApprovalWorkflowConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Approval Workflow Construction party 2 · Hiba Farouk Copperyard · Copperyard'],
            [
                'account_name' => 'Approval Workflow Construction party 2 · Hiba Farouk Copperyard · Copperyard',
                'contact_name' => 'Hiba Farouk Copperyard',
                'open_balance' => 158.00,
                'since_on' => '2026-12-16',
                'quantity_count' => 84,
                'approved_flag' => false
            ]
        );
        ApprovalWorkflowConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Approval Workflow Construction party 3 · Samir Rahal Copperyard · Copperyard'],
            [
                'account_name' => 'Approval Workflow Construction party 3 · Samir Rahal Copperyard · Copperyard',
                'contact_name' => 'Samir Rahal Copperyard',
                'open_balance' => 182.00,
                'since_on' => '2026-12-17',
                'quantity_count' => 89,
                'approved_flag' => true
            ]
        );
        ApprovalWorkflowConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Approval Workflow Construction party 4 · Dina Farouk Copperyard · Copperyard'],
            [
                'account_name' => 'Approval Workflow Construction party 4 · Dina Farouk Copperyard · Copperyard',
                'contact_name' => 'Dina Farouk Copperyard',
                'open_balance' => 206.00,
                'since_on' => '2026-12-18',
                'quantity_count' => 4,
                'approved_flag' => false
            ]
        );
        ApprovalWorkflowConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Approval Workflow Construction cash 1 · Rashid Rahal Copperyard · Copperyard'],
            [
                'payer_name' => 'Approval Workflow Construction cash 1 · Rashid Rahal Copperyard · Copperyard',
                'tax_amount' => 145.00,
                'paid_amount' => 145.00,
                'chase_on' => '2026-12-15',
                'late_fee' => 145.00,
                'approved_flag' => true
            ]
        );
        ApprovalWorkflowConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Approval Workflow Construction cash 2 · Salma Farouk Copperyard · Copperyard'],
            [
                'payer_name' => 'Approval Workflow Construction cash 2 · Salma Farouk Copperyard · Copperyard',
                'tax_amount' => 169.00,
                'paid_amount' => 169.00,
                'chase_on' => '2026-12-16',
                'late_fee' => 169.00,
                'approved_flag' => false
            ]
        );
        ApprovalWorkflowConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Approval Workflow Construction cash 3 · Farid Rahal Copperyard · Copperyard'],
            [
                'payer_name' => 'Approval Workflow Construction cash 3 · Farid Rahal Copperyard · Copperyard',
                'tax_amount' => 193.00,
                'paid_amount' => 193.00,
                'chase_on' => '2026-12-17',
                'late_fee' => 193.00,
                'approved_flag' => true
            ]
        );
        ApprovalWorkflowConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Approval Workflow Construction cash 4 · Amira Farouk Copperyard · Copperyard'],
            [
                'payer_name' => 'Approval Workflow Construction cash 4 · Amira Farouk Copperyard · Copperyard',
                'tax_amount' => 217.00,
                'paid_amount' => 217.00,
                'chase_on' => '2026-12-18',
                'late_fee' => 217.00,
                'approved_flag' => false
            ]
        );
        ApprovalWorkflowConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Workflow Construction crew 1 · Omar Rahal Copperyard · Copperyard'],
            [
                'role_title' => 'Approval Workflow Construction crew 1 · Omar Rahal Copperyard · Copperyard',
                'hired_on' => '2026-12-15',
                'review_on' => '2026-12-15',
                'badge_code' => 'Doha Badge 1',
                'crew_note' => 'Approval Workflow Construction crew 1 · Omar Rahal Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 156.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'language_name' => 'Omar Rahal Copperyard'
            ]
        );
        ApprovalWorkflowConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Workflow Construction crew 2 · Layla Farouk Copperyard · Copperyard'],
            [
                'role_title' => 'Approval Workflow Construction crew 2 · Layla Farouk Copperyard · Copperyard',
                'hired_on' => '2026-12-16',
                'review_on' => '2026-12-16',
                'badge_code' => 'Doha Badge 2',
                'crew_note' => 'Approval Workflow Construction crew 2 · Layla Farouk Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 180.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'language_name' => 'Layla Farouk Copperyard'
            ]
        );
        ApprovalWorkflowConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Workflow Construction crew 3 · Hassan Rahal Copperyard · Copperyard'],
            [
                'role_title' => 'Approval Workflow Construction crew 3 · Hassan Rahal Copperyard · Copperyard',
                'hired_on' => '2026-12-17',
                'review_on' => '2026-12-17',
                'badge_code' => 'Doha Badge 3',
                'crew_note' => 'Approval Workflow Construction crew 3 · Hassan Rahal Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 204.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'language_name' => 'Hassan Rahal Copperyard'
            ]
        );
        ApprovalWorkflowConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Workflow Construction crew 4 · Yara Farouk Copperyard · Copperyard'],
            [
                'role_title' => 'Approval Workflow Construction crew 4 · Yara Farouk Copperyard · Copperyard',
                'hired_on' => '2026-12-18',
                'review_on' => '2026-12-18',
                'badge_code' => 'Doha Badge 4',
                'crew_note' => 'Approval Workflow Construction crew 4 · Yara Farouk Copperyard · Copperyard is a construction row for Copperyard in Doha, Qatar. The amount on this row is 228.00 QAR. It belongs on the Crew · Doha book and is not reused by another application.',
                'language_name' => 'Yara Farouk Copperyard'
            ]
        );
        ApprovalWorkflowConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Workflow Construction supply 1 · Karim Rahal Copperyard · Copperyard'],
            [
                'item_name' => 'Approval Workflow Construction supply 1 · Karim Rahal Copperyard · Copperyard',
                'next_delivery' => '2026-12-15',
                'quality_ok' => true,
                'warehouse_name' => 'Karim Rahal Copperyard',
                'tax_number' => 'Doha Tax number 1',
                'currency_code' => 'Doha Currency 1'
            ]
        );
        ApprovalWorkflowConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Workflow Construction supply 2 · Hiba Farouk Copperyard · Copperyard'],
            [
                'item_name' => 'Approval Workflow Construction supply 2 · Hiba Farouk Copperyard · Copperyard',
                'next_delivery' => '2026-12-16',
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Farouk Copperyard',
                'tax_number' => 'Doha Tax number 2',
                'currency_code' => 'Doha Currency 2'
            ]
        );
        ApprovalWorkflowConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Workflow Construction supply 3 · Samir Rahal Copperyard · Copperyard'],
            [
                'item_name' => 'Approval Workflow Construction supply 3 · Samir Rahal Copperyard · Copperyard',
                'next_delivery' => '2026-12-17',
                'quality_ok' => true,
                'warehouse_name' => 'Samir Rahal Copperyard',
                'tax_number' => 'Doha Tax number 3',
                'currency_code' => 'Doha Currency 3'
            ]
        );
        ApprovalWorkflowConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Workflow Construction supply 4 · Dina Farouk Copperyard · Copperyard'],
            [
                'item_name' => 'Approval Workflow Construction supply 4 · Dina Farouk Copperyard · Copperyard',
                'next_delivery' => '2026-12-18',
                'quality_ok' => false,
                'warehouse_name' => 'Dina Farouk Copperyard',
                'tax_number' => 'Doha Tax number 4',
                'currency_code' => 'Doha Currency 4'
            ]
        );
        ApprovalWorkflowConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Workflow Construction diary 1 · Rashid Rahal Copperyard · Copperyard'],
            [
                'owner_name' => 'Approval Workflow Construction diary 1 · Rashid Rahal Copperyard · Copperyard',
                'location_name' => 'Rashid Rahal Copperyard',
                'follow_up_on' => '2026-12-15',
                'closed_flag' => true,
                'witness_name' => 'Rashid Rahal Copperyard',
                'happened_at' => '2026-12-15 08:15:00'
            ]
        );
        ApprovalWorkflowConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Workflow Construction diary 2 · Salma Farouk Copperyard · Copperyard'],
            [
                'owner_name' => 'Approval Workflow Construction diary 2 · Salma Farouk Copperyard · Copperyard',
                'location_name' => 'Salma Farouk Copperyard',
                'follow_up_on' => '2026-12-16',
                'closed_flag' => false,
                'witness_name' => 'Salma Farouk Copperyard',
                'happened_at' => '2026-12-16 09:15:00'
            ]
        );
        ApprovalWorkflowConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Workflow Construction diary 3 · Farid Rahal Copperyard · Copperyard'],
            [
                'owner_name' => 'Approval Workflow Construction diary 3 · Farid Rahal Copperyard · Copperyard',
                'location_name' => 'Farid Rahal Copperyard',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'witness_name' => 'Farid Rahal Copperyard',
                'happened_at' => '2026-12-17 10:15:00'
            ]
        );
        ApprovalWorkflowConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Workflow Construction diary 4 · Amira Farouk Copperyard · Copperyard'],
            [
                'owner_name' => 'Approval Workflow Construction diary 4 · Amira Farouk Copperyard · Copperyard',
                'location_name' => 'Amira Farouk Copperyard',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'witness_name' => 'Amira Farouk Copperyard',
                'happened_at' => '2026-12-18 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-workflow-construction-open'],
            [
                'title' => 'How Copperyard opens Approval Workflow Construction',
                'excerpt' => 'Approval Workflow Construction is the operating desk Copperyard uses in Doha for construction work: customers, stock, money, and the people on the site.',
                'body' => 'Copperyard in Doha runs Approval Workflow Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-workflow-construction-monday'],
            [
                'title' => 'Approval Workflow Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Approval Workflow Construction, then Money · Copperyard, then Diary · Copperyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
