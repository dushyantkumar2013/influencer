<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Email;

class EmailFactory extends Factory
{
    protected $model = Email::class;

    public function definition()
    {
        return [
            'company_id' => 1,
            'sender_id' => 1,
            'subject' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'message_id' => fake()->unique()->uuid(),
            'thread_id' => fake()->uuid(),
            'status' => 'sent',
            'is_starred' => false,
            'is_read' => false,
            'folder' => 'inbox',
        ];
    }
}
