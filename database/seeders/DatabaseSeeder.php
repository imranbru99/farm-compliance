<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmComplianceRecord;
use App\Models\FarmComplianceParty;
use App\Models\FarmComplianceCash;
use App\Models\FarmComplianceCrew;
use App\Models\FarmComplianceSupply;
use App\Models\FarmComplianceDiary;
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
                'name' => 'Quietpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000515',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-compliance.test'],
            [
                'name' => 'Mateo Duarte Quietpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000005151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-compliance.test'],
            [
                'name' => 'Sofia Cunha Quietpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000005152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietpost',
            'legal_name' => 'Quietpost Farm Compliance',
            'tagline' => 'Farm Compliance in Sao Paulo',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '615 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000515',
            'company_email' => 'hello@farm-compliance.test',
            'whatsapp' => '5500000515',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'QUIE-0515',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Farm Compliance record 1 · Mateo Duarte Quietpost · Quietpost'],
            [
                'control_name' => 'Farm Compliance record 1 · Mateo Duarte Quietpost · Quietpost',
                'rule_ref' => 'Sao Paulo Rule reference 1',
                'next_due' => '2026-12-03',
                'opened_on' => '2026-12-03',
                'window_start' => '2026-12-03 08:15:00',
                'sequence_no' => 67
            ]
        );
        FarmComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Farm Compliance record 2 · Sofia Cunha Quietpost · Quietpost'],
            [
                'control_name' => 'Farm Compliance record 2 · Sofia Cunha Quietpost · Quietpost',
                'rule_ref' => 'Sao Paulo Rule reference 2',
                'next_due' => '2026-12-04',
                'opened_on' => '2026-12-04',
                'window_start' => '2026-12-04 09:15:00',
                'sequence_no' => 72
            ]
        );
        FarmComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Farm Compliance record 3 · Camila Duarte Quietpost · Quietpost'],
            [
                'control_name' => 'Farm Compliance record 3 · Camila Duarte Quietpost · Quietpost',
                'rule_ref' => 'Sao Paulo Rule reference 3',
                'next_due' => '2026-12-05',
                'opened_on' => '2026-12-05',
                'window_start' => '2026-12-05 10:15:00',
                'sequence_no' => 77
            ]
        );
        FarmComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Farm Compliance record 4 · Andre Cunha Quietpost · Quietpost'],
            [
                'control_name' => 'Farm Compliance record 4 · Andre Cunha Quietpost · Quietpost',
                'rule_ref' => 'Sao Paulo Rule reference 4',
                'next_due' => '2026-12-06',
                'opened_on' => '2026-12-06',
                'window_start' => '2026-12-06 11:15:00',
                'sequence_no' => 82
            ]
        );
        FarmComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Farm Compliance party 1 · Lucia Duarte Quietpost · Quietpost'],
            [
                'account_name' => 'Farm Compliance party 1 · Lucia Duarte Quietpost · Quietpost',
                'contact_name' => 'Lucia Duarte Quietpost',
                'credit_ok' => true,
                'window_start' => '2026-12-03 08:15:00',
                'approved_flag' => true,
                'source_name' => 'Lucia Duarte Quietpost'
            ]
        );
        FarmComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Farm Compliance party 2 · Diego Cunha Quietpost · Quietpost'],
            [
                'account_name' => 'Farm Compliance party 2 · Diego Cunha Quietpost · Quietpost',
                'contact_name' => 'Diego Cunha Quietpost',
                'credit_ok' => false,
                'window_start' => '2026-12-04 09:15:00',
                'approved_flag' => false,
                'source_name' => 'Diego Cunha Quietpost'
            ]
        );
        FarmComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Farm Compliance party 3 · Valentina Duarte Quietpost · Quietpost'],
            [
                'account_name' => 'Farm Compliance party 3 · Valentina Duarte Quietpost · Quietpost',
                'contact_name' => 'Valentina Duarte Quietpost',
                'credit_ok' => true,
                'window_start' => '2026-12-05 10:15:00',
                'approved_flag' => true,
                'source_name' => 'Valentina Duarte Quietpost'
            ]
        );
        FarmComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Farm Compliance party 4 · Noah Cunha Quietpost · Quietpost'],
            [
                'account_name' => 'Farm Compliance party 4 · Noah Cunha Quietpost · Quietpost',
                'contact_name' => 'Noah Cunha Quietpost',
                'credit_ok' => false,
                'window_start' => '2026-12-06 11:15:00',
                'approved_flag' => false,
                'source_name' => 'Noah Cunha Quietpost'
            ]
        );
        FarmComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Farm Compliance cash 1 · Isabella Duarte Quietpost · Quietpost'],
            [
                'money_title' => 'Farm Compliance cash 1 · Isabella Duarte Quietpost · Quietpost',
                'payer_name' => 'Isabella Duarte Quietpost',
                'chase_on' => '2026-12-03',
                'currency_code' => 'Sao Paulo Currency 1',
                'late_fee' => 247.00,
                'approved_flag' => true
            ]
        );
        FarmComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Farm Compliance cash 2 · Leo Cunha Quietpost · Quietpost'],
            [
                'money_title' => 'Farm Compliance cash 2 · Leo Cunha Quietpost · Quietpost',
                'payer_name' => 'Leo Cunha Quietpost',
                'chase_on' => '2026-12-04',
                'currency_code' => 'Sao Paulo Currency 2',
                'late_fee' => 271.00,
                'approved_flag' => false
            ]
        );
        FarmComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Farm Compliance cash 3 · Maya Duarte Quietpost · Quietpost'],
            [
                'money_title' => 'Farm Compliance cash 3 · Maya Duarte Quietpost · Quietpost',
                'payer_name' => 'Maya Duarte Quietpost',
                'chase_on' => '2026-12-05',
                'currency_code' => 'Sao Paulo Currency 3',
                'late_fee' => 295.00,
                'approved_flag' => true
            ]
        );
        FarmComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Farm Compliance cash 4 · Owen Cunha Quietpost · Quietpost'],
            [
                'money_title' => 'Farm Compliance cash 4 · Owen Cunha Quietpost · Quietpost',
                'payer_name' => 'Owen Cunha Quietpost',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Sao Paulo Currency 4',
                'late_fee' => 319.00,
                'approved_flag' => false
            ]
        );
        FarmComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Compliance crew 1 · Mateo Duarte Quietpost · Quietpost'],
            [
                'crew_name' => 'Farm Compliance crew 1 · Mateo Duarte Quietpost · Quietpost',
                'shift_name' => 'open',
                'hourly_rate' => 258.00,
                'hours_week' => 67,
                'review_on' => '2026-12-03',
                'badge_code' => 'Sao Paulo Badge 1'
            ]
        );
        FarmComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Compliance crew 2 · Sofia Cunha Quietpost · Quietpost'],
            [
                'crew_name' => 'Farm Compliance crew 2 · Sofia Cunha Quietpost · Quietpost',
                'shift_name' => 'mid',
                'hourly_rate' => 282.00,
                'hours_week' => 72,
                'review_on' => '2026-12-04',
                'badge_code' => 'Sao Paulo Badge 2'
            ]
        );
        FarmComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Compliance crew 3 · Camila Duarte Quietpost · Quietpost'],
            [
                'crew_name' => 'Farm Compliance crew 3 · Camila Duarte Quietpost · Quietpost',
                'shift_name' => 'close',
                'hourly_rate' => 306.00,
                'hours_week' => 77,
                'review_on' => '2026-12-05',
                'badge_code' => 'Sao Paulo Badge 3'
            ]
        );
        FarmComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Compliance crew 4 · Andre Cunha Quietpost · Quietpost'],
            [
                'crew_name' => 'Farm Compliance crew 4 · Andre Cunha Quietpost · Quietpost',
                'shift_name' => 'night',
                'hourly_rate' => 330.00,
                'hours_week' => 82,
                'review_on' => '2026-12-06',
                'badge_code' => 'Sao Paulo Badge 4'
            ]
        );
        FarmComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Compliance supply 1 · Lucia Duarte Quietpost · Quietpost'],
            [
                'supplier_name' => 'Farm Compliance supply 1 · Lucia Duarte Quietpost · Quietpost',
                'sku_code' => 'Sao Paulo Supplier SKU 1',
                'last_cost' => 269.00,
                'lead_days' => 67,
                'contract_until' => '2026-12-03',
                'tax_number' => 'Sao Paulo Tax number 1'
            ]
        );
        FarmComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Compliance supply 2 · Diego Cunha Quietpost · Quietpost'],
            [
                'supplier_name' => 'Farm Compliance supply 2 · Diego Cunha Quietpost · Quietpost',
                'sku_code' => 'Sao Paulo Supplier SKU 2',
                'last_cost' => 293.00,
                'lead_days' => 72,
                'contract_until' => '2026-12-04',
                'tax_number' => 'Sao Paulo Tax number 2'
            ]
        );
        FarmComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Compliance supply 3 · Valentina Duarte Quietpost · Quietpost'],
            [
                'supplier_name' => 'Farm Compliance supply 3 · Valentina Duarte Quietpost · Quietpost',
                'sku_code' => 'Sao Paulo Supplier SKU 3',
                'last_cost' => 317.00,
                'lead_days' => 77,
                'contract_until' => '2026-12-05',
                'tax_number' => 'Sao Paulo Tax number 3'
            ]
        );
        FarmComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Compliance supply 4 · Noah Cunha Quietpost · Quietpost'],
            [
                'supplier_name' => 'Farm Compliance supply 4 · Noah Cunha Quietpost · Quietpost',
                'sku_code' => 'Sao Paulo Supplier SKU 4',
                'last_cost' => 341.00,
                'lead_days' => 82,
                'contract_until' => '2026-12-06',
                'tax_number' => 'Sao Paulo Tax number 4'
            ]
        );
        FarmComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Compliance diary 1 · Isabella Duarte Quietpost · Quietpost'],
            [
                'entry_title' => 'Farm Compliance diary 1 · Isabella Duarte Quietpost · Quietpost',
                'happened_at' => '2026-12-03 08:15:00',
                'location_name' => 'Isabella Duarte Quietpost',
                'public_flag' => true,
                'next_step' => 'Sao Paulo Next step 1',
                'diary_note' => 'Farm Compliance diary 1 · Isabella Duarte Quietpost · Quietpost is a agriculture row for Quietpost in Sao Paulo, Brazil. The amount on this row is 280.00 BRL. It belongs on the Diary · Quietpost book and is not reused by another application.'
            ]
        );
        FarmComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Compliance diary 2 · Leo Cunha Quietpost · Quietpost'],
            [
                'entry_title' => 'Farm Compliance diary 2 · Leo Cunha Quietpost · Quietpost',
                'happened_at' => '2026-12-04 09:15:00',
                'location_name' => 'Leo Cunha Quietpost',
                'public_flag' => false,
                'next_step' => 'Sao Paulo Next step 2',
                'diary_note' => 'Farm Compliance diary 2 · Leo Cunha Quietpost · Quietpost is a agriculture row for Quietpost in Sao Paulo, Brazil. The amount on this row is 304.00 BRL. It belongs on the Diary · Quietpost book and is not reused by another application.'
            ]
        );
        FarmComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Compliance diary 3 · Maya Duarte Quietpost · Quietpost'],
            [
                'entry_title' => 'Farm Compliance diary 3 · Maya Duarte Quietpost · Quietpost',
                'happened_at' => '2026-12-05 10:15:00',
                'location_name' => 'Maya Duarte Quietpost',
                'public_flag' => true,
                'next_step' => 'Sao Paulo Next step 3',
                'diary_note' => 'Farm Compliance diary 3 · Maya Duarte Quietpost · Quietpost is a agriculture row for Quietpost in Sao Paulo, Brazil. The amount on this row is 328.00 BRL. It belongs on the Diary · Quietpost book and is not reused by another application.'
            ]
        );
        FarmComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Compliance diary 4 · Owen Cunha Quietpost · Quietpost'],
            [
                'entry_title' => 'Farm Compliance diary 4 · Owen Cunha Quietpost · Quietpost',
                'happened_at' => '2026-12-06 11:15:00',
                'location_name' => 'Owen Cunha Quietpost',
                'public_flag' => false,
                'next_step' => 'Sao Paulo Next step 4',
                'diary_note' => 'Farm Compliance diary 4 · Owen Cunha Quietpost · Quietpost is a agriculture row for Quietpost in Sao Paulo, Brazil. The amount on this row is 352.00 BRL. It belongs on the Diary · Quietpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-compliance-open'],
            [
                'title' => 'How Quietpost opens Farm Compliance',
                'excerpt' => 'Quietpost keeps Farm Compliance on one screen so a agriculture team in Sao Paulo can see jobs, stock, and cash together.',
                'body' => 'Quietpost in Sao Paulo runs Farm Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-compliance-monday'],
            [
                'title' => 'Farm Compliance Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Compliance, then Money · Quietpost, then Diary · Quietpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
