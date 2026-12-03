
<x-layouts.app title="View Loan">

    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight">
                View Loan
            </h1>

            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                Loan ID: {{ $loan->id }}
            </p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

            <h2 class="mb-4 text-lg font-semibold">
                Loan Details
            </h2>

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-stone-500">Debtor</p>
                    <p class="font-semibold">
                        {{ $loan->debtor->lname }},
                        {{ $loan->debtor->fname }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Type</p>
                    <p class="font-semibold">
                        {{ ucfirst($loan->type) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Term</p>
                    <p class="font-semibold">
                        {{ $loan->terms }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Principal</p>
                    <p class="font-semibold">
                        ₱{{ number_format($loan->principal, 2) }}
                    </p>
                </div>

            </div>
        </div>

        <div>
            <h2 class="mb-3 text-lg font-semibold">
                Payment Records
            </h2>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="border-b border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-900">
                        <tr>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3">OR No</th>
                            <th class="px-5 py-3">Payee</th>
                            <th class="px-5 py-3">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                        @forelse ($loan->paymentSchedules as $payment)

                            <tr>
                                <td class="px-5 py-4">
                                    {{ $payment->date }}
                                </td>

                                <td class="px-5 py-4">
                                    -
                                </td>

                                <td class="px-5 py-4">
                                    -
                                </td>

                                <td class="px-5 py-4">
                                    ₱{{ number_format($payment->payable, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-stone-500">
                                    No payment records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        <div>
            <a href="{{ route('loans.index') }}"
                class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">
                Back to Loans
            </a>
        </div>

    </div>

</x-layouts.app>
