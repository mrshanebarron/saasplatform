<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Plans
        $starter = Plan::create([
            'name' => 'Starter', 'slug' => 'starter',
            'description' => 'Perfect for solopreneurs getting started with CRM and booking management.',
            'monthly_price' => 29, 'yearly_price' => 290,
            'features' => ['Up to 100 contacts', '50 bookings/month', '1 team member', 'Email support', 'Basic analytics'],
            'max_contacts' => 100, 'max_bookings' => 50, 'max_users' => 1, 'sort_order' => 1,
        ]);

        $professional = Plan::create([
            'name' => 'Professional', 'slug' => 'professional',
            'description' => 'For growing teams that need advanced CRM features and automation.',
            'monthly_price' => 79, 'yearly_price' => 790,
            'features' => ['Up to 1,000 contacts', '500 bookings/month', '5 team members', 'Priority support', 'Advanced analytics', 'Custom fields', 'API access', 'Stripe integration'],
            'max_contacts' => 1000, 'max_bookings' => 500, 'max_users' => 5, 'is_popular' => true, 'sort_order' => 2,
        ]);

        $enterprise = Plan::create([
            'name' => 'Enterprise', 'slug' => 'enterprise',
            'description' => 'Unlimited everything for large organizations with dedicated support.',
            'monthly_price' => 199, 'yearly_price' => 1990,
            'features' => ['Unlimited contacts', 'Unlimited bookings', 'Unlimited team members', 'Dedicated support', 'Custom integrations', 'White-label option', 'SLA guarantee', 'SSO authentication', 'Advanced reporting'],
            'max_contacts' => 99999, 'max_bookings' => 99999, 'max_users' => 999, 'sort_order' => 3,
        ]);

        // Admin user
        $admin = User::create([
            'name' => 'Admin User', 'email' => 'admin@demo.com', 'password' => bcrypt('password'),
            'role' => 'admin', 'company' => 'SaaSPlatform Inc.', 'phone' => '+61 2 9876 5432',
        ]);

        // Demo users with subscriptions
        $users = [
            ['name' => 'Sarah Mitchell', 'email' => 'sarah@example.com', 'company' => 'Mitchell Consulting', 'plan' => $professional, 'cycle' => 'yearly'],
            ['name' => 'James Chen', 'email' => 'james@example.com', 'company' => 'Chen Wellness Studio', 'plan' => $starter, 'cycle' => 'monthly'],
            ['name' => 'Emma Thompson', 'email' => 'emma@example.com', 'company' => 'Thompson Real Estate', 'plan' => $enterprise, 'cycle' => 'yearly'],
            ['name' => 'David Park', 'email' => 'david@example.com', 'company' => 'Park Design Co', 'plan' => $professional, 'cycle' => 'monthly'],
            ['name' => 'Lisa Wong', 'email' => 'lisa@example.com', 'company' => 'Wong Legal Partners', 'plan' => $starter, 'cycle' => 'monthly'],
        ];

        foreach ($users as $u) {
            $user = User::create([
                'name' => $u['name'], 'email' => $u['email'], 'password' => bcrypt('password'),
                'role' => 'user', 'company' => $u['company'],
            ]);

            $amount = $u['cycle'] === 'yearly' ? $u['plan']->yearly_price : $u['plan']->monthly_price;
            Subscription::create([
                'user_id' => $user->id, 'plan_id' => $u['plan']->id,
                'billing_cycle' => $u['cycle'], 'status' => 'active', 'amount' => $amount,
                'current_period_start' => now()->subDays(rand(5, 25)),
                'current_period_end' => $u['cycle'] === 'yearly' ? now()->addMonths(rand(6, 11)) : now()->addDays(rand(5, 25)),
                'stripe_customer_id' => 'cus_demo_' . strtolower(explode(' ', $u['name'])[1]),
                'stripe_subscription_id' => 'sub_demo_' . rand(100000, 999999),
            ]);

            // Contacts per user
            $contactNames = [
                ['Alex', 'Johnson', 'alex@corp.com', 'TechCorp', 'CTO', 'lead'],
                ['Maria', 'Santos', 'maria@agency.com', 'Digital Agency', 'Director', 'customer'],
                ['Tom', 'Williams', 'tom@startup.io', 'StartupIO', 'Founder', 'customer'],
                ['Rachel', 'Kim', 'rachel@enterprise.com', 'Enterprise Ltd', 'VP Sales', 'lead'],
                ['Mark', 'Davis', null, 'Davis & Sons', 'Owner', 'prospect'],
                ['Sophie', 'Brown', 'sophie@consulting.com', 'Brown Consulting', 'Partner', 'customer'],
            ];

            foreach (array_slice($contactNames, 0, rand(3, 6)) as $c) {
                $contact = Contact::create([
                    'user_id' => $user->id, 'first_name' => $c[0], 'last_name' => $c[1],
                    'email' => $c[2], 'company' => $c[3], 'title' => $c[4], 'status' => $c[5],
                    'source' => ['website', 'referral', 'linkedin', 'event'][array_rand(['website', 'referral', 'linkedin', 'event'])],
                    'lifetime_value' => rand(0, 50) * 100,
                    'last_contact_at' => now()->subDays(rand(0, 30)),
                ]);

                // Bookings per contact
                if (rand(0, 1)) {
                    Booking::create([
                        'user_id' => $user->id, 'contact_id' => $contact->id,
                        'title' => ['Discovery Call', 'Strategy Session', 'Project Kickoff', 'Quarterly Review', 'Demo Presentation'][rand(0, 4)],
                        'status' => ['pending', 'confirmed', 'completed', 'completed', 'completed'][rand(0, 4)],
                        'starts_at' => now()->addDays(rand(-15, 30))->setHour(rand(9, 16)),
                        'ends_at' => now()->addDays(rand(-15, 30))->setHour(rand(10, 17)),
                        'type' => ['meeting', 'call', 'consultation'][rand(0, 2)],
                        'location' => ['Zoom', 'Office', 'Google Meet', 'Phone'][rand(0, 3)],
                        'value' => rand(0, 20) * 100,
                    ]);
                }
            }
        }

        // Activity logs
        $allUsers = User::all();
        $activities = [
            ['type' => 'login', 'description' => 'Logged in'],
            ['type' => 'contact.created', 'description' => 'Created a new contact'],
            ['type' => 'booking.created', 'description' => 'Scheduled a new booking'],
            ['type' => 'subscription.upgraded', 'description' => 'Upgraded subscription plan'],
            ['type' => 'contact.updated', 'description' => 'Updated contact information'],
            ['type' => 'booking.completed', 'description' => 'Completed a booking'],
            ['type' => 'export', 'description' => 'Exported contacts to CSV'],
        ];

        for ($i = 0; $i < 30; $i++) {
            $act = $activities[array_rand($activities)];
            ActivityLog::create([
                'user_id' => $allUsers->random()->id,
                'type' => $act['type'],
                'description' => $act['description'],
                'created_at' => now()->subHours(rand(1, 720)),
            ]);
        }
    }
}
