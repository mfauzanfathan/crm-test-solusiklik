<x-app-layout>

    <div class="p-6">

        <div class="grid grid-cols-3 gap-5">

            <div class="bg-white p-5 rounded shadow">
                <h1 class="text-gray-500">Total Leads</h1>
                <p class="text-3xl font-bold">
                    {{ $totalLead }}
                </p>
            </div>

            <div class="bg-white p-5 rounded shadow">
                <h1 class="text-gray-500">Total Deal</h1>
                <p class="text-3xl font-bold">
                    {{ $totalDeal }}
                </p>
            </div>

            <div class="bg-white p-5 rounded shadow">
                <h1 class="text-gray-500">Total Omzet</h1>
                <p class="text-3xl font-bold">
                    Rp {{ number_format($totalOmzet) }}
                </p>
            </div>

        </div>

    </div>

</x-app-layout>