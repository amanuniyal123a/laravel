<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $leads = [
            [
                'name' => 'Rahul Sharma',
                'email' => 'rahul@example.com',
                'phone' => '9876543210',
                'company' => 'Tech Solutions',
                'status' => 'new',
                'notes' => 'Interested in CRM software.',
            ],
            [
                'name' => 'Priya Verma',
                'email' => 'priya@example.com',
                'phone' => '9876543211',
                'company' => 'Digital World',
                'status' => 'contacted',
                'notes' => 'Contacted through email.',
            ],
            [
                'name' => 'Amit Kumar',
                'email' => 'amit@example.com',
                'phone' => '9876543212',
                'company' => 'WebTech',
                'status' => 'qualified',
                'notes' => 'Ready for a product demo.',
            ],
            [
                'name' => 'Neha Gupta',
                'email' => 'neha@example.com',
                'phone' => '9876543213',
                'company' => 'Creative Studio',
                'status' => 'new',
                'notes' => 'Requested pricing details.',
            ],
            [
                'name' => 'Vikas Singh',
                'email' => 'vikas@example.com',
                'phone' => '9876543214',
                'company' => 'Global IT',
                'status' => 'lost',
                'notes' => 'Chose another service provider.',
            ],
            [
                'name' => 'Anjali Mehta',
                'email' => 'anjali@example.com',
                'phone' => '9876543215',
                'company' => 'Smart Business',
                'status' => 'contacted',
                'notes' => 'Follow-up required.',
            ],
            [
                'name' => 'Rohit Malhotra',
                'email' => 'rohit@example.com',
                'phone' => '9876543216',
                'company' => 'NextGen Solutions',
                'status' => 'qualified',
                'notes' => 'Interested in annual subscription.',
            ],
            [
                'name' => 'Simran Kaur',
                'email' => 'simran@example.com',
                'phone' => '9876543217',
                'company' => 'Bright Future',
                'status' => 'new',
                'notes' => 'Lead generated from website.',
            ],
            [
                'name' => 'Karan Patel',
                'email' => 'karan@example.com',
                'phone' => '9876543218',
                'company' => 'Business Hub',
                'status' => 'contacted',
                'notes' => 'Discussed product features.',
            ],
            [
                'name' => 'Pooja Sharma',
                'email' => 'pooja@example.com',
                'phone' => '9876543219',
                'company' => 'Elite Enterprises',
                'status' => 'qualified',
                'notes' => 'Waiting for final confirmation.',
            ],
        ];

        foreach ($leads as $lead) {
            Lead::create($lead);
        }
    }
}
