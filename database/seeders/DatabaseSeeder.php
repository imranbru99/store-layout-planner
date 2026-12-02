<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StoreLayoutPlannerRecord;
use App\Models\StoreLayoutPlannerParty;
use App\Models\StoreLayoutPlannerCash;
use App\Models\StoreLayoutPlannerCrew;
use App\Models\StoreLayoutPlannerSupply;
use App\Models\StoreLayoutPlannerDiary;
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
                'name' => 'Sablelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000045',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@store-layout-planner.test'],
            [
                'name' => 'Elena Silva Sablelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000000451',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@store-layout-planner.test'],
            [
                'name' => 'Jonas Horvat Sablelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000000452',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sablelane',
            'legal_name' => 'Sablelane Store Layout Planner',
            'tagline' => 'Store Layout Planner in Sydney',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '145 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000045',
            'company_email' => 'hello@store-layout-planner.test',
            'whatsapp' => '6100000045',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'SABL-0045',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StoreLayoutPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Layout Planner record 1 · Elena Silva Sablelane · Sablelane'],
            [
                'counter_name' => 'Store Layout Planner record 1 · Elena Silva Sablelane · Sablelane',
                'sku_code' => 'Sydney SKU 1',
                'aisle_code' => 'Sydney Aisle 1',
                'sold_on' => '2026-12-19',
                'approved_flag' => true,
                'source_name' => 'Elena Silva Sablelane'
            ]
        );
        StoreLayoutPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Layout Planner record 2 · Jonas Horvat Sablelane · Sablelane'],
            [
                'counter_name' => 'Store Layout Planner record 2 · Jonas Horvat Sablelane · Sablelane',
                'sku_code' => 'Sydney SKU 2',
                'aisle_code' => 'Sydney Aisle 2',
                'sold_on' => '2026-12-20',
                'approved_flag' => false,
                'source_name' => 'Jonas Horvat Sablelane'
            ]
        );
        StoreLayoutPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Layout Planner record 3 · Ines Silva Sablelane · Sablelane'],
            [
                'counter_name' => 'Store Layout Planner record 3 · Ines Silva Sablelane · Sablelane',
                'sku_code' => 'Sydney SKU 3',
                'aisle_code' => 'Sydney Aisle 3',
                'sold_on' => '2026-12-21',
                'approved_flag' => true,
                'source_name' => 'Ines Silva Sablelane'
            ]
        );
        StoreLayoutPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Layout Planner record 4 · Hugo Horvat Sablelane · Sablelane'],
            [
                'counter_name' => 'Store Layout Planner record 4 · Hugo Horvat Sablelane · Sablelane',
                'sku_code' => 'Sydney SKU 4',
                'aisle_code' => 'Sydney Aisle 4',
                'sold_on' => '2026-12-22',
                'approved_flag' => false,
                'source_name' => 'Hugo Horvat Sablelane'
            ]
        );
        StoreLayoutPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Layout Planner party 1 · Greta Silva Sablelane · Sablelane'],
            [
                'shopper_name' => 'Store Layout Planner party 1 · Greta Silva Sablelane · Sablelane',
                'loyalty_code' => 'Sydney Loyalty code 1',
                'visit_count' => 47,
                'preferred_aisle' => 'Sydney Preferred aisle 1',
                'location_name' => 'Greta Silva Sablelane',
                'condition_note' => 'Store Layout Planner party 1 · Greta Silva Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 906.00 AUD. It belongs on the Accounts · Store Layout Planner book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Layout Planner party 2 · Luca Horvat Sablelane · Sablelane'],
            [
                'shopper_name' => 'Store Layout Planner party 2 · Luca Horvat Sablelane · Sablelane',
                'loyalty_code' => 'Sydney Loyalty code 2',
                'visit_count' => 52,
                'preferred_aisle' => 'Sydney Preferred aisle 2',
                'location_name' => 'Luca Horvat Sablelane',
                'condition_note' => 'Store Layout Planner party 2 · Luca Horvat Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 930.00 AUD. It belongs on the Accounts · Store Layout Planner book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Layout Planner party 3 · Freya Silva Sablelane · Sablelane'],
            [
                'shopper_name' => 'Store Layout Planner party 3 · Freya Silva Sablelane · Sablelane',
                'loyalty_code' => 'Sydney Loyalty code 3',
                'visit_count' => 57,
                'preferred_aisle' => 'Sydney Preferred aisle 3',
                'location_name' => 'Freya Silva Sablelane',
                'condition_note' => 'Store Layout Planner party 3 · Freya Silva Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 954.00 AUD. It belongs on the Accounts · Store Layout Planner book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Layout Planner party 4 · Mateo Horvat Sablelane · Sablelane'],
            [
                'shopper_name' => 'Store Layout Planner party 4 · Mateo Horvat Sablelane · Sablelane',
                'loyalty_code' => 'Sydney Loyalty code 4',
                'visit_count' => 62,
                'preferred_aisle' => 'Sydney Preferred aisle 4',
                'location_name' => 'Mateo Horvat Sablelane',
                'condition_note' => 'Store Layout Planner party 4 · Mateo Horvat Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 978.00 AUD. It belongs on the Accounts · Store Layout Planner book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Store Layout Planner cash 1 · Clara Silva Sablelane · Sablelane'],
            [
                'money_title' => 'Store Layout Planner cash 1 · Clara Silva Sablelane · Sablelane',
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'net_amount' => 917.00,
                'tax_amount' => 917.00,
                'money_note' => 'Store Layout Planner cash 1 · Clara Silva Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 917.00 AUD. It belongs on the Money · Sablelane book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Store Layout Planner cash 2 · Soren Horvat Sablelane · Sablelane'],
            [
                'money_title' => 'Store Layout Planner cash 2 · Soren Horvat Sablelane · Sablelane',
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'net_amount' => 941.00,
                'tax_amount' => 941.00,
                'money_note' => 'Store Layout Planner cash 2 · Soren Horvat Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 941.00 AUD. It belongs on the Money · Sablelane book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Store Layout Planner cash 3 · Petra Silva Sablelane · Sablelane'],
            [
                'money_title' => 'Store Layout Planner cash 3 · Petra Silva Sablelane · Sablelane',
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'net_amount' => 965.00,
                'tax_amount' => 965.00,
                'money_note' => 'Store Layout Planner cash 3 · Petra Silva Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 965.00 AUD. It belongs on the Money · Sablelane book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Store Layout Planner cash 4 · Nolan Horvat Sablelane · Sablelane'],
            [
                'money_title' => 'Store Layout Planner cash 4 · Nolan Horvat Sablelane · Sablelane',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'net_amount' => 989.00,
                'tax_amount' => 989.00,
                'money_note' => 'Store Layout Planner cash 4 · Nolan Horvat Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 989.00 AUD. It belongs on the Money · Sablelane book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Layout Planner crew 1 · Elena Silva Sablelane · Sablelane'],
            [
                'crew_name' => 'Store Layout Planner crew 1 · Elena Silva Sablelane · Sablelane',
                'shift_name' => 'open',
                'hourly_rate' => 928.00,
                'active_crew' => true,
                'station_name' => 'Elena Silva Sablelane',
                'crew_note' => 'Store Layout Planner crew 1 · Elena Silva Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 928.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Layout Planner crew 2 · Jonas Horvat Sablelane · Sablelane'],
            [
                'crew_name' => 'Store Layout Planner crew 2 · Jonas Horvat Sablelane · Sablelane',
                'shift_name' => 'mid',
                'hourly_rate' => 952.00,
                'active_crew' => false,
                'station_name' => 'Jonas Horvat Sablelane',
                'crew_note' => 'Store Layout Planner crew 2 · Jonas Horvat Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 952.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Layout Planner crew 3 · Ines Silva Sablelane · Sablelane'],
            [
                'crew_name' => 'Store Layout Planner crew 3 · Ines Silva Sablelane · Sablelane',
                'shift_name' => 'close',
                'hourly_rate' => 976.00,
                'active_crew' => true,
                'station_name' => 'Ines Silva Sablelane',
                'crew_note' => 'Store Layout Planner crew 3 · Ines Silva Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 976.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Layout Planner crew 4 · Hugo Horvat Sablelane · Sablelane'],
            [
                'crew_name' => 'Store Layout Planner crew 4 · Hugo Horvat Sablelane · Sablelane',
                'shift_name' => 'night',
                'hourly_rate' => 1000.00,
                'active_crew' => false,
                'station_name' => 'Hugo Horvat Sablelane',
                'crew_note' => 'Store Layout Planner crew 4 · Hugo Horvat Sablelane · Sablelane is a retail row for Sablelane in Sydney, Australia. The amount on this row is 1000.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.'
            ]
        );
        StoreLayoutPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Layout Planner supply 1 · Greta Silva Sablelane · Sablelane'],
            [
                'supplier_name' => 'Store Layout Planner supply 1 · Greta Silva Sablelane · Sablelane',
                'sku_code' => 'Sydney Supplier SKU 1',
                'last_cost' => 939.00,
                'next_delivery' => '2026-12-19',
                'preferred' => true,
                'tax_number' => 'Sydney Tax number 1'
            ]
        );
        StoreLayoutPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Layout Planner supply 2 · Luca Horvat Sablelane · Sablelane'],
            [
                'supplier_name' => 'Store Layout Planner supply 2 · Luca Horvat Sablelane · Sablelane',
                'sku_code' => 'Sydney Supplier SKU 2',
                'last_cost' => 963.00,
                'next_delivery' => '2026-12-20',
                'preferred' => false,
                'tax_number' => 'Sydney Tax number 2'
            ]
        );
        StoreLayoutPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Layout Planner supply 3 · Freya Silva Sablelane · Sablelane'],
            [
                'supplier_name' => 'Store Layout Planner supply 3 · Freya Silva Sablelane · Sablelane',
                'sku_code' => 'Sydney Supplier SKU 3',
                'last_cost' => 987.00,
                'next_delivery' => '2026-12-21',
                'preferred' => true,
                'tax_number' => 'Sydney Tax number 3'
            ]
        );
        StoreLayoutPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Layout Planner supply 4 · Mateo Horvat Sablelane · Sablelane'],
            [
                'supplier_name' => 'Store Layout Planner supply 4 · Mateo Horvat Sablelane · Sablelane',
                'sku_code' => 'Sydney Supplier SKU 4',
                'last_cost' => 1011.00,
                'next_delivery' => '2026-12-22',
                'preferred' => false,
                'tax_number' => 'Sydney Tax number 4'
            ]
        );
        StoreLayoutPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Layout Planner diary 1 · Clara Silva Sablelane · Sablelane'],
            [
                'entry_title' => 'Store Layout Planner diary 1 · Clara Silva Sablelane · Sablelane',
                'happened_at' => '2026-12-19 08:15:00',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => true,
                'witness_name' => 'Clara Silva Sablelane',
                'cost_impact' => 950.00
            ]
        );
        StoreLayoutPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Layout Planner diary 2 · Soren Horvat Sablelane · Sablelane'],
            [
                'entry_title' => 'Store Layout Planner diary 2 · Soren Horvat Sablelane · Sablelane',
                'happened_at' => '2026-12-20 09:15:00',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => false,
                'witness_name' => 'Soren Horvat Sablelane',
                'cost_impact' => 974.00
            ]
        );
        StoreLayoutPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Layout Planner diary 3 · Petra Silva Sablelane · Sablelane'],
            [
                'entry_title' => 'Store Layout Planner diary 3 · Petra Silva Sablelane · Sablelane',
                'happened_at' => '2026-12-21 10:15:00',
                'follow_up_on' => '2026-12-21',
                'closed_flag' => true,
                'witness_name' => 'Petra Silva Sablelane',
                'cost_impact' => 998.00
            ]
        );
        StoreLayoutPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Layout Planner diary 4 · Nolan Horvat Sablelane · Sablelane'],
            [
                'entry_title' => 'Store Layout Planner diary 4 · Nolan Horvat Sablelane · Sablelane',
                'happened_at' => '2026-12-22 11:15:00',
                'follow_up_on' => '2026-12-22',
                'closed_flag' => false,
                'witness_name' => 'Nolan Horvat Sablelane',
                'cost_impact' => 1022.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'store-layout-planner-open'],
            [
                'title' => 'How Sablelane opens Store Layout Planner',
                'excerpt' => 'Open Sablelane when the shop in Sydney needs Store Layout Planner handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Sablelane in Sydney runs Store Layout Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'store-layout-planner-monday'],
            [
                'title' => 'Store Layout Planner Monday checklist',
                'category' => 'retail',
                'body' => 'Open Store Layout Planner, then Money · Sablelane, then Diary · Sablelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
