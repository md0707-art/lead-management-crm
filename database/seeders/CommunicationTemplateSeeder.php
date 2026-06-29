<?php

namespace Database\Seeders;

use App\Models\CommunicationTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunicationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'code'           => 'WELCOME_EMAIL',
                'template_type'  => 1, // Email
                'name'           => 'Welcome Email',
                'subject'        => 'Welcome to Our Platform!',
                'body'           => 'Hi {{name}},<br><br>Thank you for joining us. We are excited to have you on board.<br><br>Regards,<br>Team',
                'status'         => 1,
            ],
            [
                'code'           => 'ORDER_CONFIRM_SMS',
                'template_type'  => 2, // SMS
                'name'           => 'Order Confirmation SMS',
                'subject'        => null,
                'body'           => 'Hello {{name}}, your order #{{order_id}} has been confirmed. Thank you for shopping with us!',
                'status'         => 1,
            ],
            [
                'code'           => 'PASSWORD_RESET_EMAIL',
                'template_type'  => 1,
                'name'           => 'Password Reset Email',
                'subject'        => 'Reset Your Password',
                'body'           => 'Hi {{name}},<br><br>Click the link below to reset your password:<br>{{reset_link}}<br><br>If you didn’t request this, please ignore this email.',
                'status'         => 1,
            ],
        ];

        foreach ($templates as $template) {
            CommunicationTemplate::create($template);
        }
    }
}
