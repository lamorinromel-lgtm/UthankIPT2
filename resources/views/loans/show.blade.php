<x-layouts.app title="View Loan">

    <div class="flex flex-col gap-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight">
                    Loan Information
                </h1>

                <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">
                    Loan Reference: #{{ $loan->id }}
                </p>
            </div>

            <a href="{{ route('loans.index') }}"
                class="w-fit rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100 dark:border-stone-700 dark:hover:bg-stone-800">
                Back to Loans
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

            <div class="rounded-xl bg-teal-700 p-6 text-white lg:col-span-1">
                <p class="text-sm text-teal-100">Principal Amount</p>

                <h2 class="mt-2 text-3xl font-bold">
                    ₱{{ number_format($loan->principal, 2) }}
                </h2>

                <div class="mt-6 border-t border-teal-500 pt-4">
                    <p class="text-sm text-teal-100">Loan Status</p>
                    <p class="mt-1 text-lg font-semibold">
                        {{ ucfirst($loan->status) }}
                    </p>
                </div>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900 lg:col-span-2">

                <h2 class="mb-5 text-lg font-semibold">
                    Loan Details
                </h2>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Debtor Name</p>
                        <p class="mt-1 font-semibold">
                            {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Loan Type</p>
                        <p class="mt-1 font-semibold">
                            {{ ucfirst($loan->type) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Loan Term</p>
                        <p class="mt-1 font-semibold">
                            {{ $loan->terms }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Loan ID</p>
                        <p class="mt-1 font-semibold">
                            #{{ $loan->id }}
                        </p>
                    </div>

                </div>
            </div>

        </div>

        <div>
            <div class="mb-4">
                <h2 class="text-xl font-semibold">
                    Payment Records
                </h2>

                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    List of scheduled payments for this loan.
                </p>
            </div>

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

                                <td class="px-5 py-4">-</td>

                                <td class="px-5 py-4">-</td>

                                <td class="px-5 py-4 font-semibold">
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

    </div>

</x-layouts.app>