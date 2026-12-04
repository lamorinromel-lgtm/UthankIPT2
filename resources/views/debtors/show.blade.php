<x-layouts.app title="View Debtor">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Debtor Profile
            </h1>

            <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">
                Debtor ID: {{ $debtor->id }}
            </p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <div class="border-b border-stone-200 p-5 dark:border-stone-800">
                <h2 class="text-lg font-semibold">Personal Information</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    Basic information about the debtor.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 p-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">First Name</p>
                    <p class="mt-1 font-semibold">{{ $debtor->fname }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Last Name</p>
                    <p class="mt-1 font-semibold">{{ $debtor->lname }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Occupation</p>
                    <p class="mt-1 font-semibold">{{ $debtor->occupation }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Email Address</p>
                    <p class="mt-1 font-semibold">{{ $debtor->email }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Cell Number</p>
                    <p class="mt-1 font-semibold">{{ $debtor->cell_no }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Credit Limit</p>
                    <p class="mt-1 font-semibold">
                        ₱{{ number_format($debtor->credit_limit, 2) }}
                    </p>
                </div>

            </div>

            <div class="border-t border-stone-200 p-5 dark:border-stone-800">
                <h2 class="text-lg font-semibold">Address and References</h2>
            </div>

            <div class="grid grid-cols-1 gap-6 px-5 pb-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Barangay</p>
                    <p class="mt-1 font-semibold">{{ $debtor->barangay }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Town</p>
                    <p class="mt-1 font-semibold">{{ $debtor->town }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Province</p>
                    <p class="mt-1 font-semibold">{{ $debtor->province }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Reference</p>
                    <p class="mt-1 font-semibold">{{ $debtor->reference }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Reference Number</p>
                    <p class="mt-1 font-semibold">{{ $debtor->reference_no }}</p>
                </div>

            </div>

        </div>

        <div>

            <div class="mb-4">
                <h2 class="text-xl font-semibold">Loan Records</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    All loans registered under this debtor.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="border-b border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-900">
                        <tr>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">Type</th>
                            <th class="px-5 py-3">Term</th>
                            <th class="px-5 py-3">Principal</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">#</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                        @forelse ($debtor->loans as $loan)

                            <tr>
                                <td class="px-5 py-4">{{ $loan->id }}</td>
                                <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4">
                                    ₱{{ number_format($loan->principal, 2) }}
                                </td>
                                <td class="px-5 py-4">{{ ucfirst($loan->status) }}</td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('loans.show', $loan->id) }}"
                                        class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200">
                                        View
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-stone-500">
                                    No loans found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        <div>
            <a href="{{ route('debtors.index') }}"
                class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">
                Back to Debtors
            </a>
        </div>

    </div>

</x-layouts.app>
