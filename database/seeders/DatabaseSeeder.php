<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyControlPanelRecord;
use App\Models\PropertyControlPanelParty;
use App\Models\PropertyControlPanelCash;
use App\Models\PropertyControlPanelCrew;
use App\Models\PropertyControlPanelSupply;
use App\Models\PropertyControlPanelDiary;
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
                'name' => 'Grovetable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000433',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-control-panel.test'],
            [
                'name' => 'Elena Keller Grovetable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000004331',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-control-panel.test'],
            [
                'name' => 'Jonas Lind Grovetable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000004332',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grovetable',
            'legal_name' => 'Grovetable Property Control Panel',
            'tagline' => 'Property Control Panel in Rome',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '533 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000433',
            'company_email' => 'hello@property-control-panel.test',
            'whatsapp' => '3900000433',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'GROV-0433',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyControlPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Property Control Panel record 1 · Elena Keller Grovetable · Grovetable'],
            [
                'property_code' => 'Property Control Panel record 1 · Elena Keller Grovetable · Grovetable',
                'address_line' => 'Rome Address 1',
                'available_on' => '2026-12-02',
                'keys_ready' => true,
                'agent_name' => 'Elena Keller Grovetable',
                'sequence_no' => 75
            ]
        );
        PropertyControlPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Property Control Panel record 2 · Jonas Lind Grovetable · Grovetable'],
            [
                'property_code' => 'Property Control Panel record 2 · Jonas Lind Grovetable · Grovetable',
                'address_line' => 'Rome Address 2',
                'available_on' => '2026-12-03',
                'keys_ready' => false,
                'agent_name' => 'Jonas Lind Grovetable',
                'sequence_no' => 80
            ]
        );
        PropertyControlPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Property Control Panel record 3 · Ines Keller Grovetable · Grovetable'],
            [
                'property_code' => 'Property Control Panel record 3 · Ines Keller Grovetable · Grovetable',
                'address_line' => 'Rome Address 3',
                'available_on' => '2026-12-04',
                'keys_ready' => true,
                'agent_name' => 'Ines Keller Grovetable',
                'sequence_no' => 85
            ]
        );
        PropertyControlPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Property Control Panel record 4 · Hugo Lind Grovetable · Grovetable'],
            [
                'property_code' => 'Property Control Panel record 4 · Hugo Lind Grovetable · Grovetable',
                'address_line' => 'Rome Address 4',
                'available_on' => '2026-12-05',
                'keys_ready' => false,
                'agent_name' => 'Hugo Lind Grovetable',
                'sequence_no' => 90
            ]
        );
        PropertyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Property Control Panel party 1 · Greta Keller Grovetable · Grovetable'],
            [
                'account_name' => 'Property Control Panel party 1 · Greta Keller Grovetable · Grovetable',
                'contact_name' => 'Greta Keller Grovetable',
                'since_on' => '2026-12-02',
                'handler_name' => 'Greta Keller Grovetable',
                'window_start' => '2026-12-02 08:15:00',
                'condition_note' => 'Property Control Panel party 1 · Greta Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3478.00 EUR. It belongs on the Accounts · Property Control Panel book and is not reused by another application.'
            ]
        );
        PropertyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Property Control Panel party 2 · Luca Lind Grovetable · Grovetable'],
            [
                'account_name' => 'Property Control Panel party 2 · Luca Lind Grovetable · Grovetable',
                'contact_name' => 'Luca Lind Grovetable',
                'since_on' => '2026-12-03',
                'handler_name' => 'Luca Lind Grovetable',
                'window_start' => '2026-12-03 09:15:00',
                'condition_note' => 'Property Control Panel party 2 · Luca Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3502.00 EUR. It belongs on the Accounts · Property Control Panel book and is not reused by another application.'
            ]
        );
        PropertyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Property Control Panel party 3 · Freya Keller Grovetable · Grovetable'],
            [
                'account_name' => 'Property Control Panel party 3 · Freya Keller Grovetable · Grovetable',
                'contact_name' => 'Freya Keller Grovetable',
                'since_on' => '2026-12-04',
                'handler_name' => 'Freya Keller Grovetable',
                'window_start' => '2026-12-04 10:15:00',
                'condition_note' => 'Property Control Panel party 3 · Freya Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3526.00 EUR. It belongs on the Accounts · Property Control Panel book and is not reused by another application.'
            ]
        );
        PropertyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Property Control Panel party 4 · Mateo Lind Grovetable · Grovetable'],
            [
                'account_name' => 'Property Control Panel party 4 · Mateo Lind Grovetable · Grovetable',
                'contact_name' => 'Mateo Lind Grovetable',
                'since_on' => '2026-12-05',
                'handler_name' => 'Mateo Lind Grovetable',
                'window_start' => '2026-12-05 11:15:00',
                'condition_note' => 'Property Control Panel party 4 · Mateo Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3550.00 EUR. It belongs on the Accounts · Property Control Panel book and is not reused by another application.'
            ]
        );
        PropertyControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Property Control Panel cash 1 · Clara Keller Grovetable · Grovetable'],
            [
                'reference_code' => 'Property Control Panel cash 1 · Clara Keller Grovetable · Grovetable',
                'chase_on' => '2026-12-02',
                'money_note' => 'Property Control Panel cash 1 · Clara Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3489.00 EUR. It belongs on the Money · Grovetable book and is not reused by another application.',
                'tax_amount' => 3489.00,
                'paid_amount' => 3489.00,
                'money_state' => 'draft'
            ]
        );
        PropertyControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Property Control Panel cash 2 · Soren Lind Grovetable · Grovetable'],
            [
                'reference_code' => 'Property Control Panel cash 2 · Soren Lind Grovetable · Grovetable',
                'chase_on' => '2026-12-03',
                'money_note' => 'Property Control Panel cash 2 · Soren Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3513.00 EUR. It belongs on the Money · Grovetable book and is not reused by another application.',
                'tax_amount' => 3513.00,
                'paid_amount' => 3513.00,
                'money_state' => 'sent'
            ]
        );
        PropertyControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Property Control Panel cash 3 · Petra Keller Grovetable · Grovetable'],
            [
                'reference_code' => 'Property Control Panel cash 3 · Petra Keller Grovetable · Grovetable',
                'chase_on' => '2026-12-04',
                'money_note' => 'Property Control Panel cash 3 · Petra Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3537.00 EUR. It belongs on the Money · Grovetable book and is not reused by another application.',
                'tax_amount' => 3537.00,
                'paid_amount' => 3537.00,
                'money_state' => 'partial'
            ]
        );
        PropertyControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Property Control Panel cash 4 · Nolan Lind Grovetable · Grovetable'],
            [
                'reference_code' => 'Property Control Panel cash 4 · Nolan Lind Grovetable · Grovetable',
                'chase_on' => '2026-12-05',
                'money_note' => 'Property Control Panel cash 4 · Nolan Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3561.00 EUR. It belongs on the Money · Grovetable book and is not reused by another application.',
                'tax_amount' => 3561.00,
                'paid_amount' => 3561.00,
                'money_state' => 'paid'
            ]
        );
        PropertyControlPanelCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Control Panel crew 1 · Elena Keller Grovetable · Grovetable'],
            [
                'badge_code' => 'Property Control Panel crew 1 · Elena Keller Grovetable · Grovetable',
                'crew_note' => 'Property Control Panel crew 1 · Elena Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3500.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.',
                'emergency_name' => 'Elena Keller Grovetable',
                'hired_on' => '2026-12-02',
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        PropertyControlPanelCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Control Panel crew 2 · Jonas Lind Grovetable · Grovetable'],
            [
                'badge_code' => 'Property Control Panel crew 2 · Jonas Lind Grovetable · Grovetable',
                'crew_note' => 'Property Control Panel crew 2 · Jonas Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3524.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.',
                'emergency_name' => 'Jonas Lind Grovetable',
                'hired_on' => '2026-12-03',
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        PropertyControlPanelCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Control Panel crew 3 · Ines Keller Grovetable · Grovetable'],
            [
                'badge_code' => 'Property Control Panel crew 3 · Ines Keller Grovetable · Grovetable',
                'crew_note' => 'Property Control Panel crew 3 · Ines Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3548.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.',
                'emergency_name' => 'Ines Keller Grovetable',
                'hired_on' => '2026-12-04',
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        PropertyControlPanelCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Control Panel crew 4 · Hugo Lind Grovetable · Grovetable'],
            [
                'badge_code' => 'Property Control Panel crew 4 · Hugo Lind Grovetable · Grovetable',
                'crew_note' => 'Property Control Panel crew 4 · Hugo Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3572.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.',
                'emergency_name' => 'Hugo Lind Grovetable',
                'hired_on' => '2026-12-05',
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        PropertyControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Control Panel supply 1 · Greta Keller Grovetable · Grovetable'],
            [
                'contact_name' => 'Property Control Panel supply 1 · Greta Keller Grovetable · Grovetable',
                'min_order' => 75,
                'contract_until' => '2026-12-02',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Keller Grovetable',
                'next_delivery' => '2026-12-02'
            ]
        );
        PropertyControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Control Panel supply 2 · Luca Lind Grovetable · Grovetable'],
            [
                'contact_name' => 'Property Control Panel supply 2 · Luca Lind Grovetable · Grovetable',
                'min_order' => 80,
                'contract_until' => '2026-12-03',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Lind Grovetable',
                'next_delivery' => '2026-12-03'
            ]
        );
        PropertyControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Control Panel supply 3 · Freya Keller Grovetable · Grovetable'],
            [
                'contact_name' => 'Property Control Panel supply 3 · Freya Keller Grovetable · Grovetable',
                'min_order' => 85,
                'contract_until' => '2026-12-04',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Keller Grovetable',
                'next_delivery' => '2026-12-04'
            ]
        );
        PropertyControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Control Panel supply 4 · Mateo Lind Grovetable · Grovetable'],
            [
                'contact_name' => 'Property Control Panel supply 4 · Mateo Lind Grovetable · Grovetable',
                'min_order' => 90,
                'contract_until' => '2026-12-05',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Lind Grovetable',
                'next_delivery' => '2026-12-05'
            ]
        );
        PropertyControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Control Panel diary 1 · Clara Keller Grovetable · Grovetable'],
            [
                'attachment_ref' => 'Property Control Panel diary 1 · Clara Keller Grovetable · Grovetable',
                'cost_impact' => 3522.00,
                'public_flag' => true,
                'next_step' => 'Rome Next step 1',
                'diary_note' => 'Property Control Panel diary 1 · Clara Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3522.00 EUR. It belongs on the Diary · Grovetable book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        PropertyControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Control Panel diary 2 · Soren Lind Grovetable · Grovetable'],
            [
                'attachment_ref' => 'Property Control Panel diary 2 · Soren Lind Grovetable · Grovetable',
                'cost_impact' => 3546.00,
                'public_flag' => false,
                'next_step' => 'Rome Next step 2',
                'diary_note' => 'Property Control Panel diary 2 · Soren Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3546.00 EUR. It belongs on the Diary · Grovetable book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        PropertyControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Control Panel diary 3 · Petra Keller Grovetable · Grovetable'],
            [
                'attachment_ref' => 'Property Control Panel diary 3 · Petra Keller Grovetable · Grovetable',
                'cost_impact' => 3570.00,
                'public_flag' => true,
                'next_step' => 'Rome Next step 3',
                'diary_note' => 'Property Control Panel diary 3 · Petra Keller Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3570.00 EUR. It belongs on the Diary · Grovetable book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        PropertyControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Property Control Panel diary 4 · Nolan Lind Grovetable · Grovetable'],
            [
                'attachment_ref' => 'Property Control Panel diary 4 · Nolan Lind Grovetable · Grovetable',
                'cost_impact' => 3594.00,
                'public_flag' => false,
                'next_step' => 'Rome Next step 4',
                'diary_note' => 'Property Control Panel diary 4 · Nolan Lind Grovetable · Grovetable is a real estate row for Grovetable in Rome, Italy. The amount on this row is 3594.00 EUR. It belongs on the Diary · Grovetable book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-control-panel-open'],
            [
                'title' => 'How Grovetable opens Property Control Panel',
                'excerpt' => 'Property Control Panel is the operating desk Grovetable uses in Rome for real estate work: customers, stock, money, and the people on the portfolio.',
                'body' => 'Grovetable in Rome runs Property Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-control-panel-monday'],
            [
                'title' => 'Property Control Panel Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Control Panel, then Money · Grovetable, then Diary · Grovetable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
