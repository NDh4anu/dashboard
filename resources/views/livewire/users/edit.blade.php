<?php

use App\Models\User;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

new class extends Component {
    public User $user;
    public $name;
    public $email;
    public $password = '';
    public $password_confirmation = '';

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->user->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $this->user->update($data);

        session()->flash('message', 'User updated successfully.');

        return $this->redirect(route('users.index'), navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <flux:button :href="route('users.index')" wire:navigate icon="arrow-left" variant="ghost">
            Back to Users
        </flux:button>
    </div>

    <flux:heading size="xl" class="mb-6">Edit User</flux:heading>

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
            <flux:label>New Password (leave blank to keep current)</flux:label>
            <flux:input wire:model="password" type="password" placeholder="Enter new password" />
            <flux:error name="password" />
        </flux:field>

        <flux:field>
            <flux:label>Confirm New Password</flux:label>
            <flux:input wire:model="password_confirmation" type="password" placeholder="Confirm new password" />
            <flux:error name="password_confirmation" />
        </flux:field>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">
                Update User
            </flux:button>
            <flux:button :href="route('users.index')" wire:navigate variant="ghost">
                Cancel
            </flux:button>
        </div>
    </form>
</div>
