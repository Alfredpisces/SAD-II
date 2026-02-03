<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Barista Order Queue') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 shadow-sm rounded">
                    <div class="flex justify-between">
                        <span class="font-bold">#CE-102</span>
                        <span class="text-xs bg-yellow-200 px-2 py-1 rounded">Pending</span>
                    </div>
                    <ul class="mt-2 text-sm">
                        <li>1x Brewed Coffee</li>
                        <li>1x Chocolate Muffin</li>
                    </ul>
                    <button class="mt-4 w-full bg-green-500 text-white py-1 rounded text-sm">Mark as Ready</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>