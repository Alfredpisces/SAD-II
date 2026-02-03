<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cashier POS - CaféEase') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium mb-4">Menu Items</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div class="p-4 border rounded text-center cursor-pointer hover:bg-gray-50">
                        <p class="font-bold">Brewed Coffee</p>
                        <p class="text-sm text-gray-500">₱ 85.00</p>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium border-b pb-2">Current Order</h3>
                <div class="py-4 min-h-[200px]">
                    <p class="text-gray-400 italic">No items added yet...</p>
                </div>
                <button class="w-full bg-green-600 text-white py-3 rounded font-bold">PROCESS PAYMENT</button>
            </div>
        </div>
    </div>
</x-app-layout>