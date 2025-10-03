<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Email;

class EmailFactory extends Factory
{
    protected $model = Email::class;

    public function definition(): array
    {
        return [
            'sender_name' => $this->faker->name,
            'sender_email' => $this->faker->email,
            'recipient_email' => 'me@example.com',
            'subject' => $this->faker->sentence,
            'body' => $this->faker->paragraph,
            'is_read' => $this->faker->boolean(70),
            'is_starred' => $this->faker->boolean(30),
            'has_attachment' => $this->faker->boolean(20),
        ];
    }
}
