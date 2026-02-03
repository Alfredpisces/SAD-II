<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manager Dashboard - CaféEase') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white border-b border-gray-200 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium mb-4">Register New Staff</h3>
                <form method="POST" action="{{ route('manager.staff.store') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <input type="text" name="name" placeholder="Full Name" class="rounded-md border-gray-300" required>
                        <input type="email" name="email" placeholder="Email" class="rounded-md border-gray-300" required>
                        <input type="password" name="password" placeholder="Password" class="rounded-md border-gray-300" required>
                        <select name="role" class="rounded-md border-gray-300">
                            <option value="cashier">Cashier</option>
                            <option value="barista">Barista</option>
                        </select>
                    </div>
                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded shadow">Create Account</button>
                </form>
            </div>

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium">Daily Sales Overview</h3>
                <p class="text-3xl font-bold text-green-600">₱ 0.00</p>
            </div>
        </div>
    </div>
</x-app-layout>