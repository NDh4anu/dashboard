<?php

use App\Models\User;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Hash;

new class extends Component {
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        session()->flash('message', 'User created successfully.');

        return $this->redirect(route('users.index'), navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <flux:button :href="route('users.index')" wire:navigate icon="arrow-left" variant="ghost">
            Back to Users
        </flux:button>
    </div>

    <flux:heading size="xl" class="mb-6">Create New User</flux:heading>

    <form wire:submit="save" class="max-w-2xl space-y-6">
        <flux:field>
            <flux:label>Name</flux:label>
            <flux:input wire:model="name" placeholder="Enter user name" />
            <flux:error name="name" />
        </flux:field>

        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input wire:model="email" type="email" placeholder="user@example.com" />
            <flux:error name="email" />
        </flux:field>

        <flux:field>
            <flux:label>Password</flux:label>
            <flux:input wire:model="password" type="password" placeholder="Enter password" />
            <flux:error name="password" />
        </flux:field>

        <flux:field>
            <flux:label>Confirm Password</flux:label>
            <flux:input wire:model="password_confirmation" type="password" placeholder="Confirm password" />
            <flux:error name="password_confirmation" />
        </flux:field>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">
                Create User
            </flux:button>
            <flux:button :href="route('users.index')" wire:navigate variant="ghost">
                Cancel
            </flux:button>
        </div>
    </form>
</div>
