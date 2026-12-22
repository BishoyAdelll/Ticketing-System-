<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketSystemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Channels
        $channels = [
            'Meeting', 'Phone Call', 'WhatsApp', 'Email', 'Private Email',
            'Hot Line', 'SMS', 'Zoom Meeting', 'Walk-in',
            'Escalated from Teammate', 'Escalated from Finance',
            'Escalated from Collections', 'Escalated from Top Management',
            'Escalated from Sales', 'Escalated from Marketing / Social Media',
            'Escalated from Contracting', 'Escalated from Legal',
        ];

        foreach ($channels as $name) {
            DB::table('channels')->updateOrInsert(
                ['name' => $name],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }

        // 2. Types
        $types = ['Complaint', 'Request', 'Inquiry'];

        foreach ($types as $name) {
            DB::table('types')->updateOrInsert(
                ['name' => $name],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }

        // 3. Status
        $statuses = [
            'Open', 'In-progress', 'Closed', 'Approved',
            'Cancelled', 'Solved', 'Wrong Entry',
        ];

        foreach ($statuses as $name) {
            DB::table('status')->updateOrInsert(
                ['name' => $name],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }

        // 4. Priorities
        $priorities = ['Low', 'Normal', 'High', 'Urgent'];

        foreach ($priorities as $name) {
            DB::table('priorities')->updateOrInsert(
                ['name' => $name],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }

        // 5. Departments, Categories & Department Categories
        $departmentsData = [
            'Finance' => [
                'Statement of account to Client', 'Statement of Penalty', 'Withdraw Cheques',
                'Postpone Maintenance', 'Postpone Installment', 'Installment Penalty',
                'Cheques Replacement', 'Financial status', 'An Account Statement Addressed to the Tax Authority',
                'Cash discount', 'Delivery Payment Postponing', 'Invoice',
                'Payment Confirmation', 'Payment Allocation', 'Payment Receipt',
                'Outstanding balance', 'Payment method change', 'Early settlement',
            ],
            'Finance & Operation' => [
                'Adding Parking', 'Adding club house', 'Clearance',
                'Change for ownership first degree', 'Unit upgrade', 'Cancellation Without refund',
                'Change for ownership', 'Pricing calculation', 'Cancellation With refund',
                'Garden Area', 'Contract amendment', 'Discount request',
            ],
            'Collections' => [
                'Waiving penalty', 'Past due settlement', 'Maintenance - outstanding balance',
                'Hold cheque within grace period', 'Installment reschedule', 'Maintenance reschedule',
                'UPS Fees', 'Installment - outstanding balance', 'Bank transfer',
                'Cheque collection', 'Delivery Delay Penalty', 'Installment deferral',
                'Payment PTP', 'Collection Follow-up', 'Bounced cheques',
            ],
            'Development' => [
                'Cost of technical modifications',
            ],
            'Engineering' => [
                'PDF layout', 'AutoCAD request', 'Area variation - minus',
                'Area variation - plus', 'Technical modifications - Construction phase',
                'Gross Vs. net area Calculation', 'Modification', 'Area confirmation',
                'Unit layout', 'Structural modification',
            ],
            'Sales' => [
                'Misselling', 'New unit purchase - same project', 'New unit purchase - other project',
            ],
            'Legal' => [
                'Notification via court', 'Final termination', 'Exception in contract',
                'Legal inquiry', 'Legal notice', 'Power of Attorney',
                'Ownership Documentation', 'Customer legal complaint',
            ],
            'Sales operations-Contracting' => [
                'Delivery contract', 'Customer data update', 'Change address',
                'Contract copy request', 'Contract status', 'Pricing',
            ],
            'Property Handover' => [
                'HO Document / Receiving', 'HO Document / signing overseas', 'HO Document / signing',
                'Site visit Before handover Receiving', 'Handover appointment inspection / Clear',
                'Handover appointment inspection / penalties', 'Handover status inquiry', 'Delivery delay',
                'Snag rectification follow-up', 'Refusal to accept unit', 'Technical modifications - Post handover',
                'Snags rectification', 'Measuring unit', 'Modification approval',
                'NL letter / UNIT IS READY CALL', 'Finishing Permission', 'Insurance cheque release',
            ],
            'CS' => [
                'Welcome on Board', 'Construction Update',
            ],
        ];

        foreach ($departmentsData as $deptName => $categories) {
            // إضافة الإدارة مع إيميل تجريبي عشان العمود مش nullable
            $email = Str::slug($deptName) . '@example.com';

            DB::table('departments')->updateOrInsert(
                ['name' => $deptName],
                [
                    'email' => $email,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $departmentId = DB::table('departments')->where('name', $deptName)->value('id');

            foreach ($categories as $categoryName) {
                // 1. إضافة الـ Category في جدول categories
                DB::table('categories')->updateOrInsert(
                    ['name' => $categoryName],
                    ['created_at' => $now, 'updated_at' => $now]
                );

                $categoryId = DB::table('categories')->where('name', $categoryName)->value('id');

                // 2. ربط الإدارة بالـ Category والـ SLA في department_categories
                DB::table('department_categories')->updateOrInsert(
                    [
                        'department_id' => $departmentId,
                        'category_id' => $categoryId,
                    ],
                    [
                        'task_sla_days' => 3,
                        'ticket_sla_days' => 5,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}