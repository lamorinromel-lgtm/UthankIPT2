<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">

        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

            <h2 class="text-xl font-semibold text-stone-900 dark:text-white">Debtor Info</h2>

            <hr class="my-4 border-stone-200 dark:border-stone-700">

            <div class="space-y-4 text-sm">

            

                <div>
                    <p class="text-stone-500 dark:text-stone-400">ID</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->id }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">First Name</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->fname }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Last Name</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->lname }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Barangay</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->barangay }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Town</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->town }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Province</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->province }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Email</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->email }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Cell Number</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->cell_no }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Reference</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->reference }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Reference Number</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->reference_no }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Occupation</p>
                    <p class="font-semibold text-stone-900 dark:text-white">{{ $debtor->occupation }}</p>
                </div>

                <div>
                    <p class="text-stone-500 dark:text-stone-400">Credit Limit</p>
                    <p class="font-semibold text-stone-900 dark:text-white">
                        ₱{{ number_format($debtor->credit_limit, 2) }}
                    </p>
                </div>

            </div>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

            <h2 class="text-xl font-semibold text-stone-900 dark:text-white">Loans</h2>

            <hr class="my-4 border-stone-200 dark:border-stone-700">

            <div class="overflow-x-auto">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="border-b border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-900">
                        <tr>
                            <th class="px-3 py-3">ID</th>
                            <th class="px-3 py-3">Type</th>
                            <th class="px-3 py-3">Principal</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-3 py-3">#</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                        @forelse ($debtor->loans as $loan)

                            <tr>
                                <td class="px-3 py-4 text-stone-900 dark:text-white">{{ $loan->id }}</td>

                                <td class="px-3 py-4 text-stone-900 dark:text-white">
                                    {{ ucfirst($loan->type) }}
                                </td>

                                <td class="px-3 py-4 text-stone-900 dark:text-white">
                                    ₱{{ number_format($loan->principal, 2) }}
                                </td>

                                <td class="px-3 py-4 text-stone-900 dark:text-white">
                                    {{ ucfirst($loan->status) }}
                                </td>

                                <td class="px-3 py-4">
                                    <a href="{{ route('loans.show', $loan->id) }}"
                                        class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200">
                                        View
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-3 py-5 text-center text-stone-500">
                                    No loans found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

    <div class="mt-5">
        <a href="{{ route('debtors.index') }}"
            class="text-sm font-semibold text-teal-700 hover:underline">
            Back to Debtors
        </a>
    </div>

</x-layouts.app>
